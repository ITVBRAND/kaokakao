/* burger menu */

const burgerBtn = document.querySelector('.header-burger__btn');
const burgerModal = document.querySelector('.burger-modal');
const burgerClose = document.querySelector('.burger-close');

const openBurger = () => {
    burgerModal.classList.add('burger-modal--open');
    document.body.style.overflow = 'hidden';
};

const closeBurger = () => {
    burgerModal.classList.remove('burger-modal--open');
    document.body.style.overflow = '';
};

burgerBtn?.addEventListener('click', openBurger);
burgerClose?.addEventListener('click', closeBurger);

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && burgerModal?.classList.contains('burger-modal--open')) {
        closeBurger();
    }
});

/* fixed header on scroll */

const header = document.querySelector('.header');

if (header) {
    let spacer = null;
    const scrollThreshold = 1;

    const setFixed = () => {
        if (header.classList.contains('header--fixed')) {
            return;
        }

        const height = header.offsetHeight;

        header.classList.add('header--fixed');
        spacer = document.createElement('div');
        spacer.className = 'header-spacer';
        spacer.setAttribute('aria-hidden', 'true');
        spacer.style.height = `${height}px`;
        header.after(spacer);
    };

    const unsetFixed = () => {
        if (!header.classList.contains('header--fixed')) {
            return;
        }

        header.classList.remove('header--fixed');
        spacer?.remove();
        spacer = null;
    };

    const onScroll = () => {
        if (window.scrollY > scrollThreshold) {
            setFixed();
        } else {
            unsetFixed();
        }
    };

    const onResize = () => {
        if (spacer) {
            spacer.style.height = `${header.offsetHeight}px`;
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onResize);
    onScroll();
}
