import imagesLoaded from 'imagesloaded';
import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';

const qs = (element) => {
    return document.querySelector(element);
};
const qsAll = (elements) => {
    return [...document.querySelectorAll(elements)];
};
const isTouchScreendevice = () => {
    return (
        'ontouchstart' in window ||
        navigator.maxTouchPoints > 0 ||
        navigator.msMaxTouchPoints > 0
    );
};
const distMetric = (x, y, x2, y2) => {
    const xDiff = x - x2;
    const yDiff = y - y2;
    return xDiff * xDiff + yDiff * yDiff;
};

const closestEdge = (x, y, w, h) => {
    const topEdgeDist = distMetric(x, y, w / 2, 0);
    const bottomEdgeDist = distMetric(x, y, w / 2, h);
    const leftEdgeDist = distMetric(x, y, 0, h / 2);
    const rightEdgeDist = distMetric(x, y, w, h / 2);
    const min = Math.min(
        topEdgeDist,
        bottomEdgeDist,
        leftEdgeDist,
        rightEdgeDist,
    );
    switch (min) {
        case leftEdgeDist:
            return 'left';
        case rightEdgeDist:
            return 'right';
        case topEdgeDist:
            return 'top';
        case bottomEdgeDist:
            return 'bottom';
    }
};
const throttle = (func, delay) => {
    let timeout;
    return function () {
        const context = this;
        const args = arguments;

        if (!timeout) {
            timeout = setTimeout(() => {
                timeout = null;
                func.apply(context, args);
            }, delay);
        }
    };
};

const debounce = (func, wait) => {
    let timeout;
    return function () {
        const context = this;
        const args = arguments;

        clearTimeout(timeout);
        timeout = setTimeout(() => {
            func.apply(context, args);
        }, wait);
    };
};

const initWindowInnerheight = () => {
    let vh = window.innerHeight * 0.01,
        vhHeader = document.querySelector('header').offsetHeight;
    document.documentElement.style.setProperty('--vhHeader', `${vhHeader}px`);
    document.documentElement.style.setProperty('--vh', `${vh}px`);

    let winH = window.innerHeight;
    if (winH <= 850 && winH >= 769) {
        document.documentElement.classList.add('min-win');
    } else {
        document.documentElement.classList.remove('min-win');
    }
};

const getDemensionPromoForm = () => {
    const header = qs('.header');
    if (header) {
        let vHeader = header.offsetHeight;

        document.documentElement.style.setProperty('--vHeader', `${vHeader}px`);
    }
};

const toggleHoverState = () => {
    const links = [...document.getElementsByTagName('a')];

    links.forEach((link) => {
        if (link.getAttribute('href') == null) {
            link.parentElement.classList.add('no-hover');
            link.classList.add('no-hover');
        }
    });
};

const initCheckTouchDevice = () => {
    if (isTouchScreendevice()) {
        document.documentElement.classList.add('touch');
        document.documentElement.classList.remove('no-touch');
    } else {
        document.documentElement.classList.remove('touch');
        document.documentElement.classList.add('no-touch');
    }

    window.addEventListener('resize', () => {
        if (isTouchScreendevice()) {
            document.documentElement.classList.add('touch');
            document.documentElement.classList.remove('no-touch');
        } else {
            document.documentElement.classList.remove('touch');
            document.documentElement.classList.add('no-touch');
        }
    });
};

const preloadImages = (selector = 'img') => {
    return new Promise((resolve) => {
        imagesLoaded(
            document.querySelectorAll(selector),
            {background: true},
            resolve,
        );
    });
};

const useParallax = (elements) => {
    elements.forEach((element) => {
        const child = element.firstElementChild.firstElementChild;
        gsap.fromTo(
            child,
            {
                y: () => element.offsetHeight - child.offsetHeight,
            },
            {
                scrollTrigger: {
                    trigger: element,
                    scrub: true,
                    invalidateOnRefresh: true,
                },
                y: 0,
                ease: 'none',
            },
        );
    });
};

const MathMap = (x, a, b, c, d) => {
    return parseFloat((((x - a) * (d - c)) / (b - a) + c).toFixed(3));
};

const lerp = (start, end, t) => {
    return start * (1 - t) + end * t;
};

export {
    qs,
    qsAll,
    isTouchScreendevice,
    distMetric,
    closestEdge,
    debounce,
    initWindowInnerheight,
    initCheckTouchDevice,
    preloadImages,
    useParallax,
    getDemensionPromoForm,
    toggleHoverState,
    MathMap,
    lerp,
    throttle
};
