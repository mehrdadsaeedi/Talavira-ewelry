@extends('layouts.app')

@section('content')
<div class="container p-5 m-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">ویرایش آدرس</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('addresses.update', $address->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="title" class="form-label">عنوان آدرس</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $address->title }}" placeholder="مثلاً خانه، محل کار" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">آدرس کامل</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required>{{ $address->address }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="postal_code" class="form-label">کد پستی</label>
                            <input type="text" class="form-control" id="postal_code" name="postal_code" value="{{ $address->postal_code }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">تلفن تماس</label>
                            <input type="text" class="form-control" id="phone" name="phone" value="{{ $address->phone }}" required>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_default" name="is_default" {{ $address->is_default ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_default">این آدرس را به عنوان آدرس پیش‌فرض تنظیم کن</label>
                        </div>

                        <button type="submit" class="btn btn-gold">ذخیره تغییرات</button>
                        <a href="{{ route('addresses.index') }}" class="btn btn-outline-secondary">انصراف</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
