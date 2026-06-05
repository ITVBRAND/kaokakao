const caseSection = document.querySelector('.case-section');
const caseSwiperEl = caseSection ? caseSection.querySelector('.case-swiper') : null;

if (caseSwiperEl) {
    const caseSlides = caseSwiperEl.querySelectorAll('.case-slide');
    const enableLoop = caseSlides.length > 3;

    const caseSwiper = new Swiper(caseSwiperEl, {
        slidesPerView: 3,
        spaceBetween: 20,
        loop: enableLoop,

        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },

        pagination: false,

        navigation: {
            nextEl: '.case-button-next',
            prevEl: '.case-button-prev',
        },

        breakpoints: {
            1024: { slidesPerView: 3, spaceBetween: 20 },
            768: { slidesPerView: 2, spaceBetween: 16 },
            480: { slidesPerView: 1, spaceBetween: 12 },
        },
    });

    const categoryButtons = caseSection.querySelectorAll('.case-category__item');

    categoryButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter;

            categoryButtons.forEach((item) => {
                item.classList.toggle('active', item === button);
            });

            caseSlides.forEach((slide) => {
                const categories = (slide.dataset.categories || '').trim().split(/\s+/).filter(Boolean);
                const isVisible = filter === 'all' || categories.includes(filter);

                slide.classList.toggle('case-slide--hidden', !isVisible);
                slide.style.display = isVisible ? '' : 'none';
            });

            caseSwiper.update();
            caseSwiper.slideTo(0);
        });
    });
}
