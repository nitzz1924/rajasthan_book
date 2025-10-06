const box = document.querySelectorAll('.box');
const tabs = document.querySelectorAll('.tabs');
const track = document.querySelectorAll('.mainbox');
const slider = document.querySelectorAll('.slide');
//tab functionality
const tabbtn = document.querySelectorAll('.tabs');
const tabview = document.querySelectorAll('.tabviews');
let count;
let runauto;
   let isDragging = false;
    let startX = 0;
    let currentX = 0;
const mq = window.matchMedia("(max-width: 768px)");

function updateSVG(e) {
    if (e.matches) {
        track.forEach((trackElement, trackindex) => {
            const slides = Array.from(trackElement.children);
            const slideWidth = slides[0].offsetWidth;

            if (slides.length > 1) {
                const firstClone = slides[0].cloneNode(true);
                const lastClone = slides[slides.length - 1].cloneNode(true);
                trackElement.appendChild(firstClone);
                trackElement.insertBefore(lastClone, slides[0]);


                let index = 1;
                let interval;
                trackElement.style.transform = `translateX(${-slideWidth * index}px)`;

                function moveToSlide() {
                    trackElement.style.transition = "transform 0.5s ease";
                    trackElement.style.transform = `translateX(${-slideWidth * index}px)`;
                }

                function startAutoScroll() {
                    interval = setInterval(() => {
                        index++;
                        moveToSlide();
                    }, 3000);
                }

                function stopAutoScroll() {
                    clearInterval(interval);
                }

                slider[trackindex].addEventListener("touchstart", (e) => {
                 
                    stopAutoScroll();
                    isDragging = true;
                    startX = e.touches[0].clientX;
                    trackElement.style.transition = "none";
                });

                slider[trackindex].addEventListener("touchmove", (e) => {
                 
                    if (!isDragging) return;
                    currentX = e.touches[0].clientX;
                    const diff = currentX - startX;
                    trackElement.style.transform = `translateX(${-slideWidth * index + diff}px)`;
                });

                slider[trackindex].addEventListener("touchend", () => {
                    isDragging = false;
                    const diff = currentX - startX;

                    if (diff > 100) { // swipe right
                        index--;
                    } else if (diff < -100) { // swipe left
                        index++;
                    }
                    moveToSlide();
                    startAutoScroll();
                });
                trackElement.addEventListener("transitionend", () => {
                    if (index === slides.length + 1) {
                        trackElement.style.transition = "none";
                        index = 1;
                        trackElement.style.transform = `translateX(${-slideWidth * index}px)`;
                    }
                    if (index === 0) {
                        trackElement.style.transition = "none";
                        index = slides.length;
                        trackElement.style.transform = `translateX(${-slideWidth * index}px)`;
                    }
                });
                startAutoScroll();
            }
        });


    } else {
        count = 0
        box.forEach((item, index) => {
            item.addEventListener('mouseenter', () => {
                resetBox(index)
                count = index;
                clearInterval(runauto);
            });
            item.addEventListener('mouseleave', () => {
                autoplay();
            });
        });
        function autoplay() {
            runauto = setInterval(() => {
                count = (++count) % box.length;
                resetBox(count)
            }, 3000);
        }
        function resetBox(index) {
            box.forEach(i => i.classList.remove('active'));
            box[index].classList.add('active');
        }
    }
}
updateSVG(mq);
// Run on page load


tabs.forEach((item, index) => {
    item.addEventListener('click', () => {
        tabs.forEach((i, index1) => { 
            i.classList.remove('active') 
            tabview[index1].classList.remove('active');
        });
        tabs[index].classList.add('active');
        tabview[index].classList.add('active');
    });


});