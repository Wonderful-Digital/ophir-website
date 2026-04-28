import {gsap} from 'gsap';

export default class animationSetup {
    constructor(section = false, trigger = false) {
        if (section !== false) {
            this.DOM = section;
            this.replay = section.classList.contains('text-image-50-50');
            this.imgScale = this.DOM.querySelector('.am-img-scale');
            this.headingWords = this.DOM.querySelectorAll('.am-heading .js-line');
            this.subheadingWords = this.DOM.querySelectorAll('.am-subheading .js-line');
            this.summarys = this.DOM.querySelectorAll('.am-summary');
            this.summaryWords = this.DOM.querySelectorAll('.am-summary .js-line');
            // this.jsLines = this.DOM.querySelectorAll('.js-splitText:not(.card_title):not(.card_summary) .js-line');
            this.jsLines = [];
            this.jsTexts = this.DOM.querySelectorAll('.js-splitText:not(.card_title):not(.card_summary)');

            this.amUps = this.DOM.querySelectorAll('.am-up');
            this.amUp2s = this.DOM.querySelectorAll('.am-up2');

            this.amUpAll = [...(this.DOM.querySelectorAll('.am-up')),...(this.DOM.querySelectorAll('.am-up2'))];

            this.cards = this.DOM.querySelectorAll('.card');
            this.cardBgs = this.DOM.querySelectorAll('.card-bg');
            this.cardHeadingWords = this.DOM.querySelectorAll('.card-heading .js-line');
            this.cardSubheadingWords = this.DOM.querySelectorAll('.card-subheading .js-line');
            this.cardSummaryWords = this.DOM.querySelectorAll('.card-summary .js-line');
            this.jsLinesCard = this.DOM.querySelectorAll('.card .js-line');
            this.cardUps = this.DOM.querySelectorAll('.card_up');
            // this.cardAll = [...(this.DOM.querySelectorAll('.card_top')),...(this.DOM.querySelectorAll('.card .js-line')),...(this.DOM.querySelectorAll('.card_up'))];
            this.cardAll = [...(this.DOM.querySelectorAll('.card_top')),...(this.DOM.querySelectorAll('.card .js-splitText')),...(this.DOM.querySelectorAll('.card_up'))];

            // if (trigger) {
                this.sectionTL = gsap.timeline({
                    defaults: {
                        ease: 'Power2.easInOut',
                        duration: 0.6,
                    },
                    scrollTrigger: {
                        trigger: this.DOM,
                        start: 'top center',
                    },
                });

                this.initMobile();
            // } else {
            //     this.sectionTL = gsap.timeline({
            //         defaults: {
            //             ease: 'Power2.easInOut',
            //             duration: 0.6,
            //             // delay: 0.5,
            //         },
            //         scrollTrigger: {
            //             trigger: this.DOM,
            //             start: 'center center',
            //             markers: true,
            //         },
            //     });
            //
            //     this.init();
            // }
        } else {
            this.setup();
        }
    }

    setup() {
        gsap.set(
            [
                '.js-line',
                '.js-splitText',
                '.table_item .heading-l span',
                '.table_item .heading-xl span',
                '.progress_heading span',
                '.inside-page-header_heading span',
                '.inside-page-header_nav a',
                '.faq_heading',
                '.article-header_date span',
                '.article-header_author span',
                '.article-header_time span',
                '.subscribe-cta_summary span',
            ],
            {
                y: '6.5rem',
                alpha: 0,
            },
        );
        gsap.set(
            [
                '.am-up',
                '.am-up2',
                '.card_up'
            ],
            {
                y: '2.5rem',
                alpha: 0,
            },
        );
        gsap.set('.am-img-scale', {
            scale: 1.5,
        });
        gsap.set(['.fund-stats_summary', '.fund-stats_heading'], {
            y: '2.5rem',
            alpha: 0,
        });

        gsap.set('.card', {
            opacity: 0
        });
        gsap.set(['.card-bg'], {
            scaleY: 1,
            transformOrigin: 'top center',
        });
        gsap.set(['.card_top'], {
            alpha: 0,
            y: '6.5rem',
        });
    }

