
import contants from '../utils/contants';
import {qs, qsAll} from '../utils/helper';

const handleHeader = () => {
    // add class transition navigation after page ready
    const headerNavigation = qs('.header');
    headerNavigation.classList.add('in-view');

    // add class delay transition menu
    const menulideUp = qsAll('.header-menu .slide-up');
    for (let i = 0; i < menulideUp.length; i++) {
        menulideUp[i].classList.add('delay-' + (i + 1));
    }

    // let checkFixedHeader = function () {
    //     if (contants.lenis.progress > 0.01) {
    //         headerNavigation.classList.add('header-fixed');
    //     } else {
    //         headerNavigation.classList.remove('header-fixed');
    //     }
    // }

    // if (!contants.isHomePage) {
    //     checkFixedHeader();
    //     contants.lenis.on('scroll', function () {
    //         checkFixedHeader();
    //     });
    // }

    if ( null !== headerNavigation &&
        "IntersectionObserver" in window &&
        "IntersectionObserverEntry" in window &&
        "intersectionRatio" in window.IntersectionObserverEntry.prototype
    ) {
        let observer = new IntersectionObserver(entries => {
            if (entries[0].boundingClientRect.y < 0) {
                headerNavigation.classList.add('header-fixed');
            } else {
                headerNavigation.classList.remove('header-fixed');
            }
        });
        observer.observe(document.querySelector(".toppixel"));
    }
};
export default handleHeader;
