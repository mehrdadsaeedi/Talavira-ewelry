@extends('layouts.app')

@section('content')
<div class="container p-5 m-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">سفارشات من</h1>
        </div>
    </div>

    @forelse($orders as $order)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">سفارش #{{ $order->id }}</h5>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ $order->status == 'completed' ? 'تکمیل شده' : ($order->status == 'pending' ? 'در حال بررسی' : 'لغو شده') }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>تاریخ سفارش:</strong> {{ $order->created_at->format('Y-m-d') }}</p>
                                <p><strong>تاریخ تحویل:</strong> {{ $order->delivery_date }}</p>
                                <p><strong>آدرس:</strong> {{ $order->address }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>مبلغ کل:</strong> {{ number_format($order->total_price) }} تومان</p>
                                <p><strong>شماره کارت:</strong> {{ $order->card_number }}</p>
                            </div>
                        </div>

                        <h6 class="mt-3 mb-2">محصولات:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>محصول</th>
                                        <th>تعداد</th>
                                        <th>قیمت واحد</th>
                                        <th>مجموع</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->products as $product)
                                        <tr>
                                            <td>{{ $product->name }}</td>
                                            <td>{{ $product->pivot->quantity }}</td>
                                            <td>{{ number_format($product->pivot->price) }} تومان</td>
                                            <td>{{ number_format($product->pivot->price * $product->pivot->quantity) }} تومان</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="row">
            <div class="col-12 text-center">
                <p>شما هنوز سفارشی ثبت نکرده‌اید.</p>
                <a href="{{ route('products.index') }}" class="btn btn-gold">رفتن به فروشگاه</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
