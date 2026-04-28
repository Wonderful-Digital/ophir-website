import contants from '../utils/contants';
import Lenis from '@studio-freight/lenis';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
import {gsap} from 'gsap';

const handleScroll = () => {
    gsap.registerPlugin(ScrollTrigger);
    //lenis
    contants.lenis = new Lenis({
        duration: 1.65,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    });

    // contants.lenis.on('scroll', () => ScrollTrigger.update());

    gsap.ticker.add((time) => {
        contants.lenis.raf(time * 1000);
    });

    // gsap.ticker.lagSmoothing(0);
};

export default handleScroll;
