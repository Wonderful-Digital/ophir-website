
import {qsAll} from '../utils/helper';

const handleYourIR = () => {
    let prices = qsAll('.fund-stats_unit_price');

    if (typeof yourir != "undefined") {
        yourir.ready(function() {
            // YourIR elements have been initialized
            setTimeout(function () {
                prices.forEach(function (price) {
                    let positive = price.querySelectorAll('.yourir-number');
                    let last = positive[positive.length - 1];

                    if (last && last.querySelector('.yourir-positive')) {
                        price.classList.add('price-positive');
                    }

                    if (last && last.querySelector('.yourir-negative')) {
                        price.classList.add('price-negative');
                    }
                })
            }, 300);
        })
    }
};
export default handleYourIR;