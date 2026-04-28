import SplitType from 'split-type';

export class SplitText {
    constructor(element, type = 'line,words') {
        this.textSplit = null;
        this.element = element;
        this.type = type;

        this.setSplitType();
        this.resize = this.resize.bind(this);
        this.bindEvent();
    }

    setSplitType() {
        this.textSplit = new SplitType(this.element, {types: this.type});
    }
    resize() {
        this.textSplit.revert();
        setTimeout(() => {
            // Use an arrow function here to preserve the correct "this" context
            this.textSplit = new SplitType(this.element, {types: this.type});
        }, 200);
    }
    bindEvent() {
        let timeout;
        let cachedWidth = window.innerWidth;
        window.addEventListener('resize', () => {
            let newWidth = window.innerWidth;
            if (newWidth !== cachedWidth) {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    this.resize();
                }, 100);
                cachedWidth = newWidth;
            }
        });
    }
}
