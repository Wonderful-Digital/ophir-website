import {gsap} from 'gsap';
import {qs, qsAll, debounce, throttle} from '../../utils/helper';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
import { CustomEase } from "gsap/CustomEase";
import Observer from 'gsap/Observer';
import handleSplitText from '../../modules/handleSplitText';
import animationSetup from '../../utils/animation-init';

import Player from "@vimeo/player";
import { Lethargy } from "lethargy-ts";
import contants from "../../utils/contants";

export default class handleFullPageScrolling {
    constructor() {

        gsap.registerPlugin(ScrollTrigger, Observer, CustomEase);
        CustomEase.create(
            'myEase',
            'M0,0 C0.272,0 0.444,0.452 0.525,0.628 0.59,0.768 0.744,1 1,1 "'
        )

        this.mm = gsap.matchMedia();

        handleSplitText();
        new animationSetup();

        this.mm.add('(min-width: 769px)', () => {
            this.init();
        });

        this.mm.add('(max-width: 768px)', () => {
            this.initMobile();
        });
    }

    init() {
        let tabletRunning = false,
            desktopRunning = true,
            body = qs('body'),
            currentIndex = -1,
            animating,
            isScrolling,
            isHozScrolling,
            isHorizontalScrollRunning = false,
            isScrollingDown = false,
            movement,
            windowInnerWidth = window.innerWidth > 1440 ? 1980 : 1440,
            ratioMovement = 0.98,
            hozCompleteDelay = setTimeout(function() {
                console.log("hozCompleteDelay");
            }, 100),
            fixedScrollDistance = 100, // Set a fixed scroll distance in pixels
            lethargy = new Lethargy({
                sensitivity: 25,
                inertiaDecay: 0.95,
                delay: 150,
                highVelocity: 150
            }),
            swipePanels = gsap.utils.toArray('section'),
            container = qs('#container-wraper');

        console.log(ratioMovement, "ratioMovement", windowInnerWidth, "windowInnerWidth", window.innerWidth, "window.innerWidth");
        // set second panel two initial 100%
        gsap.set(swipePanels.slice(1), {yPercent: 100});

        // close all modal
        let modals = qsAll('.modal.show');
        modals.forEach(function (modal, i) {
            modal.querySelector('.btn-close').click();
        });

        // set z-index levels for the swipe panels
        gsap.set(swipePanels, {
            zIndex: (i) => i,
            attr: {'data-index': (i) => i}
        });

        function verticleUpDirection() {
            console.log("verticleUpDirection");
            if (!body.classList.contains('trigger-opened')) {
                if (currentIndex < swipePanels.length - 1) {
                    Promise.all([
                        gotoPanel(currentIndex + 1, true)
                    ]).then(result => console.log("onUp - goToPanel"));
                }
            }
        }

        function verticleDownDirection() {
            console.log("verticleDownDirection");
            if (!body.classList.contains('trigger-opened')) {
                if (currentIndex > 0) {
                    Promise.all([
                        gotoPanel(currentIndex - 1, false)
                    ]).then(result => console.log("onDown - goToPanel"));
                }
            }
        }

        // create an observer and disable it to start
        var hadRun = false;
        contants.intentObserver = Observer.create({
            type: 'wheel, scroll',
            debounce: true,
            lockAxis: true,
            target: 'main',
            wheelSpeed: -1,
            tolerance: 10,
            preventDefault: true,
            allowClicks: true,
            onUp: (self) => {
                self.event.preventDefault();
                console.log("onUp");
                if ((currentIndex + 1) > swipePanels.length) {
                    return;
                }
                if(lethargy.check(self.event) == true & hadRun == false) {
                    if(canScroll()) {
                        if(swipePanels[currentIndex].classList.contains('scroll-horizontal')) {
                            console.log(isHorizontalScrollRunning, "isHorizontalScrollRunning", animating, "animating", movement);
                        } else {
                            console.log(isHorizontalScrollRunning, "isHorizontalScrollRunning", animating, "animating");
                        }
                        if(swipePanels[currentIndex].classList.contains('scroll-horizontal') && isScrollingDown == false && animating == false && isHorizontalScrollRunning == false) {
                            isHorizontalScrollRunning = true;
                            animating = true;
                            console.log("Can not go UP");
                        }
                        if(animating == false && isHorizontalScrollRunning == false) {
                            Promise.all([
                                verticleUpDirection(),
                                hadRun = true
                            ]).then(result => { console.log("onUp - intentObserver - vc"); hadRun = false; isScrollingDown = true; });
                        }
                        if(canHozScroll) {
                            if(swipePanels[currentIndex].classList.contains('scroll-horizontal') && animating == true && isHorizontalScrollRunning == true) {
                                console.log(isHorizontalScrollRunning, "isHorizontalScrollRunning", animating, "animating", movement);
                                if (movement.prog === movement.start) {
                                    Promise.all([
                                        hozScrollDownDirection(currentIndex, false),
                                        hadRun = true
                                    ]).then(result => { console.log("onUp - intentObserver - hz but Down"); hadRun = false; isScrollingDown = false; isHorizontalScrollRunning = false;});
                                }
                                if(movement.prog !== movement.end) {
                                    Promise.all([
                                        hozScrollUpDirection(currentIndex, true),
                                        hadRun = true
                                    ]).then(result => { console.log("onUp - intentObserver - hz"); hadRun = false; isScrollingDown = true; isHorizontalScrollRunning = false;});

                                } else {
                                    // animating = false;
                                    // setTimeout(function() {
                                    Promise.all([
                                        verticleUpDirection(),
                                        hadRun = true
                                    ]).then(result => { console.log("onUp - intentObserver - hz vc"); hadRun = false; isScrollingDown = true; });
                                    // }, 300)
                                }
                            }
                        }
                    } else {
                        return
                    }
                } else {
                    return
                }
            },
            onDown: (self) => {
                self.event.preventDefault();
                console.log("onDown");
                if ((currentIndex - 1) < 0) {
                    return;
                }
                if(lethargy.check(self.event) == true & hadRun == false) {
                    if(canScroll()) {
                        if(swipePanels[currentIndex].classList.contains('scroll-horizontal')) {
                            console.log(isHorizontalScrollRunning, "isHorizontalScrollRunning", animating, "animating", movement);
                        } else {
                            console.log(isHorizontalScrollRunning, "isHorizontalScrollRunning", animating, "animating");
                        }
                        if(swipePanels[currentIndex].classList.contains('scroll-horizontal') && isScrollingDown == true && animating == false && isHorizontalScrollRunning == false) {
                            isHorizontalScrollRunning = true;
                            animating = true;
                            console.log("Can not go Down");
                        }
                        if(animating == false && isHorizontalScrollRunning == false) {
                            Promise.all([
                                verticleDownDirection(),
                                hadRun = true
                            ]).then(result => { console.log("onDown - intentObserver - vc"); hadRun = false; isScrollingDown = false; });
                        }
                        if(canHozScroll()) {
                            if(swipePanels[currentIndex].classList.contains('scroll-horizontal') && animating == true && isHorizontalScrollRunning == true) {
                                console.log(isHorizontalScrollRunning, "isHorizontalScrollRunning", animating, "animating", movement);
                                if (movement.prog === movement.end) {
                                    Promise.all([
                                        hozScrollUpDirection(currentIndex, true),
                                        hadRun = true
                                    ]).then(result => { console.log("onDown - intentObserver - hz but UP"); hadRun = false; isScrollingDown = false; isHorizontalScrollRunning = false;});
                                }
                                if(movement.prog !== movement.start) {
                                    Promise.all([
                                        hozScrollDownDirection(currentIndex, false),
                                        hadRun = true
                                    ]).then(result => { console.log("onDown - intentObserver - hz"); hadRun = false; isScrollingDown = false; isHorizontalScrollRunning = false;});
                                } else {
                                    // setTimeout(function() {
                                    Promise.all([
                                        verticleDownDirection(),
                                        hadRun = true
                                    ]).then(result => { console.log("onDown - intentObserver - hz vc"); hadRun = false; isScrollingDown = false; });
                                    // }, 300);
                                }
                            }
                        }
                    } else {
                        return
                    }
                } else {
                    return
                }
            },
            onPress: (self) => {
                // on touch devices like iOS, if we want to prevent scrolling, we must call preventDefault() on the touchstart (Observer doesn't do that because that would also prevent side-scrolling which is undesirable in most cases)
                ScrollTrigger.isTouch && self.event.preventDefault();
            },
        });

        ScrollTrigger.addEventListener("scrollEnd", () => {
            isScrolling = false;
            isHozScrolling = false;
            // console.log('scrollEnd', "isScrolling", isScrolling, "isHozScrolling", isHozScrolling)
        });

        function canScroll() {
            // if (isScrolling) {
            //   return false;
            // }
            // isScrolling = true;
            return true;
        }

        function canHozScroll() {
            // if (isHozScrolling) {
            //   return false;
            // }
            // isHozScrolling = true;
            return true;
        }
        // pin swipe section and initiate observer
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: 'main',
                pin: true,
                start: 'top top',
                wheelSpeed: -1,
                end: '+=1',
                debounce: true,
                onEnter: () => {
                    if(!body.classList.contains('trigger-opened')) {
                        !animating && gotoPanel(currentIndex + 1, true)
                    }
                },
                onEnterBack: () => {
                    if (!body.classList.contains('trigger-opened')) {
                        !animating && gotoPanel(currentIndex - 1, false);
                    }
                },
            },
        });

        // add side nav
        let sidenav = document.createElement("div");
        let navDots = [];
        sidenav.className = 'side-nav';
        sidenav.setAttribute('data-index-active', 0);
        container.append(sidenav);
        swipePanels.forEach(function (sec, i) {
            if (sec.classList.contains('section-side-nav')) {
                let item = document.createElement("div");
                let span = document.createElement("span");
                let span2 = document.createElement("span");
                let title = sec.getAttribute("section-title") || '';

                span2.innerText = title;
                span.append(span2);
                item.append(span);
                item.className = 'side-nav-item';
                item.setAttribute('data-index', i);
                item.setAttribute('section-title', title);
                navDots.push(item);
                item.addEventListener('click', (e) => {
                    const currentElement = e.currentTarget;
                    // const currentIndex = parseInt(currentElement.getAttribute('data-index'));

                    if (!currentElement.classList.contains('current')) {
                        gotoPanel(i, currentIndex < i);

                        // navDots.forEach((navDot) => {
                        //     if (navDot !== currentElement && navDot.classList.contains('current')) {
                        //         navDot.classList.remove('current');
                        //     }
                        // });

                        // currentElement.classList.add('current');
                        // currentElement.parentElement.setAttribute('data-index-active', currentIndex);

                        animating = false;
                        isHorizontalScrollRunning = false;

                        swipePanels.forEach(function (_sec, _i) {
                            if (0 <= _i && i > _i) {
                                gsap.to(_sec, {
                                    yPercent: 0,
                                    ease: 'Power3.easeInOut',
                                    duration: 0.75,
                                    onComplete: () => {
                                        new animationSetup(_sec);
                                        // Check if the current swipePanel does not contain 'scroll-horizontal' class
                                        if (!_sec.classList.contains('scroll-horizontal')) {
                                            animating = false;
                                            isHorizontalScrollRunning = false;
                                        }

                                        // Check index and scroll-horizontal class
                                        if (_i > 0 && _i <= swipePanels.length && _sec.classList.contains('scroll-horizontal')) {
                                            animating = true;
                                            isHorizontalScrollRunning = true;
                                            console.log("On Hoz by Goto", animating, "animating", isHorizontalScrollRunning, "isHorizontalScrollRunning");
                                            const inner = _sec.querySelector('.scroll-horizontal-inner');
                                            movement = {
                                                start: 0,
                                                end: parseInt(inner.getAttribute('end')) || (Math.round(-Math.abs((-(_sec.scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement),
                                                prog: parseInt(inner.getAttribute('prog')) || 0,
                                                fixedScrollDistance: parseInt(inner.getAttribute('fixedScrollDistance')) || (-Math.round(-Math.abs((-(_sec.scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement)
                                            };
                                            inner.setAttribute('prog', movement.prog);
                                            inner.setAttribute('end', movement.end);
                                            inner.setAttribute('fixedScrollDistance', movement.fixedScrollDistance);
                                        }
                                    }
                                });
                            } else if (_i > i && _i <= swipePanels.length) {
                                gsap.to(_sec, {
                                    yPercent: 100,
                                    ease: 'Power3.easeInOut',
                                    duration: 0.75,
                                    onComplete: () => {
                                        new animationSetup(_sec);
                                        if (!_sec.classList.contains('scroll-horizontal')) {
                                            animating = false;
                                            isHorizontalScrollRunning = false;
                                        }

                                        // Check index and scroll-horizontal class
                                        if (_i > 0 && _i <= swipePanels.length && _sec.classList.contains('scroll-horizontal')) {
                                            animating = true;
                                            isHorizontalScrollRunning = true;
                                            console.log("On Hoz by Goto", animating, "animating", isHorizontalScrollRunning, "isHorizontalScrollRunning");
                                            const inner = _sec.querySelector('.scroll-horizontal-inner');
                                            movement = {
                                                start: 0,
                                                end: parseInt(inner.getAttribute('end')) || (Math.round(-Math.abs((-(_sec.scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement),
                                                prog: parseInt(inner.getAttribute('prog')) || 0,
                                                fixedScrollDistance: parseInt(inner.getAttribute('fixedScrollDistance')) || (-Math.round(-Math.abs((-(_sec.scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement)
                                            };
                                            inner.setAttribute('prog', movement.prog);
                                            inner.setAttribute('end', movement.end);
                                            inner.setAttribute('fixedScrollDistance', movement.fixedScrollDistance);
                                        }
                                    }
                                });
                            }
                        });

                        console.log("Clickable", "animating", animating, "isHorizontalScrollRunning", isHorizontalScrollRunning, "currentIndex", currentIndex, "i", i);
                    }
                });

                sidenav.append(item);
            }
        });

        function hozScrollUpDirection(index, isScrollingDown) {
            if(swipePanels[index].classList.contains('scroll-horizontal')) {
                clearTimeout(hozCompleteDelay);
                animating = true;
                isHorizontalScrollRunning = true;
                const inner = swipePanels[index].querySelector('.scroll-horizontal-inner');
                console.log(windowInnerWidth, "windowInnerWidth");
                movement = {
                    start: 0,
                    end: parseInt(inner.getAttribute('end')) || (Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement),
                    prog: parseInt(inner.getAttribute('prog')) || 0,
                    fixedScrollDistance: parseInt(inner.getAttribute('fixedScrollDistance')) || (-Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement)
                };
                inner.setAttribute('prog', movement.prog);
                inner.setAttribute('end', movement.end);
                inner.setAttribute('fixedScrollDistance', movement.fixedScrollDistance);
                if (movement.prog == 0) {
                    console.log("in condition", movement);
                    movement.prog = (parseInt(inner.getAttribute('prog')) - movement.fixedScrollDistance);
                    let xToUL = gsap.utils.pipe(
                        gsap.quickTo(inner, 'x', {
                            ease: "power3",
                            duration: .8,
                            onUpdate: () => {
                                inner.setAttribute('prog', movement.prog);
                            },
                            onCompletee: () => {
                                inner.setAttribute('prog', movement.prog);
                                hozCompleteDelay = setTimeout(function() {
                                    animating = false;
                                    // isHorizontalScrollRunning = false;
                                }, 380);
                            },
                        }),
                    );

                    xToUL(movement.prog);
                }
                console.log(currentIndex, index, isScrollingDown, movement, "movement", "hozScrollUpDirection");
            }
        }

        function hozScrollDownDirection(index, isScrollingDown) {
            if(swipePanels[index].classList.contains('scroll-horizontal')) {
                clearTimeout(hozCompleteDelay);
                animating = true;
                isHorizontalScrollRunning = true;
                const inner = swipePanels[index].querySelector('.scroll-horizontal-inner');
                movement = {
                    start: 0,
                    end: parseInt(inner.getAttribute('end')) || (Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement),
                    prog: parseInt(inner.getAttribute('prog')) || 0,
                    fixedScrollDistance: parseInt(inner.getAttribute('fixedScrollDistance')) || (-Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement)
                };
                inner.setAttribute('prog', movement.prog);
                inner.setAttribute('end', movement.end);
                inner.setAttribute('fixedScrollDistance', movement.fixedScrollDistance);

                if (movement.prog == movement.end) {
                    console.log("in condition", movement);
                    movement.prog = (parseInt(inner.getAttribute('prog')) + (movement.fixedScrollDistance));
                    let xToUL = gsap.utils.pipe(
                        gsap.quickTo(inner, 'x', {
                            ease: "power3",
                            duration: .8,
                            onUpdate: () => {
                                inner.setAttribute('prog', movement.prog);
                            },
                            onCompletee: () => {
                                inner.setAttribute('prog', movement.prog);
                                hozCompleteDelay = setTimeout(function() {
                                    animating = false;
                                    //     isHorizontalScrollRunning = false;
                                }, 380);
                            },
                        }),
                    );

                    xToUL(movement.prog);
                }

                console.log(currentIndex, index, isScrollingDown, movement, "movement",  "hozScrollDownDirection");
            }
        }

        //stop video
        const controlVideo = function (element, ctrl) {
            let video = element.querySelector('video'),
                iframe = element.querySelector('iframe'),
                player = null;
            if (video) {
                player = video;
            } else if (iframe) {
                player = new Player(iframe);
            }
            if(player && ctrl === 'pause') {
                player.pause();
            } else if (player && ctrl === 'play') {
                player.play();
            }
        }

        // Play then Pause
        swipePanels.forEach(function (sec, i) {
            controlVideo(sec, 'play');
            controlVideo(sec, 'pause');
        });

        // handle the panel swipe animations
        function gotoPanel(index, isGoToScrollingDown) {
            console.log(index, "gotopanel INdex", isGoToScrollingDown, "isGoToScrollingDown");
            const headerNavigation = qs('.header');
            animating = true;
            if (index !== -1 && index !== 0) {
                headerNavigation.classList.add('header-fixed');
            } else {
                headerNavigation.classList.remove('header-fixed');
            }

            console.log("Beginning of gotoPanel", animating);

            if(currentIndex > -1 && swipePanels[currentIndex].classList.contains('video-background')) {
                controlVideo(swipePanels[currentIndex], 'pause');
            }

            if(swipePanels[index].classList.contains('video-background')) {
                controlVideo(swipePanels[index], 'play');
            }

            if (swipePanels[index]) {
                new animationSetup(swipePanels[index]);
            }

            if (index != -1 && swipePanels[index].classList.contains('scroll-horizontal')) {
                isHorizontalScrollRunning = true;
                animating = true;
                const inner = swipePanels[index].querySelector('.scroll-horizontal-inner');
                movement = {
                    start: 0,
                    end: parseInt(inner.getAttribute('end')) || (Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement),
                    prog: parseInt(inner.getAttribute('prog')) || 0,
                    fixedScrollDistance: parseInt(inner.getAttribute('fixedScrollDistance')) || (-Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement)
                };
                inner.setAttribute('prog', movement.prog);
                inner.setAttribute('end', movement.end);
                inner.setAttribute('fixedScrollDistance', movement.fixedScrollDistance);
            }


            let target = isGoToScrollingDown
                ? swipePanels[index]
                : swipePanels[currentIndex];

            // let target = swipePanels[index];
            // console.log(index, "index", currentIndex, "currentIndex", target, "target", isGoToScrollingDown,"isGoToScrollingDown");

            gsap.to(target, {
                yPercent: isGoToScrollingDown ? 0 : 100,
                ease: 'myEase',
                duration: .75,
                // autoAlpha: 1,
                // delay: 0,
                onComplete: () => {
                    console.log("goToPanel - gsap.to onComplete");
                    const items = qsAll('.side-nav .side-nav-item');
                    currentIndex = index;
                    items.forEach(function (item, i) {
                        let _indexItem = parseInt(item.getAttribute('data-index')),
                            _indexCurrent = parseInt(swipePanels[currentIndex].getAttribute('data-index'));

                        if (_indexItem === _indexCurrent) {
                            items[i].classList.add('current');
                            items[i].parentElement.setAttribute('data-index-active', _indexItem);
                        } else {
                            items[i].classList.remove('current');
                        }
                    });

                    if (swipePanels[index].classList.contains('text-image-50-50')) {
                        setTimeout(function() {
                            animating = false;
                            isHorizontalScrollRunning = false;
                        }, 350)
                    } else if (!swipePanels[index].classList.contains('scroll-horizontal') && !swipePanels[index].classList.contains('text-image-50-50')) {
                        // Should wait all animation running
                        // setTimeout(function() {
                        animating = false;
                        isHorizontalScrollRunning = false;
                        // }, 0)
                    }

                    if (index > 0 && index <= swipePanels.length && swipePanels[index].classList.contains('scroll-horizontal')) {
                        animating = true;
                        isHorizontalScrollRunning = true;
                        console.log("On Hoz by Goto",animating, "animating", isHorizontalScrollRunning,"isHorizontalScrollRunning");
                        const inner = swipePanels[index].querySelector('.scroll-horizontal-inner');
                        movement = {
                            start: 0,
                            end: parseInt(inner.getAttribute('end')) || (Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement),
                            prog: parseInt(inner.getAttribute('prog')) || 0,
                            fixedScrollDistance: parseInt(inner.getAttribute('fixedScrollDistance')) || (-Math.round(-Math.abs((-(swipePanels[index].scrollWidth - window.innerWidth))/fixedScrollDistance)) * fixedScrollDistance * ratioMovement)
                        };
                        inner.setAttribute('prog', movement.prog);
                        inner.setAttribute('end', movement.end);
                        inner.setAttribute('fixedScrollDistance', movement.fixedScrollDistance);
                    }
                },
            });
        }

        window.addEventListener('resize', function(event){
            if(window.innerWidth > 768 && desktopRunning === false) {
                tabletRunning = false;
                desktopRunning = true;
                console.log("tabletRunning", tabletRunning, "desktopRunning", desktopRunning);
                // this.window.location.reload();
            } else if (window.innerWidth < 769 && tabletRunning === false) {
                tabletRunning = true;
                desktopRunning = false;
                console.log("tabletRunning", tabletRunning, "desktopRunning", desktopRunning);
                location.reload(true);
            }
        });
    }
    initMobile() {
        let swipePanels = gsap.utils.toArray('section');

        swipePanels.forEach((sec) => {
            new animationSetup(sec, true);
        });
    }
}