<link  href="<?= app_asset_url('js/dashboard/plugins/datepicker/datepicker.css') ?>"  rel="stylesheet"/>
<script src="<?= app_asset_url('js/dashboard/plugins/datepicker/datepicker.js') ?>"></script>
<?php $date_format = $date_format ?? "YYYY-0M-0D" ?>

<script>
    var pd = new persianDate();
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
    $(".datepicker-fa").persianDatepicker({
        formatDate: "<?=$date_format?>",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 0
    });
</script>
