@extends('layouts.app')

@section('content')
    <div class="container p-5 m-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">افزودن آدرس جدید</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('addresses.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">عنوان آدرس</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    placeholder="مثلاً خانه، محل کار" required>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">آدرس کامل</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="postal_code" class="form-label">کد پستی</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">تلفن تماس</label>
                                <input type="text" class="form-control" id="phone" name="phone" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_default" name="is_default">
                                <label class="form-check-label" for="is_default">این آدرس را به عنوان آدرس پیش‌فرض تنظیم
                                    کن</label>
                            </div>

                            <button type="submit" class="btn btn-gold">ذخیره آدرس</button>
                            <a href="{{ route('addresses.index') }}" class="btn btn-outline-secondary">انصراف</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
