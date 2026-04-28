import handleMenuMobile from '../modules/handleMenuMobile';
import handleScroll from '../modules/handleScroll';
import handleButtonTrigger from '../modules/handleButtonTrigger';
import handleHeader from '../modules/handleHeader';
import handleModal from '../modules/handleModal';
import handleTab from '../modules/handleTab';
import handleAccordion from '../modules/handleAccordion';
import handleSlider from '../modules/handleSlider';
import handleHideNav from '../modules/handleHideNav';
import handleYourIR from '../modules/handleYourIR';
import contants from '../utils/contants';
import {
    initCheckTouchDevice,
    initWindowInnerheight,
    isTouchScreendevice,
} from '../utils/helper';
import {gsap} from 'gsap';
import handleFullPageScrolling from '../modules/animate-homepage/handleFullPageScrolling';
import handleHorizontal from '../modules/animate-homepage/handleHorizontal';

const initJs = () => {
    if (document.body.classList.contains('is-home')) {
        contants.isHomePage = true;
        document.documentElement.classList.add('is-home');
    } else {
        contants.isHomePage = false;
        document.documentElement.classList.remove('is-home');
    }
    gsap.config({
        nullTargetWarn: false,
    });

    gsap.set('body', {autoAlpha: 1}, 0);
    handleMenuMobile();
    // !contants.isHomePage && handleScroll();
    handleHideNav();
    initWindowInnerheight();
    initCheckTouchDevice();
    handleHeader();
    handleModal();
    handleTab();
    handleAccordion();
    handleSlider();
    handleButtonTrigger();
    // contants.isHomePage && new handleFullPageScrolling();
    new handleHorizontal();
    handleYourIR();
};

window.addEventListener('load', initJs);

window.addEventListener('resize', () => {
    initWindowInnerheight();
});
