<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = Auth::user()->addresses;
        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'postal_code' => 'required|string|max:10',
            'phone' => 'required|string|max:11',
        ]);

        Address::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
            'phone' => $request->phone,
        ]);

        return redirect()->route('addresses.index')->with('success', 'آدرس با موفقیت اضافه شد');
    }

    public function edit(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            return redirect()->route('addresses.index')->with('error', 'شما اجازه ویرایش این آدرس را ندارید');
        }

        return view('addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            return redirect()->route('addresses.index')->with('error', 'شما اجازه ویرایش این آدرس را ندارید');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'postal_code' => 'required|string|max:10',
            'phone' => 'required|string|max:11',
        ]);

        $address->update($request->all());

        return redirect()->route('addresses.index')->with('success', 'آدرس با موفقیت به‌روزرسانی شد');
    }

    public function destroy(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            return redirect()->route('addresses.index')->with('error', 'شما اجازه حذف این آدرس را ندارید');
        }

        $address->delete();

        return redirect()->route('addresses.index')->with('success', 'آدرس با موفقیت حذف شد');
    }
}
