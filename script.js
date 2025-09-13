let currentIndex = 0;
const images = document.querySelectorAll('.carousel img');
const totalImages = images.length;

document.getElementById('next').addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % totalImages;
    updateCarousel();
});

document.getElementById('prev').addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + totalImages) % totalImages;
    updateCarousel();
});

function updateCarousel() {
    const translateValue = -currentIndex * 100 + '%';
    document.querySelector('.carousel').style.transform = `translateX(${translateValue})`;
}
