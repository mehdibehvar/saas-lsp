<!-- Docs: http://nicolasbize.com/magicsuggest/doc.html -->
<link href="<?= ASSETS_URL() ?>js/dashboard/plugins/magic-suggest/magicsuggest-min.css" rel="stylesheet">
<script src="<?= ASSETS_URL() ?>js/dashboard/plugins/magic-suggest/magicsuggest-min.js"></script>
<script>
    $('.select-js').magicSuggest({
        placeholder: 'متن خود را وارد کنید'
    });
    $('.select-js-full').magicSuggest({
        placeholder: 'متن خود را وارد کنید',
        cls: 'select-js w-100'
    });
    $('.select-js-sm').magicSuggest({
        placeholder: 'متن خود را وارد کنید',
        cls: 'select-js sm'
    });
    $('.select-js-sm-full').magicSuggest({
        placeholder: 'متن خود را وارد کنید',
        cls: 'select-js sm w-100'
    });
    $('#ms-products').magicSuggest({
        placeholder: 'تایپ کنید ...',
        data: '<?=site_url('aj-list.php?courses=1')?>',
        allowFreeEntries: false,
        maxSelection: 5,
        method: 'get',
        cls: 'select-js simple'
    });
</script>