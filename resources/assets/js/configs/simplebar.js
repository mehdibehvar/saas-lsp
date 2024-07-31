import SimpleBar from 'simplebar';
import 'simplebar/dist/simplebar.css';

$(document).ready(function () {
    // پیدا کردن تمام عناصر با ویژگی data-simplebar
    const simplebarElements = document.querySelectorAll('[data-simplebar]');

    // اعمال SimpleBar به تمام عناصر پیدا شده
    simplebarElements.forEach(element => {
        new SimpleBar(element);
    });
});
