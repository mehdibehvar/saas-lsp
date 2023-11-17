import "../../../../public/jquery-1.10.1-min.js"
import "../../../../public/datepicker/datepicker.js"
import '../plugins/datepicker/datepicker.css'

$(function (){
    $(".datepicker").persianDatepicker({
        formatDate: "YYYY-0M-0D",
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
        formatDate: "YYYY-0M-0D",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 0
    });
    console.log("jjjjjjjjjjj")
    $(".datepicker-middle-crm").persianDatepicker({
        formatDate: "YYYY-0M-0D 12:00:00",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
})

