@extends('layouts.app')

@section('content')
    <div class="container p-5 m-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">سبد خرید</h1>
            </div>
        </div>

        @if (session()->has('cart') && count(session()->get('cart')) > 0)
            <div class="row">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="cart-table">
                            <thead>
                                <tr>
                                    <th>محصول</th>
                                    <th>قیمت</th>
                                    <th>تعداد</th>
                                    <th>مجموع</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach (session('cart') as $id => $details)
                                    <tr data-id="{{ $id }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('assets/images/' . $details['image']) }}"
                                                    alt="{{ $details['name'] }}" width="80" class="me-3">
                                                <h5>{{ $details['name'] }}</h5>
                                            </div>
                                        </td>
                                        <td>{{ number_format($details['price']) }} تومان</td>
                                        <td>
                                            <form action="{{ route('cart.update') }}" method="POST"
                                                class="d-flex update-form">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <input type="number" name="quantity" value="{{ $details['quantity'] }}"
                                                    min="1" class="form-control form-control-sm quantity-input"
                                                    style="width: 70px;">
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-secondary ms-1 update-btn">به‌روزرسانی</button>
                                            </form>
                                        </td>
                                        <td class="item-total">{{ number_format($details['price'] * $details['quantity']) }}
                                            تومان</td>
                                        <td>
                                            <form action="{{ route('cart.remove') }}" method="POST"
                                                class="d-inline remove-form">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit" class="btn btn-sm btn-danger remove-btn">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @php $total += $details['price'] * $details['quantity']; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>جمع کل سبد خرید</h4>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>جمع کل:</span>
                                    <span id="cart-total">{{ number_format($total) }} تومان</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>حمل و نقل:</span>
                                    <span>رایگان</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><strong>مجموع:</strong></span>
                                    <span><strong id="final-total">{{ number_format($total) }} تومان</strong></span>
                                </li>
                            </ul>
                            <div class="mt-3">
                                <a href="{{ route('orders.create') }}" class="btn btn-gold w-100">تکمیل خرید</a>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100 mt-2">ادامه
                                    خرید</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12 text-center">
                    <p>سبد خرید شما خالی است.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-gold">رفتن به فروشگاه</a>
                </div>
            </div>
        @endif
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

            // Handle cart item updates
            const updateForms = document.querySelectorAll('.update-form');

            updateForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('.update-btn');
                    const originalText = submitBtn.innerText;
                    const row = this.closest('tr');

                    submitBtn.innerText = 'در حال به‌روزرسانی...';
                    submitBtn.disabled = true;

                    fetch('{{ route('cart.update') }}', {
                            method: 'PATCH',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Update item total
                                row.querySelector('.item-total').innerText = data.item_total;

                                // Update cart total
                                document.getElementById('cart-total').innerText = data
                                    .cart_total;
                                document.getElementById('final-total').innerText = data
                                    .cart_total;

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
                            submitBtn.innerText = originalText;
                            submitBtn.disabled = false;
                        });
                });
            });

            // Handle cart item removal
            const removeForms = document.querySelectorAll('.remove-form');

            removeForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    if (!confirm('آیا از حذف این محصول از سبد خرید اطمینان دارید؟')) {
                        return;
                    }

                    const formData = new FormData(this);
                    const submitBtn = this.querySelector('.remove-btn');
                    const originalText = submitBtn.innerText;
                    const row = this.closest('tr');

                    submitBtn.innerText = 'در حال حذف...';
                    submitBtn.disabled = true;

                    fetch('{{ route('cart.remove') }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Remove the row with animation
                                row.style.transition = 'opacity 0.3s';
                                row.style.opacity = '0';

                                setTimeout(() => {
                                    row.remove();

                                    // Update cart total
                                    document.getElementById('cart-total').innerText =
                                        data.cart_total;
                                    document.getElementById('final-total').innerText =
                                        data.cart_total;

                                    // Check if cart is now empty
                                    const remainingRows = document.querySelectorAll(
                                        '#cart-table tbody tr');
                                    if (remainingRows.length === 0) {
                                        location
                                    .reload(); // Reload to show empty cart message
                                    }
                                }, 300);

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
                            submitBtn.innerText = originalText;
                            submitBtn.disabled = false;
                        });
                });
            });
        });
    </script>
@endpush
