@extends('layouts.app')

@section('content')
    <div class="container p-5 m-5">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center mb-4">
                <h1>آدرس‌های من</h1>
                <a href="{{ route('addresses.create') }}" class="btn btn-gold">افزودن آدرس جدید</a>
            </div>
        </div>

        @forelse($addresses as $address)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5>{{ $address->title }}</h5>
                                    <p>{{ $address->address }}</p>
                                    <p>کد پستی: {{ $address->postal_code }}</p>
                                    <p>تلفن: {{ $address->phone }}</p>
                                    @if ($address->is_default)
                                        <span class="badge bg-success">آدرس پیش‌فرض</span>
                                    @endif
                                </div>
                                <div class="col-md-4 text-end">
                                    <a href="{{ route('addresses.edit', $address->id) }}"
                                        class="btn btn-outline-secondary btn-sm">ویرایش</a>
                                    <form action="{{ route('addresses.destroy', $address->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('آیا از حذف این آدرس اطمینان دارید؟')">حذف</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="row">
                <div class="col-12 text-center">
                    <p>شما هنوز آدرسی ثبت نکرده‌اید.</p>
                    <a href="{{ route('addresses.create') }}" class="btn btn-gold">افزودن آدرس جدید</a>
                </div>
            </div>
        @endforelse
    </div>
@endsection
