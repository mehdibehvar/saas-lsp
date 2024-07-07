import { removeClass } from "../class-helpers";

document.addEventListener('DOMContentLoaded', function() {
    var drawerSection = document.querySelector('.drawer-section');
    var drawerSectionBtn = document.querySelector('.drawer-section-btn');

    if (drawerSectionBtn && drawerSection) {
        addClickEvent(drawerSectionBtn, function(event) {
            event.stopPropagation(); // جلوگیری از بسته شدن فوری دراور
            toggleDrawerSection('.drawer-section');
        });

        addClickEvent(document, function(event) {
            if (!isClickInsideElement(event, drawerSection) && !isClickInsideElement(event, drawerSectionBtn)) {
                closeDrawerSection('.drawer-section');
            }
        });
    }

    function toggleDrawerSection(target) {
        toggleClass(drawerSectionBtn,target,'active');
    }

    function closeDrawerSection(target) {
        removeClass(drawerSectionBtn,target,'active');
    }

    function addClickEvent(element, handler) {
        if (element.addEventListener) {
            element.addEventListener('click', handler);
        } else if (element.attachEvent) {
            element.attachEvent('onclick', handler);
        }
    }

    function isClickInsideElement(event, element) {
        return element.contains(event.target);
    }
});
