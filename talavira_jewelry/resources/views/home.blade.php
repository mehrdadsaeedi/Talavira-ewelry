@extends('layouts.app')

@section('title', 'صفحه اصلی - طلاویرا')

@section('content')
    <!-- header-->
    <header>
        <!-- slider -->
        <div class="bg-slider">
            <!-- Background Slides -->
            <div class="bg-slide active" style="background-image: url('{{ asset('assets/images/slider1.jpg') }}')"></div>
            <div class="bg-slide" style="background-image: url('{{ asset('assets/images/slider2.jpg') }}')"></div>
            <div class="bg-slide" style="background-image: url('{{ asset('assets/images/slider3.jpg') }}')"></div>
            <div class="bg-slide" style="background-image: url('{{ asset('assets/images/slider4.jpg') }}')"></div>

            <!-- Content Overlay -->
            <div class="slider-content py-4">
                <h1>طلاویرا</h1>
                <p class="fw-bolder">
                    درخشش بی‌پایان با زیورآلاتی از عشق و هنر. طلاویرا، همراه همیشگی
                    زیبایی شما.
                </p>
                <div class="py-3">
                    <a href="{{ route('products.index') }}" class="btn-gold"> اکنون خرید کنید</a>
                </div>
            </div>

            <!-- Navigation Dots -->
            <div class="slider-nav">
                <span class="nav-dot active" data-index="0"></span>
                <span class="nav-dot" data-index="1"></span>
                <span class="nav-dot" data-index="2"></span>
                <span class="nav-dot" data-index="3"></span>
            </div>
        </div>
    </header>

    <!-- about -->
    <section>
        <div class="container my-5">
            <div class="row content-row align-items-center">
                <!-- Left Column - Image with Zoom Animation -->
                <div class="col-lg-6 col-md-6 mb-4 mb-md-0">
                    <div class="image-container">
                        <img src="{{ asset('assets/images/about.jpg') }}" alt="Sample Image" class="zoom-image img-fluid" />
                    </div>
                </div>

                <!-- Right Column - Text Content -->
                <div class="col-lg-6 col-md-6 text-content">
                    <h2 class="fw-bold">درباره طلاویرا</h2>
                    <p>
                        برند طلاویرا با هدف ارائه‌ی زیباترین و خاص‌ترین جواهرات، فعالیت
                        خود را آغاز کرد تا تجربه‌ای لوکس و فراموش‌نشدنی را برای بانوان
                        خوش‌سلیقه رقم بزند.
                    </p>
                    <p>
                        ما با تمرکز بر طراحی‌های مدرن و کلاسیک، استفاده از باکیفیت‌ترین
                        متریال‌ها و توجه به جزئیات، مجموعه‌ای بی‌نظیر از زیورآلات را فراهم
                        کرده‌ایم.
                    </p>
                    <p>باور داریم هر قطعه طلا، روایت‌گر یک داستان است.</p>
                    <p>
                        به طلاویرا خوش آمدید؛ جایی که زیبایی، اصالت و درخشش با هم تلاقی
                        می‌کنند.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products -->
    <section>
        <div class="container py-5">
            <h2 class="text-center section-title">محصولات</h2>
            <div class="row">
                @forelse($products as $product)
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="{{ asset('assets/images/' . $product->image) }}" alt="{{ $product->name }}"
                                    class="product-img" />
                                @if ($product->rating == 5)
                                    <span class="product-badge">پرفروش</span>
                                @endif
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">{{ $product->name }}</h5>
                                <div class="product-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $product->rating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                    <span class="text-muted ml-2">({{ $product->rating }})</span>
                                </div>
                                <div class="product-price">{{ number_format($product->price) }} تومان</div>
                                <p class="product-desc">
                                    {{ $product->short_description }}
                                </p>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="btn btn-outline-gold btn-sm">مشاهده جزئیات</a>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST"
                                        class="add-to-cart-form">
                                        @csrf
                                        <button type="submit" class="btn btn-gold btn-sm">
                                            <span class="btn-text">افزودن به سبد خرید</span>
                                            <span class="btn-loading" style="display: none;">در حال افزودن...</span>
                                        </button>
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

            <!-- Load More Button -->
            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-gold btn-lg">
                    مشاهده همه محصولات
                </a>
            </div>
        </div>
    </section>
    <!-- Contact Us -->
    <section id="contact">
        <div class="container">
            <div class="contact-header">
                <h1 class="display-4 mb-3">تماس ما</h1>
                <p class="lead">
                    سوالی دارید؟ با تیم ما تماس بگیرید. ما اینجا هستیم تا در هر زمینه‌ای
                    که نیاز دارید به شما کمک کنیم.
                </p>
            </div>

            <div class="row">
                <!-- Contact Form -->
                <div class="col-lg-6 mb-4">
                    <div class="glass-card h-100">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="mb-4">برای ما پیام بفرستید</h3>
                            <form id="contact-form">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="name" placeholder="نام" required />
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="family" placeholder="نام خانوادگی" required />
                                    </div>
                                </div>
                                <input type="email" class="form-control" name="email" placeholder="ایمیل" required />
                                <input type="tel" class="form-control" name="phone" placeholder="شماره موبایل" />
                                <select class="form-control" name="department" required>
                                    <option value="" disabled selected>انتخاب دپارتمان</option>
                                    <option>فروش</option>
                                    <option>پشتیبانی</option>
                                    <option>صورتحساب</option>
                                    <option>صورتحساب فنی</option>
                                </select>
                                <textarea class="form-control" name="message" rows="5" placeholder="پیام شما" required></textarea>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-gold btn-lg">
                                        <span class="btn-text">ارسال پیام</span>
                                        <span class="btn-loading" style="display: none;">در حال ارسال...</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Contact Info and Map -->
                <div class="col-lg-6">
                    <div class="glass-card h-100">
                        <div class="contact-info">
                            <h3 class="mb-4">اطلاعات ما</h3>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>آدرس ما</h4>
                                    <p>تهران - میرداماد<br />1277814</p>
                                </div>
                            </div>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>شماره تلفن‌ها</h4>
                                    <p>
                                        اصلی: +89125441254 <br />
                                        پشتیبانی: +897445411
                                    </p>
                                </div>
                            </div>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>آیمیل</h4>
                                    <p>
                                        عمومی: info@talavirajewelry.com<br />
                                        پشتیبانی: support@talavirajewelry.com
                                    </p>
                                </div>
                            </div>

                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>ساعات کاری</h4>
                                    <p>
                                        شنبه - پنچ شنبه 9 صبح تا 22 شب <br />
                                        10 صبح تا 12:30 ظهر <br />
                                        تعطیلات : بسته
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/home.js') }}"></script>
@endpush
