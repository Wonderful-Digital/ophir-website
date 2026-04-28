import contants from '../utils/contants';
import {initCheckTouchDevice, qs, qsAll} from '../utils/helper';

const handleButtonTrigger = () => {
    const body = qs('body');
    const buttons = qsAll('[data-button-trigger]');
    let scrollPosition = 0;

    const openFlyoutForm = function () {
        if (contants.lenis) {
            contants.lenis.stop();
        }
        body.classList.add('trigger-opened');
        if (contants.intentObserver) {
            contants.intentObserver.disable();
        }
        // if (initCheckTouchDevice) {
        //     scrollPosition = window.pageYOffset;
        //     body.style.overflow = "hidden";
        //     body.style.position = "fixed";
        //     body.style.top = `-${scrollPosition}px`;
        //     body.style.width = "100%";
        // }
    }
    const closeFlyoutForm = function () {
        if (contants.lenis) {
            contants.lenis.start();
        }

        body.classList.remove('trigger-opened');
        if (contants.intentObserver) {
            contants.intentObserver.enable();
        }
        // if (initCheckTouchDevice) {
        //     body.style.removeProperty("overflow");
        //     body.style.removeProperty("position");
        //     body.style.removeProperty("top");
        //     body.style.removeProperty("width");
        //     window.scrollTo(0, scrollPosition);
        // }
    }

    // trigger open by target
    buttons.forEach(function (button) {
        button.addEventListener('click', function (e) {
            let target = this.getAttribute('data-target');
            let classActive =
                this.getAttribute('data-class-active') || 'is-open';
            let trigger = target ? qs(target) : body;

            trigger.classList.toggle(classActive);

            if (trigger.classList.contains(classActive)) {
                openFlyoutForm();
            }

            if (
                !trigger.classList.contains(classActive) &&
                !body.classList.contains('is-menu-open') &&
                !body.classList.contains('is-open')
            ) {
                closeFlyoutForm();
            }

            e.preventDefault();
        });
    });

    body.addEventListener('click', function(e){
        if (e.target.classList.contains("flyout-form")) {
            e.target.classList.remove('is-open');
            closeFlyoutForm();
        }
    });

    // open flyout form with hastag start #flyout-form-
    const links = qsAll('a[href^="#"]');
    links.forEach(function (link) {
        link.addEventListener('click', function (e) {
            let hastag = this.getAttribute('href') || '';
            let array = hastag.split('-');

            if (hastag === '#') return false;

            let htEle = qs(hastag);
            if ('#flyout' === array[0] && htEle) {
                htEle.classList.toggle('is-open');
                e.preventDefault();
            }
        });
    });

    // copy button
    const buttonCopy = qsAll('[data-copy]');
    buttonCopy.forEach(function (ele) {
        ele.addEventListener('click', function (e) {
            navigator.clipboard.writeText(this.getAttribute('data-copy'));
            ele.classList.add('copied');

            setTimeout(function () {
                ele.classList.remove('copied');
            }, 2000);
            e.preventDefault();
        });
    });
};
export default handleButtonTrigger;
