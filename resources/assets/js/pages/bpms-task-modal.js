function reloadCurrentTask(data) {
    let tab = $(data.tag).data('tab'),
        reloadBtn = $('.reload-current-task'),
        ajaxData = reloadBtn.data('ajax'),
        route = ajaxData.route

    if (tab) {
        route = route + '?tab=' + tab;
        ajaxData.route = route;
        reloadBtn.attr('data-ajax', JSON.stringify(ajaxData));
    }
    reloadBtn.trigger("click");
}

$(document).ready(function () {
    const generateCouponCode = () => {
        let name = '{{ $task->username }}',
            map = {
                'ا': 'a',
                'آ': 'a',
                'ب': 'b',
                'پ': 'p',
                'ت': 't',
                'ث': 's',
                'ج': 'j',
                'چ': 'ch',
                'ح': 'h',
                'خ': 'kh',
                'د': 'd',
                'ذ': 'z',
                'ر': 'r',
                'ز': 'z',
                'ژ': 'zh',
                'س': 's',
                'ش': 'sh',
                'ص': 's',
                'ض': 'z',
                'ض': 'z',
                'ط': 't',
                'ظ': 'z',
                'ع': 'a',
                'غ': 'gh',
                'ف': 'f',
                'ق': 'gh',
                'ک': 'k',
                'گ': 'g',
                'ل': 'l',
                'م': 'm',
                'ن': 'n',
                'و': 'v',
                'ه': 'h',
                'ی': 'i',
                'ي': 'i',
            },
            i = 0,
            fName = '';

        // dash, underline, space, half space, ـ
        name = name.split(/[-,_, ,‌,ـ]/)[0]
        // name = name.replace(' ', '')
        for (i; i < name.length; i++) {
            if (i != 0 && name[i] == 'و') {
                fName += 'o';
                continue;
            }

            if (name[i] != undefined) {
                if(map[name[i]] == undefined) {
                    fName += name[i];
                    continue;
                }
                fName += map[name[i]];
            }
        }

        return fName + generateRandomNumber(10, 99) + generateRandomString(4, true);
    };

    $('form.coupon-form.new input[name=label]').each(function (index, elm) {
        $(elm).val(generateCouponCode());
    });

    $(document).on('click', '.coupon-form .reload-coupon-code', function (e) {
        e.preventDefault();
        e.stopPropagation();

        $(this).parent().parent().find('input[name=label]').val(generateCouponCode())
    });

    $('.fa-number').each(function (index, elm) {
        $(elm).text(toFaNumber($(elm).text()))
    });

    $('.datepicker, .datepicker-start, .datepicker-end, .datepicker-middle, .datepicker-fa')
        .each(function () {
            $(this).attr('autocomplete', 'off')
        });

    $(document).on('change', 'select[name=state], input[name=state]', function () {
        let form;
        let _this = $(this),
            value = _this.val(),
            isNeedToHiddenFollowupDate = _this.find('option[value='+value+']').hasClass('hidden-followup-date') ||
                _this.hasClass('hidden-followup-date'),
            isNeedToReplaceFollowupDate = _this.find('option[value='+value+']').hasClass('replace-followup-date') ||
                _this.hasClass('replace-followup-date');
        form = _this.closest('form');

        if (isNeedToHiddenFollowupDate) {
            form.find('input[name=next_followup_date]').addClass('d-none');
            form.find('select[name=failureReason]').addClass('d-none');
        }else {
            form.find('input[name=next_followup_date]').removeClass('d-none');
        }

        if(isNeedToReplaceFollowupDate) {
            form.find('input[name=next_followup_date]').addClass('d-none');
            form.find('select[name=failureReason]').removeClass('d-none');
        } else if (!isNeedToHiddenFollowupDate) {
            form.find('input[name=next_followup_date]').removeClass('d-none');
            form.find('select[name=failureReason]').addClass('d-none');
        }
    });

    $(document).on('click', '[data-jsc=tabs-modal] .board-tabs-vertical .item', function (e) {
        e.preventDefault();
        let parent = $(this).closest("[data-jsc=tabs-modal]");
        parent.find('.board-tabs-vertical .item').removeClass('active');
        $(this).addClass('active');
        parent.find(".tab-contents > .tab-content").removeClass('active');
        parent.find(".tab-contents > .tab-content:eq(" + (($(this).index()) - 1) + ")").addClass('active');
    });
});
