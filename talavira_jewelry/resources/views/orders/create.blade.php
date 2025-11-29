@extends('layouts.app')

@section('content')
<div class="container p-5 m-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">تکمیل خرید</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">اطلاعات سفارش</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="address_id" class="form-label">انتخاب آدرس</label>
                            <select class="form-select" id="address_id" name="address_id" required>
                                <option value="" selected disabled>آدرس خود را انتخاب کنید</option>
                                @foreach($addresses as $address)
                                    <option value="{{ $address->id }}">{{ $address->title }} - {{ $address->address }}</option>
                                @endforeach
                            </select>
                            <div class="mt-2">
                                <a href="{{ route('addresses.create') }}" class="btn btn-outline-secondary btn-sm">افزودن آدرس جدید</a>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="card_number" class="form-label">شماره کارت</label>
                            <input type="text" class="form-control" id="card_number" name="card_number" placeholder="شماره کارت خود را وارد کنید" required>
                        </div>

                        <div class="mb-3">
                            <label for="delivery_date" class="form-label">تاریخ تحویل</label>
                            <input type="date" class="form-control" id="delivery_date" name="delivery_date" required>
                        </div>

                        <button type="submit" class="btn btn-gold">ثبت سفارش</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">خلاصه سفارش</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>محصول</th>
                                    <th>تعداد</th>
                                    <th>مجموع</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $id => $details)
                                    <tr>
                                        <td>{{ $details['name'] }}</td>
                                        <td>{{ $details['quantity'] }}</td>
                                        <td>{{ number_format($details['price'] * $details['quantity']) }} تومان</td>
                                    </tr>
                                    @php $total += $details['price'] * $details['quantity']; @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2">جمع کل:</th>
                                    <th>{{ number_format($total) }} تومان</th>
                                </tr>
                                <tr>
                                    <td colspan="2">حمل و نقل:</td>
                                    <td>رایگان</td>
                                </tr>
                                <tr>
                                    <th colspan="2">مجموع:</th>
                                    <th>{{ number_format($total) }} تومان</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
