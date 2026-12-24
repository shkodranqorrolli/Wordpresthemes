document.addEventListener('DOMContentLoaded', function() { // rreshti i shtuar per slider

    const slider = document.querySelector('.post-slider'); // rreshti i shtuar per slider

    if (!slider) return; // rreshti i shtuar per slider

    const slides = slider.querySelectorAll('.slider-item'); // rreshti i shtuar per slider
    const prevButton = slider.querySelector('.slider-prev'); // rreshti i shtuar per slider
    const nextButton = slider.querySelector('.slider-next'); // rreshti i shtuar per slider
    const dotsContainer = slider.querySelector('.slider-dots'); // rreshti i shtuar per slider

    if (slides.length === 0 || !prevButton || !nextButton || !dotsContainer) return; // rreshti i shtuar per slider

    let currentSlide = 0; // rreshti i shtuar per slider
    let slideInterval; // rreshti i shtuar per slider

    slides.forEach(function(slide, index) { // rreshti i shtuar per slider
        const dot = document.createElement('button'); // rreshti i shtuar per slider
        dot.classList.add('slider-dot'); // rreshti i shtuar per slider
        dot.type = 'button'; // rreshti i shtuar per slider
        dot.setAttribute('aria-label', 'Go to slide ' + (index + 1)); // rreshti i shtuar per slider
        dot.addEventListener('click', function() { // rreshti i shtuar per slider
            showSlide(index); // rreshti i shtuar per slider
            startSlider(); // rreshti i shtuar per slider
        }); // rreshti i shtuar per slider
        dotsContainer.appendChild(dot); // rreshti i shtuar per slider
    }); // rreshti i shtuar per slider

    const dots = dotsContainer.querySelectorAll('.slider-dot'); // rreshti i shtuar per slider

    function showSlide(index) { // rreshti i shtuar per slider
        slides[currentSlide].classList.remove('active'); // rreshti i shtuar per slider
        dots[currentSlide].classList.remove('active'); // rreshti i shtuar per slider
        currentSlide = (index + slides.length) % slides.length; // rreshti i shtuar per slider
        slides[currentSlide].classList.add('active'); // rreshti i shtuar per slider
        dots[currentSlide].classList.add('active'); // rreshti i shtuar per slider
    } // rreshti i shtuar per slider

    prevButton.addEventListener('click', function() { // rreshti i shtuar per slider
        showSlide(currentSlide - 1); // rreshti i shtuar per slider
        startSlider(); // rreshti i shtuar per slider
    }); // rreshti i shtuar per slider

    nextButton.addEventListener('click', function() { // rreshti i shtuar per slider
        showSlide(currentSlide + 1); // rreshti i shtuar per slider
        startSlider(); // rreshti i shtuar per slider
    }); // rreshti i shtuar per slider

    function startSlider() { // rreshti i shtuar per slider
        clearInterval(slideInterval); // rreshti i shtuar per slider
        if (slides.length > 1) { // rreshti i shtuar per slider
            slideInterval = setInterval(function() { // rreshti i shtuar per slider
                showSlide(currentSlide + 1); // rreshti i shtuar per slider
            }, 4000); // rreshti i shtuar per slider
        } // rreshti i shtuar per slider
    } // rreshti i shtuar per slider

    const initiallyActive = slider.querySelector('.slider-item.active'); // rreshti i shtuar per slider
    currentSlide = initiallyActive ? Array.prototype.indexOf.call(slides, initiallyActive) : 0; // rreshti i shtuar per slider
    slides[currentSlide].classList.add('active'); // rreshti i shtuar per slider
    dots[currentSlide].classList.add('active'); // rreshti i shtuar per slider
    startSlider(); // rreshti i shtuar per slider

}); // rreshti i shtuar per slider
