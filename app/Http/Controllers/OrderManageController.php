<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderManageController extends Controller
{
    // Проверка, что зашел менеджер или админ
    private function checkStaff()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['manager', 'admin'])) {
            abort(403, 'Доступ запрещен');
        }
    }

    // Проверка, что зашел строго админ
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Редактировать заказы может только администратор');
        }
    }

    // Список всех заказов
    public function index()
    {
        $this->checkStaff();
        $orders = Order::latest()->get();

        return view('manage.orders.index', compact('orders'));
    }

    // Просмотр состава конкретного заказа
    public function show(Order $order)
    {
        $this->checkStaff();
        $order->load('items.variant.product');

        return view('manage.orders.show', compact('order'));
    }

    // Форма создания нового заказа
    public function create()
    {
        $this->checkStaff();
        $variants = ProductVariant::with('product')->where('stock', '>', 0)->get();

        return view('manage.orders.create', compact('variants'));
    }

    // Сохранение нового заказа
    public function store(Request $request)
    {
        $this->checkStaff();

        $request->validate([
            'customer_last_name'   => ['required', 'string'],
            'customer_first_name'  => ['required', 'string'],
            'customer_middle_name' => ['nullable', 'string'],
            'variant_id'           => ['required', 'exists:product_variants,id'],
            'quantity'             => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);

        if ($request->quantity > $variant->stock) {
            return back()->withErrors(['quantity' => "На складе доступно только {$variant->stock} шт."])->withInput();
        }

        DB::transaction(function () use ($request, $variant) {
            $total = $variant->product->price * $request->quantity;

            $order = Order::create([
                'user_id'              => null,
                'customer_last_name'   => $request->customer_last_name,
                'customer_first_name'  => $request->customer_first_name,
                'customer_middle_name' => $request->customer_middle_name,
                'total_amount'         => $total,
            ]);

            OrderItem::create([
                'order_id'           => $order->id,
                'product_variant_id' => $variant->id,
                'quantity'           => $request->quantity,
                'unit_price'         => $variant->product->price,
            ]);

            $variant->decrement('stock', $request->quantity);
        });

        return redirect()->route('manage.orders.index')->with('success', 'Новый заказ успешно создан');
    }

    // Форма редактирования заказа (ТОЛЬКО АДМИН)
    public function edit(Order $order)
    {
        $this->checkAdmin();
        $order->load('items.variant.product');

        return view('manage.orders.edit', compact('order'));
    }

    // Сохранение изменений заказа (ТОЛЬКО АДМИН)
    public function update(Request $request, Order $order)
    {
        $this->checkAdmin();

        $request->validate([
            'customer_last_name'   => ['required', 'string'],
            'customer_first_name'  => ['required', 'string'],
            'customer_middle_name' => ['nullable', 'string'],
            'quantities'           => ['required', 'array'],
        ]);

        DB::transaction(function () use ($request, $order) {
            $total = 0;

            foreach ($order->items as $item) {
                $newQty = max(1, (int) ($request->quantities[$item->id] ?? $item->quantity));
                $diff = $newQty - $item->quantity;

                if ($diff > 0 && $diff > $item->variant->stock) {
                    abort(400, "Недостаточно товара «{$item->variant->product->name}» на складе");
                }

                // Корректируем остаток на складе и количество в заказе
                $item->variant->decrement('stock', $diff);
                $item->update(['quantity' => $newQty]);

                $total += $item->unit_price * $newQty;
            }

            $order->update([
                'customer_last_name'   => $request->customer_last_name,
                'customer_first_name'  => $request->customer_first_name,
                'customer_middle_name' => $request->customer_middle_name,
                'total_amount'         => $total,
            ]);
        });

        return redirect()->route('manage.orders.show', $order)->with('success', 'Заказ обновлен');
    }

    // Удаление заказа (Менеджер и Админ)
    public function destroy(Order $order)
    {
        $this->checkStaff();

        DB::transaction(function () use ($order) {
            // Возвращаем товары из удаляемого заказа обратно на склад
            foreach ($order->items as $item) {
                $item->variant->increment('stock', $item->quantity);
            }
            $order->delete();
        });

        return redirect()->route('manage.orders.index')->with('success', 'Заказ удален, товары возвращены на склад');
    }
}