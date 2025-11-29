<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display shopping cart
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * Add a product to shopping cart
     */
    public function add(Request $request, Product $product)
    {
        if ($product->stock <= 0) {
            $message = 'این محصول در حال حاضر موجود نیست';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return redirect()->back()->with('error', $message);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            if ($cart[$product->id]['quantity'] >= $product->stock) {
                $message = 'تعداد درخواستی بیشتر از موجودی انبار است';
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $message], 400);
                }
                return redirect()->back()->with('error', $message);
            }
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        $message = 'محصول به سبد خرید اضافه شد';

        if ($request->expectsJson()) {
            $cartCount = 0;
            foreach ($cart as $item) {
                $cartCount += $item['quantity'];
            }
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => $cartCount
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Update shopping cart
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (!$request->id || !isset($cart[$request->id])) {
            $message = 'محصول در سبد خرید یافت نشد';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 404);
            }
            return redirect()->back()->with('error', $message);
        }

        $product = Product::findOrFail($request->id);

        if ($request->quantity > $product->stock) {
            $message = 'تعداد درخواستی بیشتر از موجودی انبار است';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 400);
            }
            return redirect()->back()->with('error', $message);
        }

        $cart[$request->id]["quantity"] = $request->quantity;
        session()->put('cart', $cart);
        $message = 'سبد خرید با موفقیت به‌روزرسانی شد';

        if ($request->expectsJson()) {
            // Calculate new totals
            $total = 0;
            foreach ($cart as $id => $details) {
                $total += $details['price'] * $details['quantity'];
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'item_total' => number_format($cart[$request->id]['price'] * $request->quantity) . ' تومان',
                'cart_total' => number_format($total) . ' تومان'
            ]);
        }

        session()->flash('success', $message);
        return redirect()->back();
    }

    /**
     * Remove a product from shopping cart
     */
    public function remove(Request $request)
    {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $cart = session()->get('cart', []);

        if (!$request->id || !isset($cart[$request->id])) {
            $message = 'محصول در سبد خرید یافت نشد';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 404);
            }
            return redirect()->back()->with('error', $message);
        }

        unset($cart[$request->id]);
        session()->put('cart', $cart);

        $message = 'محصول از سبد خرید حذف شد';
        if ($request->expectsJson()) {
            // Calculate new totals
            $total = 0;
            foreach ($cart as $id => $details) {
                $total += $details['price'] * $details['quantity'];
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_total' => number_format($total) . ' تومان'
            ]);
        }

        session()->flash('success', $message);
        return redirect()->back();
    }

    /**
     * Clear shopping cart
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'سبد خرید خالی شد');
    }

    /**
     * Get cart count for AJAX requests
     */
    public function count()
    {
        $cart = session()->get('cart', []);
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['quantity'];
        }

        return response()->json(['count' => $count]);
    }
}
