import './core-datepicker';

export function initDatepicker() {
    
    jQuery(".datepicker").persianDatepicker({
        formatDate: "YYYY-0M-0D",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    jQuery(".datepicker-start").persianDatepicker({
        formatDate: "YYYY-0M-0D 00:00:00",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    jQuery(".datepicker-end").persianDatepicker({
        formatDate: "YYYY-0M-0D 23:59:59",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    jQuery(".datepicker-middle").persianDatepicker({
        formatDate: "YYYY-0M-0D 12:00:00",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
    jQuery(".datepicker-fa").persianDatepicker({
        formatDate: "YYYY-0M-0D",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 0
    });
    jQuery(".datepicker-vue").persianDatepicker({
        formatDate: "YYYY-0M-0D",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 0
    });
    jQuery('.datepicker, .datepicker-start, .datepicker-end, .datepicker-middle, .datepicker-fa, .datepicker-vue')
        .each(function () {
            jQuery(this).attr('autocomplete', 'off')
        });
}

initDatepicker();
