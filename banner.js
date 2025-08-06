let currentSlide = 0;
    
function moveSlide(direction) {
    const slides = document.querySelectorAll('.carousel_item');
    const totalSlides = slides.length;

    // Tinh vi tri slide moi
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    const offset = -currentSlide * 100; // Chuyen slide voi kich thuoc 100%

    // Su dung phan chuyen slide
    document.getElementById('carousel').style.transform = `translateX(${offset}%)`;
}    
setInterval(() =>{
    moveSlide(1);
},1800);