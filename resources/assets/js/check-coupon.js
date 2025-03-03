document.addEventListener('DOMContentLoaded', function () {
    const SELECTORS = {
        FORM: '#qpay-form',
        COUPON_INPUT: 'input[name="coupon"]',
        COUPON_ERROR: 'coupon-error'
    };

    const DEBOUNCE_DELAY = 1000;

    const form = document.querySelector(SELECTORS.FORM);
    if (!form) {
        console.warn('فرم پرداخت سریع یافت نشد.');
        return;
    }

    const couponInput = form.querySelector(SELECTORS.COUPON_INPUT);
    if (!couponInput) {
        console.warn('فیلد کوپن در فرم پرداخت سریع یافت نشد.');
        return;
    }

    let couponErrorTag = null;
    let timeout = null;

    function createCouponErrorElement() {
        const errorDiv = document.createElement('div');
        errorDiv.id = SELECTORS.COUPON_ERROR;
        errorDiv.style.fontSize = '12px';
        errorDiv.style.display = 'inline-block';
        return errorDiv;
    }

    function showCouponError(message, color) {
        if (!couponErrorTag) {
            couponErrorTag = createCouponErrorElement();
            couponInput.parentNode.insertBefore(couponErrorTag, couponInput.nextSibling);
        }
        couponErrorTag.textContent = message;
        couponErrorTag.style.color = color;
    }

    function removeCouponError() {
        if (couponErrorTag) {
            couponErrorTag.remove();
            couponErrorTag = null;
        }
    }

    function checkCoupon() {
        const form = couponInput.closest('form');
        if (!form) {
            console.warn('فرم والد یافت نشد.');
            return;
        }

        const formData = new FormData(form);
        const jsonData = {};
        formData.forEach((value, key) => {
            jsonData[key] = value;
        });

        const url = form.action + '/coupon';

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            body: JSON.stringify(jsonData),
        })
            .then(response => response.json())
            .then(json => {
                if (json?.data?.valid) {
                    showCouponError(json.message || 'کوپن معتبر است.', 'green');
                } else {
                    showCouponError(json.message || 'کوپن نامعتبر است.', 'red');
                }
            })
            .catch(error => {
                console.error('خطا در بررسی کوپن:', error);
                showCouponError('خطا در بررسی کوپن. لطفاً دوباره تلاش کنید.', 'red');
            });
    }

    couponInput.addEventListener('input', function () {
        clearTimeout(timeout);

        const couponValue = couponInput.value.trim();

        if (couponValue) {
            timeout = setTimeout(() => checkCoupon(), DEBOUNCE_DELAY);
        } else {
            removeCouponError();
        }
    });
});
