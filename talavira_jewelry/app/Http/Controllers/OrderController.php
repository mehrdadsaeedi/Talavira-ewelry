<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Auth::user()->orders()->with('products')->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'سبد خرید شما خالی است');
        }

        $addresses = Auth::user()->addresses;
        return view('orders.create', compact('addresses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'card_number' => 'required|string|max:16',
            'delivery_date' => 'required|date|after:today'
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'سبد خرید شما خالی است');
        }

        $address = Auth::user()->addresses()->findOrFail($request->address_id);
        $totalPrice = 0;

        foreach ($cart as $id => $details) {
            $product = Product::findOrFail($id);
            $totalPrice += $product->price * $details['quantity'];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'card_number' => $request->card_number,
            'address' => $address->address,
            'delivery_date' => $request->delivery_date,
            'total_price' => $totalPrice,
        ]);

        foreach ($cart as $id => $details) {
            $product = Product::findOrFail($id);
            $order->products()->attach($id, [
                'quantity' => $details['quantity'],
                'price' => $product->price
            ]);
        }

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'سفارش شما با موفقیت ثبت شد');
    }
}
