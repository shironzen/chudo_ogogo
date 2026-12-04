<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $variants = ProductVariant::with('product')->whereIn('id', array_keys($cart))->get();

        return view('cart.index', compact('variants', 'cart'));
    }

    public function add(Request $request)
    {
        $variant = ProductVariant::findOrFail($request->variant_id);
        $cart = session()->get('cart', []);
        $currentQty = $cart[$variant->id] ?? 0;

        if ($currentQty + 1 > $variant->stock) {
            return back()->with('error', 'Недостаточно товара на складе');
        }

        $cart[$variant->id] = $currentQty + 1;
        session()->put('cart', $cart);

        return back()->with('success', 'Пара обуви добавлена в корзину');
    }

    public function update(Request $request, $id)
    {
        $variant = ProductVariant::findOrFail($id);
        $qty = max(1, (int) $request->quantity);

        if ($qty > $variant->stock) {
            return back()->with('error', "Доступно максимум {$variant->stock} шт.");
        }

        $cart = session()->get('cart', []);
        $cart[$id] = $qty;
        session()->put('cart', $cart);

        return back();
    }

    public function remove($id)
{
    $cart = session()->get('cart', []);
    unset($cart[(int) $id], $cart[(string) $id]);
    session()->put('cart', $cart);

    return back();
}

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Корзина пуста');
        }

        DB::transaction(function () use ($cart) {
            $user = Auth::user();
            $total = 0;

            $order = Order::create([
                'user_id'              => $user->id,
                'customer_last_name'   => $user->last_name,
                'customer_first_name'  => $user->first_name,
                'customer_middle_name' => $user->middle_name,
                'total_amount'         => 0,
            ]);

            foreach ($cart as $variantId => $qty) {
                $variant = ProductVariant::with('product')->findOrFail($variantId);

                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity'           => $qty,
                    'unit_price'         => $variant->product->price,
                ]);

                $variant->decrement('stock', $qty); // Списываем остаток со склада
                $total += $variant->product->price * $qty;
            }

            $order->update(['total_amount' => $total]);
            session()->forget('cart');
        });

        return redirect()->route('profile')->with('success', 'Заказ успешно оформлен!');
    }
}