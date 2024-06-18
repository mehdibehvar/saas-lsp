
export const toggleClass = function (element, target, className) {
    const toggleClass = (elem, className) => {
        if (elem.classList.contains(className)) {
            elem.classList.remove(className);
        } else {
            elem.classList.add(className);
        }
    };

    if (typeof element === 'string') {
        element = document.querySelector(element);
    }

    if (!element) {
        console.error('Element not found.');
        return;
    }

    if (target === 'self') {
        toggleClass(element, className);
    } else if (target.includes('closest')) {
        const closestTarget = target.replace('closest', '').trim();
        const closestElement = element.closest(closestTarget);
        if (closestElement) {
            toggleClass(closestElement, className);
        } else {
            console.error('Closest element not found.');
        }
    } else {
        const targetElements = document.querySelectorAll(target);
        if (targetElements.length === 0) {
            console.error('Target elements not found.');
            return;
        }
        targetElements.forEach(elem => toggleClass(elem, className));
    }
};

export const addClass = function (_this, target, className) {
    _this = $(_this);

    if (target === 'self') {
        _this.addClass(className);
    } else if (target.includes('closest')) {
        target = target.replace('closest', '');
        _this.closest(target).addClass(className)
    } else {
        $(target).addClass(className);
    }
};

export const removeClass = function (_this, target, className) {
    _this = $(_this);

    if (target === 'self') {
        _this.removeClass(className);
    } else if (target.includes('closest')) {
        target = target.replace('closest', '');
        _this.closest(target).removeClass(className)
    } else {
        $(target).removeClass(className);
    }
};