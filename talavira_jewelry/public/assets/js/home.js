// Slider functionality
document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".bg-slide");
    const dots = document.querySelectorAll(".nav-dot");
    let currentSlide = 0;
    let slideInterval = setInterval(nextSlide, 5000);

    function nextSlide() {
        goToSlide((currentSlide + 1) % slides.length);
    }

    function prevSlide() {
        goToSlide((currentSlide - 1 + slides.length) % slides.length);
    }

    function goToSlide(n) {
        slides[currentSlide].classList.remove("active");
        dots[currentSlide].classList.remove("active");
        currentSlide = n;
        slides[currentSlide].classList.add("active");
        dots[currentSlide].classList.add("active");
    }

    // Dot navigation
    dots.forEach((dot) => {
        dot.addEventListener("click", function () {
            clearInterval(slideInterval);
            goToSlide(parseInt(this.getAttribute("data-index")));
        });
    });

    // Keyboard navigation
    document.addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft") {
            clearInterval(slideInterval);
            prevSlide();
        } else if (e.key === "ArrowRight") {
            clearInterval(slideInterval);
            nextSlide();
        }
    });

    // Pause on hover
    const slider = document.querySelector(".bg-slider");
    if (slider) {
        slider.addEventListener("mouseenter", () => clearInterval(slideInterval));
        slider.addEventListener("mouseleave", () => {
            slideInterval = setInterval(nextSlide, 5000);
        });
    }

    // Function to show notifications
    function showNotification(message, type) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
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

    // Handle contact form
    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');

            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            submitBtn.disabled = true;

            fetch('{{ route('contact.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reset form
                        this.reset();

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
    }

    // Handle add to cart forms
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');

    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoading = submitBtn.querySelector('.btn-loading');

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
                        const cartCountElements = document.querySelectorAll('.cart-count');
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
