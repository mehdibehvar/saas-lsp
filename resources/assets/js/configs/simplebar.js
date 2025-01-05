import SimpleBar from 'simplebar';
import 'simplebar/dist/simplebar.css';

export const initSimpleBar = () => {
  const simplebarElements = document.querySelectorAll('[data-simplebar]');
  if (simplebarElements.length === 0) {
    return;
  }
  // اعمال SimpleBar به تمام عناصر پیدا شده
  simplebarElements.forEach((element) => {
    new SimpleBar(element);
  });
};
