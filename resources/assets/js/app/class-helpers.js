const ELEMENT_NOT_FOUND = 'Element not found.';
const CLOSEST_ELEMENT_NOT_FOUND = 'Closest element not found.';
const TARGET_ELEMENTS_NOT_FOUND = 'Target elements not found.';

export const toggleClass = function (element, target, className) {
    element = getElement(element);
    if (!element) return logError(ELEMENT_NOT_FOUND);

    const targetElements = getTargetElements(element, target);
    if (targetElements === null) return;

    targetElements.forEach(elem => _toggleClass(elem, className));
};

export const addClass = function (element, target, className) {
    element = getElement(element);
    if (!element) return logError(ELEMENT_NOT_FOUND);

    const targetElements = getTargetElements(element, target);
    if (targetElements === null) return;

    targetElements.forEach(elem => _addClass(elem, className));
};

export const removeClass = function (element, target, className) {
    element = getElement(element);
    if (!element) return logError(ELEMENT_NOT_FOUND);

    const targetElements = getTargetElements(element, target);
    if (targetElements === null) return;

    targetElements.forEach(elem => _removeClass(elem, className));
};

// Private functions to handle class manipulations
const _toggleClass = (elem, className) => {
    if (elem.classList) {
        elem.classList.toggle(className);
    } else {
        elem.className.indexOf(className) >= 0 ? _removeClass(elem, className) : _addClass(elem, className);
    }
};

const _addClass = (elem, className) => {
    if (elem.classList) {
        elem.classList.add(className);
    } else if (elem.className.indexOf(className) === -1) {
        elem.className += ' ' + className;
    }
};

const _removeClass = (elem, className) => {
    if (elem.classList) {
        elem.classList.remove(className);
    } else {
        elem.className = elem.className.replace(new RegExp('(^|\\b)' + className.split(' ').join('|') + '(\\b|$)', 'gi'), ' ');
    }
};

// Utility functions
const getElement = (element) => typeof element === 'string' ? document.querySelector(element) : element;

const getTargetElements = (element, target) => {
    if (target === 'self') {
        return [element];
    } else if (target.includes('closest')) {
        const closestElement = element.closest(target.replace('closest', '').trim());
        if (!closestElement) {
            logError(CLOSEST_ELEMENT_NOT_FOUND);
            return null;
        }
        return [closestElement];
    } else {
        const targetElements = document.querySelectorAll(target);
        if (targetElements.length === 0) {
            logError(TARGET_ELEMENTS_NOT_FOUND);
            return null;
        }
        return Array.from(targetElements);
    }
};

const logError = (message) => {
    console.error(message);
};

// Polyfill for Element.matches and Element.closest for IE9+
if (!Element.prototype.matches) {
    Element.prototype.matches = Element.prototype.msMatchesSelector || Element.prototype.webkitMatchesSelector;
}

if (!Element.prototype.closest) {
    Element.prototype.closest = function (s) {
        let el = this;
        do {
            if (el.matches(s)) return el;
            el = el.parentElement || el.parentNode;
        } while (el !== null && el.nodeType === 1);
        return null;
    };
}
