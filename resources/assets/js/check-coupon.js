$(document).ready(function () {
    const SELECTORS = {
        COUPON_INPUT: '#qpay-form input[name="coupon"]',
        COUPON_ERROR: '#coupon-error'
    };

    const DEBOUNCE_DELAY = 1000;

    const couponTag = $(SELECTORS.COUPON_INPUT);
    if (!couponTag.length) {
        console.warn('فیلد کوپن یافت نشد.');
        return;
    }

    let couponErrorTag = null;
    let timeout = null;

    function showCouponError(message, color) {
        if (!couponErrorTag) {
            couponErrorTag = $('<div id="coupon-error" style="font-size: 12px; display: inline-block;"></div>');
            couponTag.after(couponErrorTag);
        }
        couponErrorTag.text(message).css('color', color);
    }

    function removeCouponError() {
        if (couponErrorTag) {
            couponErrorTag.remove();
            couponErrorTag = null;
        }
    }

    function checkCoupon(couponValue) {
        const form = couponTag.closest('form');
        if (!form.length) {
            console.warn('فرم والد یافت نشد.');
            return;
        }

        const formData = Object.fromEntries(new FormData(form[0]).entries());
        const url = form.attr('action') + '/coupon';

        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            body: JSON.stringify(formData),
        })
            .then(response => response.json())
            .then(json => {
                if (json.data.valid) {
                    showCouponError(json.message, 'green');
                } else {
                    showCouponError(json.message, 'red');
                }
            });
    }

    couponTag.on('input', function () {
        clearTimeout(timeout);

        const couponValue = $(this).val().trim();

        if (couponValue) {
            timeout = setTimeout(() => {
                checkCoupon(couponValue);
            }, DEBOUNCE_DELAY);
        } else {
            removeCouponError();
        }
    });
});