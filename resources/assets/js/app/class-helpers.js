export const toggleClass = function (_this, target, className) {
    _this = $(_this);

    if (target === 'self') {
        _this.toggleClass(className);
    } else if (target.includes('closest')) {
        target = target.replace('closest', '');
        _this.closest(target).toggleClass(className)
    } else {
        $(target).toggleClass(className);
    }
};

const addClass = function (_this, target, className) {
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

const removeClass = function (_this, target, className) {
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