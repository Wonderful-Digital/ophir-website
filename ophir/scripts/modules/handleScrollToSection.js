import {qsAll} from '../utils/helper';
import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
import {ScrollToPlugin} from 'gsap/ScrollToPlugin';
import contants from '../utils/contants';
export default class ScrollToSection {
    constructor() {
        gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);
        this.links = qsAll('.js-scrollTo');
        this.linkTargets = this.links.map((link) =>
            document.querySelector(link.getAttribute('href')),
        );

        this.offset = -100;

        this.bindEvent();
    }

    bindEvent() {
        this.links.forEach((link, i) => {
            let target = this.linkTargets[i];
            link.addEventListener('click', this.onClick.bind(this, target));
        });
    }

    onClick(target, e) {
        e.preventDefault();

        // Get the current scroll position
        const currentScrollY = window.scrollY;

        // Get the target scroll position
        const targetScrollY = target.offsetTop;

        // Determine the scrolling direction
        if (currentScrollY < targetScrollY) {
            // Scrolling down
            this.offset = -100;
        } else {
            // Scrolling up
            this.offset = -176;
        }

        // Perform the scroll animation
        contants.lenis.scrollTo(target, {
            duration: 1.65,
            offset: this.offset,
        });
    }
}
