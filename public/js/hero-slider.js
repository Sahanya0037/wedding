let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

function showSlide(index) {
    if (slides.length === 0) return;
    
    // සේරම ස්ලයිඩ්ස් opacity මකලා හංගන්න
    slides.forEach(slide => {
        slide.classList.remove('opacity-100');
        slide.classList.add('opacity-0');
    });
    
    // සේරම ඩොට්ස් අඳුරු කරන්න
    dots.forEach(dot => {
        dot.classList.remove('bg-white');
        dot.classList.add('bg-white/40');
    });

    // තෝරාගත් ස්ලයිඩ් එක සහ ඩොට් එක විතරක් පෙන්වන්න
    slides[index].classList.remove('opacity-0');
    slides[index].classList.add('opacity-100');
    if(dots[index]) {
        dots[index].classList.remove('bg-white/40');
        dots[index].classList.add('bg-white');
    }
    
    currentSlide = index;
}

function nextSlide() {
    let next = (currentSlide + 1) % slides.length;
    showSlide(next);
}

function goToSlide(index) {
    showSlide(index);
}

// තත්පර 4න් 4ට ස්ලයිඩර් එක ඉබේම මාරු වෙන්න (Auto Scroll)
setInterval(nextSlide, 4000);