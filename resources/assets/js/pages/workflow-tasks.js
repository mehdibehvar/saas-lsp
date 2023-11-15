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

function taskAfterFailedAction(data) {
    let _this = data.tag,
        response = data.response;

    _this.find('#response-message')
        .html('<div class="alert bg-danger" style="line-height:34px">' + response.message + '</div>')
}

function updateRelatedTo(_this) {
    let value = _this.val(),
        values = value.split('-');
    _this.parent().find('input[name=entity_type]').val(values[0]);
    _this.parent().find('input[name=entity_id]').val(values[1]);
}

function initializeSelect2() {
    $('.applicable-products').select2({
        ajax: {
            url: function () {
                return $(this).data('url');
            },
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.table + ',' + item.id,
                        text: item.table_fa + ' > ' + item.title,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });

    $('select.user').select2({
        ajax: {
            url: '/api/v1/users',
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.id,
                        text: item.display_name,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });

    $('select.owner').select2({
        selectionCssClass: "sm b-0",
        ajax: {
            url: function () {
                return $(this).data('url');
            },
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.id,
                        text: item.display_name,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });

    $('select.related_to').select2({
        ajax: {
            url: function () {
                return $(this).data('url');
            },
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.table + '-' + item.id,
                        text: item.table_fa + ' > ' + item.title,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });

    $('.users-refer').select2({
        ajax: {
            url: function () {
                return $(this).data('url');
            },
            dataType: 'json',
            data: function (params) {
                return {
                    s: params.term,
                };
            },
            processResults: function (data) {
                let results = data.data.data.map(item => {
                    return {
                        id: item.id,
                        text: item.display_name,
                    };
                });
                return {
                    results: results,
                };
            }
        }
    });

    $(document).on('change', '.related_to', function () {
        let _this = $(this);

        updateRelatedTo(_this)
    });
}

function initializeDatepicker() {
    $(".datepicker").persianDatepicker({
        formatDate: "<?=$date_format?>",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    $(".datepicker-start").persianDatepicker({
        formatDate: "YYYY-0M-0D 00:00:00",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    $(".datepicker-end").persianDatepicker({
        formatDate: "YYYY-0M-0D 23:59:59",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    $(".datepicker-middle").persianDatepicker({
        formatDate: "YYYY-0M-0D 12:00:00",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    $(".datepicker-fa").persianDatepicker({
        formatDate: "<?=$date_format?>",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 0
    });
    $(".edit-task form .datepicker-middle").persianDatepicker({
        formatDate: "YYYY-0M-0D 12:00:00",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    $('.datepicker, .datepicker-start, .datepicker-end, .datepicker-middle, .datepicker-fa')
        .each(function () {
            $(this).attr('autocomplete', 'off')
        });
}

$(document).ready(function () {
    let collapseAllTasksState = 'add-class';
    $('.collapse-all-tasks').click(function () {
        $(this).children().toggleClass('d-none')
        if (collapseAllTasksState === 'add-class') {
            $('.board-list-card').addClass('collapsed')
            collapseAllTasksState = 'remove-class'
            $(this).attr('data-tooltip', 'نمایش همه تسک‌ها')
        } else {
            $('.board-list-card').removeClass('collapsed')
            collapseAllTasksState = 'add-class'
            $(this).attr('data-tooltip', 'بستن همه تسک‌ها')
        }
    });

    $(document).on('click', '.task-item', function () {
        let target = $(this).data('target');

        $(target).addClass('show').show();
    });

    const generateCouponCode = (name) => {
        let map = {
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
                if (map[name[i]] == undefined) {
                    fName += name[i];
                    continue;
                }
                fName += map[name[i]];
            }
        }

        return fName + generateRandomNumber(10, 99) + generateRandomString(4, true);
    };

    $('form.coupon-form.new input[name=label]').each(function (index, elm) {
        $(elm).val(generateCouponCode($(elm).data('name')));
    });

    $(document).on('click', '.coupon-form .reload-coupon-code', function (e) {
        e.preventDefault();
        e.stopPropagation();

        $(this).parent().parent().find('input[name=label]').val(generateCouponCode())
    });

    $('.fa-number').each(function (index, elm) {
        $(elm).text(toFaNumber($(elm).text()))
    });

    $(document).on('change', 'select[name=state], input[name=state]', function () {
        let _this = $(this),
            value = _this.val(),
            isNeedToHiddenFollowupDate = _this.find('option[value=' + value + ']').hasClass('hidden-followup-date') ||
                _this.hasClass('hidden-followup-date'),
            isNeedToReplaceFollowupDate = _this.find('option[value=' + value + ']').hasClass('replace-followup-date') ||
                _this.hasClass('replace-followup-date');
        form = _this.closest('form');

        if (isNeedToHiddenFollowupDate) {
            form.find('input[name=next_followup_date]').addClass('d-none');
            form.find('select[name=failureReason]').addClass('d-none');
        } else {
            form.find('input[name=next_followup_date]').removeClass('d-none');
        }

        if (isNeedToReplaceFollowupDate) {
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

    $(document).on('change', '.show-all-task', function () {
        if (this.checked == true) {
            $('.tasks > div:not(:first-child)').addClass('d-none');
            $('.tasks > div.other-task').removeClass('d-none');
        } else {
            $('.tasks > div.other-task').addClass('d-none');
            $('.tasks > div:not(:first-child):not(.other-task)').removeClass('d-none');
        }
    });

    $(document).on('click', '.levels .menu .level, .levels .item', function () {
        let _this = $(this),
            target = _this.data('target')

        $('.all-progress .progress-level').addClass('d-none');
        $('.all-progress .' + target).removeClass('d-none')
    });

    initializeSelect2();
    updateRelatedTo($('.related_to'))
});

// Rerun scripts after ajax response.
$(document).ajaxComplete(function (event, xhr, settings) {
    if (xhr.responseJSON.data.html == undefined) {
        return;
    }
    initializeDatepicker();
    initializeSelect2();
});
