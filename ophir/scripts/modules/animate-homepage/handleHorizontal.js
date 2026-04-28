
import {gsap} from 'gsap';
import contants from "../../utils/contants";
import {ScrollTrigger} from 'gsap/ScrollTrigger';
import handleSplitText from "../handleSplitText";
import animationSetup from "../../utils/animation-init";

export default class handleHorizontal {
    constructor() {
        if(contants.isHomePage) {
            handleSplitText();
            new animationSetup();
        }

        this.mm = gsap.matchMedia();
        this.mm.add('(min-width: 769px)', () => {
            this.init();

            if(contants.isHomePage) {
                let swipePanels = gsap.utils.toArray('section');

                swipePanels.forEach((sec) => {
                    new animationSetup(sec);
                });
            }
        });


        this.mm.add('(max-width: 768px)', () => {
            this.initMobile();

            if(contants.isHomePage) {
                let swipePanels = gsap.utils.toArray('section');

                swipePanels.forEach((sec) => {
                    sec.removeAttribute('style');
                    let inner = sec.querySelector('.scroll-horizontal-data');
                    if(inner) {
                        inner.removeAttribute('style');
                    }
                });
            }
        });
    }

    init() {
        gsap.registerPlugin(ScrollTrigger);

        // Select all elements with class "container"
        let scenes = document.querySelectorAll(".right-images");

        scenes.forEach((scene) => {
            // Select all elements with class "horizontal" within each "container"
            let containers_h = scene.querySelectorAll(".scroll-horizontal-inner");

            containers_h.forEach((container) => {
                // Select all elements with class "slide" within each "horizontal" container
                let sectionshrz1 = gsap.utils.toArray(container.querySelectorAll(".scroll-horizontal-data"));

                // Create a timeline for the animation
                let tl1 = gsap.timeline({
                    scrollTrigger: {
                        pin: scene, // Change this to 'scene' instead of '.container'
                        // markers: true,
                        scrub: true,
                        trigger: container,
                        snap: 1 / (container.scrollWidth - document.documentElement.clientWidth),
                        invalidateOnRefresh: true,
                        start: () => "center 50%",
                        end: () => "+=" + (container.scrollWidth - document.documentElement.clientWidth) * 1.5, // Use a function for end property
                    },
                });

                // Animation to move the slides horizontally
                tl1.to(
                    sectionshrz1,
                    {
                        x: () => -(container.scrollWidth - document.documentElement.clientWidth) + "px",
                        duration: 1,
                        ease: "none",
                    },
                    0
                );

                tl1.to({}, {duration: 0});
            });
        });
    }

    initMobile() {
        if(contants.isHomePage) {
            let swipePanels = gsap.utils.toArray('section');

            swipePanels.forEach((sec) => {
                new animationSetup(sec, true);
            });
        }
    }
};
