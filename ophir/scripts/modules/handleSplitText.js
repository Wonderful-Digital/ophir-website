import {gsap} from 'gsap';
import {ScrollTrigger} from 'gsap/ScrollTrigger';
import {SplitText} from "gsap/SplitText";
import {initWindowInnerheight, qs, qsAll} from '../utils/helper';

const handleSplitText = () => {
    gsap.registerPlugin(ScrollTrigger, SplitText);

    const quotes = qsAll(".js-splitText");

    function setupSplits() {
        quotes.forEach(quote => {
            let childs = quote.querySelectorAll('p');
            if (childs.length > 0) {
                childs.forEach(child => {
                    child.split = new SplitText(child, {
                        type: "lines",
                        wordsClass: "js-word",
                        linesClass: "js-line"
                    });
                });
            } else {
                quote.split = new SplitText(quote, {
                    type: "lines",
                    wordsClass: "js-word",
                    linesClass: "js-line"
                });
            }
        });
    }

    // ScrollTrigger.addEventListener("refresh", setupSplits);
    // setupSplits();
    // window.addEventListener('resize', () => {
    //     setupSplits();
    // });
};
export default handleSplitText;
