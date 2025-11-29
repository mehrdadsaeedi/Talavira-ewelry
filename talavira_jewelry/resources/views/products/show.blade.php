@extends('layouts.app')

@section('content')
    <div class="container p-5 m-5">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <img src="{{ asset('assets/images/' . $product->image) }}" class="img-fluid rounded"
                    alt="{{ $product->name }}">
            </div>
            <div class="col-lg-6">
                <h1>{{ $product->name }}</h1>
                <div class="product-rating mb-3">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $product->rating)
                            <i class="fas fa-star text-warning"></i>
                        @else
                            <i class="far fa-star text-warning"></i>
                        @endif
                    @endfor
                    <span class="text-muted">({{ $product->rating }})</span> <!-- اصلاح شد -->
                </div>
                <p class="product-price h3">{{ number_format($product->price) }} تومان</p>
                <p class="mb-4">{{ $product->description }}</p>

                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="input-group">
                                <input type="number" name="quantity" class="form-control" value="1" min="1"
                                    max="{{ $product->stock }}">
                            </div>
                        </div>
                        <div class="col-md-9">
                            <button type="submit" class="btn btn-gold">
                                <span class="btn-text">افزودن به سبد خرید</span>
                                <span class="btn-loading" style="display: none;">در حال افزودن...</span>
                            </button>
                        </div>
                    </div>
                </form>
                <div class="mt-4">
                    <h4>اطلاعات محصول</h4>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>کد محصول:</span>
                            <span>{{ $product->id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>موجودی:</span>
                            <span>{{ $product->stock }} عدد</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <h3>توضیحات محصول</h3>
                <p>{{ $product->description }}</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to show notifications
            function showNotification(message, type) {
                // Create notification element
                const notification = document.createElement('div');
                notification.className =
                    `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
                notification.style.top = '20px';
                notification.style.right = '20px';
                notification.style.zIndex = '1050';
                notification.style.minWidth = '300px';
                notification.innerHTML = `
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;

                // Add to page
                document.body.appendChild(notification);

                // Auto remove after 3 seconds
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 3000);
            }

            // Handle add to cart forms
            const addToCartForms = document.querySelectorAll('.add-to-cart-form'); // اصلاح شد

            addToCartForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const btnText = submitBtn.querySelector('.btn-text');
                    const btnLoading = submitBtn.querySelector('.btn-loading');
                    const originalText = btnText.innerText;

                    btnText.style.display = 'none';
                    btnLoading.style.display = 'inline';
                    submitBtn.disabled = true;

                    fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Update cart count in navigation
                                const cartCountElements = document.querySelectorAll(
                                    '.cart-count');
                                cartCountElements.forEach(element => {
                                    element.innerText = data.cart_count;
                                });

                                // Show success message
                                showNotification(data.message, 'success');
                            } else {
                                showNotification(data.message || 'خطایی رخ داد.', 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showNotification('خطایی در ارتباط با سرور رخ داد.', 'error');
                        })
                        .finally(() => {
                            btnText.style.display = 'inline';
                            btnLoading.style.display = 'none';
                            submitBtn.disabled = false;
                        });
                });
            });
        });
    </script>
@endpush