    init() {
        if (this.replay) {
            var tl = this.sectionTL;
            gsap.set(this.jsLines, {
                y: '6.5rem',
                alpha: 0})
            gsap.set(this.jsTexts, {
                y: '6.5rem',
                alpha: 0})
            gsap.set(this.amUpAll, {
                y: '2.5rem',
                alpha: 0})
            gsap.set(this.imgScale, {
                scale: 1.5})
            tl.reverse();
            tl.restart();
            this.jsLines.length && this.sectionTL.to(this.jsLines, {
                alpha: 1,
                y: 0,
                duration: .6,
                stagger: .1,
                ease: "power3"
            }, 0);
            this.jsTexts.length && this.sectionTL.to(this.jsTexts, {
                alpha: 1,
                y: 0,
                duration: .6,
                stagger: .1,
                ease: "power3"
            }, 0);

            this.amUpAll.length && this.sectionTL.to(this.amUpAll,{
                alpha: 1,
                y: 0,
                duration: .35,
                //stagger: .1,
                ease: "power3"
            }, "-=1");

            this.imgScale && this.sectionTL.to(this.imgScale, {
                scale: 1,
                duration: .75,
                ease: "power3"
            }, 0);
        } else {
            this.jsLines.length && this.sectionTL.to(this.jsLines, {
                alpha: 1,
                y: 0,
                duration: .75,
                stagger: .1,
                ease: "power3"
            }, 0);
            this.jsTexts.length && this.sectionTL.to(this.jsTexts, {
                alpha: 1,
                y: 0,
                duration: .75,
                stagger: .1,
                ease: "power3"
            }, 0);

            this.amUpAll.length && this.sectionTL.to(this.amUpAll,{
                alpha: 1,
                y: 0,
                duration: .5,
                //stagger: .1,
                ease: "power3"
            }, "-=1");

            this.imgScale && this.sectionTL.to(this.imgScale, {
                scale: 1,
                duration: .75,
                ease: "power3"
            }, 0);
        }

        this.cards.length && this.sectionTL.to(this.cards,{
            alpha: 1,
            stagger: 0.01,
        }, 0);

        this.cardBgs.length && this.sectionTL.to(this.cardBgs,{
            scaleY: 0,
            duration: .75,
            stagger: 0.2,
            transformOrigin: 'top center',
        }, 0);

        this.cardAll.length && this.sectionTL.to(this.cardAll,{
            alpha: 1,
            y: 0,
            force3D: true,
            stagger: 0.1,
        }, 0)
    }

    initMobile() {
        this.imgScale && this.sectionTL.to(this.imgScale, {
            scale: 1,
            duration: 1.25,
        }, 0);

        this.jsLines.length && this.sectionTL.to(this.jsLines, {
            alpha: 1,
            y: 0,
            force3D: true,
            stagger: 0.1,
        }, '<=20%');

        this.jsTexts.length && this.sectionTL.to(this.jsTexts, {
            alpha: 1,
            y: 0,
            force3D: true,
            stagger: 0.1,
        }, '<=20%');

        this.amUpAll.length && this.sectionTL.to(this.amUpAll,{
            alpha: 1,
            y: 0,
            duration: 1.1,
            stagger: .1,
            ease: "power3"
        }, "<=40%");

        if (this.cards.length) {
            this.sectionTL
                .to(
                    this.cardBgs,
                    {
                        scaleY: 0,
                        duration: 0.8,
                        stagger: 0.1,
                        transformOrigin: 'top center',
                    },
                    '<=20%',
                )
                .to(
                    this.cards,
                    {
                        alpha: 1,
                    },
                    '<',
                )
                .to(
                    this.cardAll,
                    {
                        alpha: 1,
                        y: 0,
                        force3D: true,
                        stagger: 0.1,
                    },
                    '<=10%',
                );
        }
    }
}
