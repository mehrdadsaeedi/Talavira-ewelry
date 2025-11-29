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
    slider.addEventListener("mouseenter", () => clearInterval(slideInterval));
    slider.addEventListener("mouseleave", () => {
        slideInterval = setInterval(nextSlide, 5000);
    });
});
