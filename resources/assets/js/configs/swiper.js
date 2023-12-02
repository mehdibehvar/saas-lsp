import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';
// import '../../../../node_modules/swiper/swiper.min.css';
// import '../../../../node_modules/swiper/modules/navigation.css';
// import '../../../../node_modules/swiper/modules/pagination.css';

var swiper = new Swiper(".mySwiper", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
        delay: 2500,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});
