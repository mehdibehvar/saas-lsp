<script src="/datepicker/jquery-1.10.1-min.js"></script>
<script src="/datepicker/datepicker.js"></script>
{{-- <script src="{{ Vite::asset('resources/assets/js/plugins/datepicker/jquery-1.10.1-min.js')}}"></script>
<script src="{{ Vite::asset('resources/assets/js/plugins/datepicker/datepicker.js')}}"></script> --}}
<link rel="stylesheet" href="{{ Vite::asset('resources/assets/js/plugins/datepicker/datepicker.css') }}">

<?php $date_format = $date_format ?? 'YYYY-0M-0D'; ?>

<script>
    function initDatepicker()
    {
        $(".datepicker").persianDatepicker({
            formatDate: "<?= $date_format ?>",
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
            formatDate: "<?= $date_format ?>",
            cellWidth: 40,
            cellHeight: 40,
            fontSize: 16,
            showGregorianDate: 0
        });

        $('.datepicker, .datepicker-start, .datepicker-end, .datepicker-middle, .datepicker-fa')
            .each(function () {
                $(this).attr('autocomplete', 'off')
            });
    }

    initDatepicker();
</script>
