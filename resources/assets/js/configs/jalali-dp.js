
import '../plugins/datepicker/datepicker.js';
import '../plugins/datepicker/datepicker.css';




    function initDatepicker()
    {
        $(".datepicker-middle-vue").persianDatepicker({
            formatDate: "YYYY-0M-0D",
            cellWidth: 40,
            cellHeight: 40,
            fontSize: 16,
            showGregorianDate: 1
        });
        $(".datepicker-middle-modal").persianDatepicker({
            formatDate: "YYYY-0M-0D",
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

 export  const initPd=initDatepicker;

