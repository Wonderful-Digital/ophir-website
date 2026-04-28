import {gsap} from "gsap";

const handleTab = () => {
    const tabs = document.querySelectorAll(".tab-container");

    tabs.forEach(function (tab, i) {
        let menus = tab.querySelectorAll(".tab-menu");
        let contents = tab.querySelectorAll(".tab-pane");
        let activeTab = 0;
        let old = 0;
        let heights = [];
        let dur = 0.4;
        let animation;

        menus.forEach((menu, i) => {
            menus[i].index = i;
            if (contents.length > 0) {
                heights.push(contents[i].firstElementChild.offsetHeight);
                gsap.set(contents[i], {height: 0, opacity: 0});
                menu.addEventListener("click", setActive);
            }
        });

        // set first tab
        if (contents.length > 0) {
            menus[0].classList.add('active');
            gsap.set(contents[0], {height: heights[0], opacity: 1});
        }

        function setActive() {
            if(this.index !== activeTab && animation) {
                animation.progress(1);
            }

            animation = gsap.timeline({defaults:{duration:0.4}});
            old = activeTab;
            activeTab = this.index;
            menus[old].classList.remove('active');
            menus[activeTab].classList.add('active');

            animation.to(tab, {duration: 0, height: heights[activeTab]});
            animation.to(contents[old], {duration: 0, height: 0, opacity: 0, ease:"power1.outIn"});
            animation.to(contents[activeTab], {duration: 1, height: heights[activeTab], opacity: 1, ease: "power1.inOut"}, '-=0.25');
        }
    });
};
export default handleTab;
