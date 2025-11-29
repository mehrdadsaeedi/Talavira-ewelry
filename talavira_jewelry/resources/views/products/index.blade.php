@extends('layouts.app')

@section('content')
<div class="container p-5 m-5">
    <div class="row">
        <div class="col-12 text-center mb-4">
            <h1 class="section-title">محصولات</h1>
        </div>

        @forelse($products as $product)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="product-card">
                    <img src="{{ asset('storage/' . $product->image) }}" class="product-img" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <div class="product-rating mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $product->rating)
                                    <i class="fas fa-star text-warning"></i>
                                @else
                                    <i class="far fa-star text-warning"></i>
                                @endif
                            @endfor
                            <span class="text-muted">({{ $product->rating }})</span>
                        </div>
                        <p class="product-price">{{ number_format($product->price) }} تومان</p>
                        <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-gold btn-sm">مشاهده جزئیات</a>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-gold btn-sm">افزودن به سبد خرید</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>هیچ محصولی یافت نشد.</p>
            </div>
        @endforelse
    </div>

    <div class="row">
        <div class="col-12">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
