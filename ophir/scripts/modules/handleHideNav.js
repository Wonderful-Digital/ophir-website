import contants from '../utils/contants';
import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
import {isTouchScreendevice, qs} from '../utils/helper';

export default function handleHideNav() {
    gsap.registerPlugin(ScrollTrigger);
    const qs = (element) => {
        return document.querySelector(element);
    };

    let hidden = false;
    let lastScrollTop = 0;
    let isSticky = false;
    let stopHandleScroll = false;
    let headerNavigation = qs('.header');
    let insidePageHeader = qs('.inside-page-header');

    const nav = qs('.header');
    const body = qs('body');

    function hideNav() {
        if (!hidden && !isSticky) {
            hidden = true;
            gsap.killTweensOf(nav);
            gsap.to(nav, {
                y: '-100%',
                ease: 'power3.inOut',
                duration: 0.6,
                overwrite: true,
                onStart: function () {
                    contants.isHideNav = true;
                    body.classList.add('hideNav');
                }
            });
        }
    }

    function showNav() {
        if (hidden) {
            hidden = false;
            gsap.killTweensOf(nav);
            gsap.to(nav, {
                y: '0%',
                ease: 'power3.easeOut',
                duration: 0.6,
                overwrite: true,
                onStart: function () {
                    contants.isHideNav = false;
                    body.classList.remove('hideNav');
                }
            });
        }
    }

    window.addEventListener('scroll', function() {
        if (stopHandleScroll || isSticky) return;
        let nowScrollTop = Math.abs(window.scrollY);
        // if (lastScrollTop !== nowScrollTop) {
        if (Math.abs(lastScrollTop - nowScrollTop)) {
            if (lastScrollTop < nowScrollTop) {
                hideNav();
            } else {
                showNav();
            }
            lastScrollTop = nowScrollTop;
        }
        // }
    });

    // window.addEventListener("scroll", function(){
    //     var st = window.pageYOffset || document.documentElement.scrollTop;
    //     if (st > lastScrollTop){
    //         hideNav();
    //     } else {
    //         showNav();
    //     }
    //     lastScrollTop = st;
    // }, false);

    // !contants.isHomePage &&
    //     contants.lenis.on('scroll', (scroll) => {
    //         if (stopHandleScroll || isSticky) return;
    //         let nowScrollTop = Math.abs(scroll.scroll);
    //         if (Math.abs(lastScrollTop - nowScrollTop)) {
    //             if (lastScrollTop < nowScrollTop) {
    //                 hideNav();
    //             } else {
    //                 showNav();
    //             }
    //
    //             lastScrollTop = nowScrollTop;
    //         }
    //     });

    // if (contants.isHomePage && isTouchScreendevice()) {
    //     const ST = ScrollTrigger.create({
    //         trigger: 'body',
    //         start: 0,
    //         end: 'bottom bottom',
    //         onUpdate: (self) => {
    //             if (stopHandleScroll || isSticky) return;
    //             let nowScrollTop = Math.abs(self.progress);
    //             if (Math.abs(lastScrollTop - nowScrollTop)) {
    //                 if (lastScrollTop < nowScrollTop) {
    //                     hideNav();
    //                 } else {
    //                     showNav();
    //                 }
    //                 lastScrollTop = nowScrollTop;
    //             }
    //
    //             if (self.progress > 0.01) {
    //                 headerNavigation.classList.add('header-fixed');
    //             } else {
    //                 headerNavigation.classList.remove('header-fixed');
    //             }
    //         },
    //     });
    // }
}
