
const handleSlider = () => {
    const sliders = document.querySelectorAll('.splide');
    const sliderParent = document.querySelector('#sliderRoot');
    let sliderParentData = null;
    for (let i = 0; i < sliders.length; i++) {
        let slider = sliders[i];
        let sliderList = slider.querySelector('.splide__list');
        const splide = new Splide(slider, {
            type: 'slide',
            autoWidth: false,
            perPage: 4,
            interval: 0,
            speed: '750',
            easing: "cubic-bezier(0.455, 0.03, 0.515, 0.955)",
            breakpoints: {
                950: {
                    perPage: 3,
                    perMove: 1
                },
                768: {
                    perPage: 2,
                    perMove: 1
                },
                550: {
                    perPage: 1,
                    perMove: 1
                },
            },
            pagination: false
        });

        splide.mount();
    }
}
export default handleSlider;
