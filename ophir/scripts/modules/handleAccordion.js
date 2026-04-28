import {gsap} from 'gsap';
import {qsAll} from '../utils/helper';
const handleAccordion = () => {
    const accordions = qsAll('.accordion');

    accordions.forEach(function (accordion, i) {
        const groups = gsap.utils.toArray(
            accordion.querySelectorAll('.accordion-group'),
        );
        const menus = gsap.utils.toArray(
            accordion.querySelectorAll('.accordion-menu'),
        );
        const animations = [];

        groups.forEach((group) => createAnimation(group));

        menus.forEach((menu) => {
            menu.addEventListener('click', () => toggleAnimation(menu));
        });

        function toggleAnimation(menu) {
            // Save the current state of the clicked animation
            const selectedReversedState = menu.animation.reversed();

            // Reverse all animations
            animations.forEach((animation) => animation.reverse());

            // Set the reversed state of the clicked accordion element to the opposite of what it was before
            menu.animation.reversed(!selectedReversedState);

            var parent = menu.parentElement;
            var active = parent.classList.contains('is-opened');
            parent.classList.toggle('is-opened', !active);

            groups.forEach((group) => {
                if (group != parent && !active) {
                    group.classList.remove('is-opened');
                }
            });
        }

        function createAnimation(element) {
            const menu = element.querySelector('.accordion-menu');
            const box = element.querySelector('.accordion-content');

            gsap.set(box, {height: 'auto'});

            // Keep a reference to the animation on the menu item itself
            const tween = gsap.from(box, {
                height: 0,
                duration: 0.5,
                ease: 'power1.inOut',
                onStart: function () {
                    element.classList.add('is-opened');
                },
                reversed: true,
            });

            menu.animation = tween;
            animations.push(tween);
        }
    });
};
export default handleAccordion;
