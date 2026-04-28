import { gsap } from "gsap";
import Player from '@vimeo/player';
// import contants from "../utils/contants";
import {qs, qsAll} from '../utils/helper';
// import modal from "bootstrap/js/src/modal";


const videoControl = function (selector, control) {
    let element = selector.querySelector('video'),
        iframe = selector.querySelector('iframe'),
        tagName = selector.getAttribute('data-tag-name'),
        modalBody = selector.querySelector(".modal-body"),
        player = null;

    if (tagName === 'video' && element) {
        player = element;
        player.muted = true;
    } else {
        player = new Player(iframe);
    }

    if ('play' === control && player) {
        player.play();
        // gsap.set(modalBody, { opacity: 1 });
    } else {
        player.pause();
        // gsap.set(modalBody, { opacity: 0 });
    }
}

const changeSrc = function (selector, control) {
    let element = selector.querySelector('video'),
        iframe = selector.querySelector('iframe'),
        tagName = selector.getAttribute('data-tag-name');

    if (tagName === 'video' && element && element.getAttribute('data-src') && element.getAttribute('data-replace') === 'true') {
        element.querySelector('source').src = element.getAttribute('data-src');
        element.setAttribute('data-replace', 'false');
        element.load();
        // Add an event listener for when the new video is ready to play
        element.addEventListener('loadeddata', function() {
            videoControl(selector, control);
        }, { once: true }); // Use the `{ once: true }` option to ensure the listener is removed after execution
    } else if(tagName === 'iframe' && iframe.getAttribute('data-src') && iframe.getAttribute('data-replace') === 'true') {
        iframe.src = iframe.getAttribute('data-src');
        iframe.setAttribute('data-replace', 'false');

        // Add an event listener for when the new video is ready to play
        iframe.addEventListener("load", function() {
            videoControl(selector, control);
        }, { once: true });
    } else {
        videoControl(selector, control);
    }
}

const handleModal = () => {
    const body = qs('body');
    const modals = gsap.utils.toArray('.modal');

    modals.forEach(function (modal, i) {
        var name = modal.getAttribute('data-modal-name'),
            buttons = qsAll("[data-modal-toggle="+ name+"]"),
            dimmer = modal.querySelector(".modal-dialog"),
            modalWindow = modal.querySelector(".modal-content"),
            modalBody = modal.querySelector(".modal-body");

        gsap.set(dimmer, { opacity: 0 });
        // gsap.set(modalBody, { opacity: 0 });

        const checkVideo = (_target, _modal, _tagName, _url) => {
            var dataUrl = _modal.querySelector(_tagName).src,
                videoTagName = _modal.querySelector(_tagName),
                iframe = _modal.querySelector('iframe'),
                video = _modal.querySelector('video');

            _modal.setAttribute('data-tag-name', _tagName);

            if(_tagName === 'video') {
                dataUrl = video.querySelector('source').src;
                let bg = _target.getAttribute('data-background-url');
                if(bg) {
                    video.getAttribute('poster', bg);
                }
                videoTagName.setAttribute('data-src', _url);
                iframe.style.display = 'none';
                video.style.display = 'block';
            } else {
                iframe.style.display = 'block';
                video.style.display = 'none';
            }

            if (!_target.closest('.modal')) {
                if (_url === dataUrl) {
                    videoTagName.setAttribute('data-replace', 'false');
                } else {
                    videoTagName.setAttribute('data-src', _url);
                    videoTagName.setAttribute('data-replace', 'true');
                }
            }
        };

        const openModal = (e) => {
            gsap.to(modal, {
                autoAlpha: 1,
                duration: 0.05,
                onStart: function (e) {
                    body.classList.add("modal-open");
                    modal.classList.add("show");
                    changeSrc(modal, 'play');
                }
            })
            gsap.to(dimmer, { opacity: 1, duration: 0.15 })
        };

        const closeModal = (e) => {
            gsap.to(modal, {
                autoAlpha: 0,
                duration: 0.05,
                onStart: function (e) {
                    body.classList.remove("modal-open");
                    modal.classList.remove("show");
                    changeSrc(modal, 'pause');

                    buttons.forEach(function (button) {
                        if (button.closest('.video')) {
                            button.style.display = 'block';
                        }
                    })
                }
            })
            gsap.to(dimmer, { opacity: 0, duration: 0.15 });
        };

        buttons.forEach(function (button, i) {
            button.addEventListener('click', function(e){
                if (button.classList.contains('btn-close')) { console.log('clsoe')
                    closeModal();
                    // button.style.display = 'none';
                } else {
                    let url = button.href;
                    if (url && url.indexOf("vimeo") > -1) {
                        // if (!(url.indexOf("autoplay=1") > -1)) {
                        //     url += '&autoplay=1'
                        // }
                        checkVideo(button, modal, 'iframe', url);
                    } else {
                        checkVideo(button, modal, 'video', url);
                    }

                    openModal();
                }

                e.stopPropagation();
                e.preventDefault();
            });
        });

        qs('body').addEventListener('click', function(e){
            let md = e.target.closest('.modal.show');

            if (md && e.target.classList.contains("modal")) {
                closeModal();
            }
        });
    });
};

export default handleModal;
