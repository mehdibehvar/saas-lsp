@extends('app.default.layout.base')
@section('title', 'افزودن سند')
@section('breadcrumb')
    @component('AppComponent::breadcrumbs')
        @slot('items', [route('accounting.document.list') => 'سندهای حسابداری', 'افزودن'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                <a class="item active" href="#">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">اطلاعات سند</span>
                    </div>
                </a>
            </div>
            @relativeInclude('partials.basic-form')
        </section>
    </div>
@endsection

@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::select2')
    <script>
        $(document).on('click', '.add-record', function (e) {
            e.preventDefault();

            let lastRecord = $('form .records .record:last'),
                id = lastRecord.find('.row_id').val();

            $('#account_id'+id).select2('destroy');

            ++id;
            let newName = 'records[' + id + ']',
                html = lastRecord.clone();

            html.addClass('mt-1');
            html.find('input').val('');
            html.find('.row_id').attr('name', newName + '[row_order]').val(id);
            html.find('.account_id').attr('name', newName + '[account_id]').attr('id', 'account_id' + id).val(null);
            html.find('.debtor_amount').attr('name', newName + '[debtor_amount]').attr('id', 'debtor_amount' + id).val(0);
            html.find('.creditor_amount').attr('name', newName + '[creditor_amount]').attr('id', 'creditor_amount' + id).val(0);
            html.find('.description').attr('name', newName + '[description]').attr('id', 'description' + id);

            lastRecord.after(html);
            $('select.select2').select2()
        });

        $(document).on('keyup', '.debtor_amount', function () {
            let sum = 0;
            $.each($('.debtor_amount'), function (index, item) {
                sum = parseInt(item.value) + sum
            });
            $('#sum_debtor').text(sum.toLocaleString('en-US'))
            let sumC = $('#sum_creditor').text().replace(',', '')
            $('#balance span').text((parseInt(sumC) - sum).toLocaleString('en-US'))
        });

        $(document).on('keyup', '.creditor_amount', function () {
            let sum = 0;
            $.each($('.creditor_amount'), function (index, item) {
                sum = parseInt(item.value) + sum
            });
            $('#sum_creditor').text(sum.toLocaleString('en-US'))
            let sumD = $('#sum_debtor').text().replace(',', '')
            $('#balance span').text((sum - parseInt(sumD)).toLocaleString('en-US'))
        });

        $(document).on('click', '.delete-record', function (e) {
            e.preventDefault();

            let _this = $(this);
            _this.parent().parent().remove();

            $.each($('input.row_id'), function (index, item) {
                $(item).val(index+1)
            });
        });
    </script>
@endsection
