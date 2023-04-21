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
    <style>
        button[disabled=disabled] {
            opacity: 0.6;
        }
    </style>
    <script>
        function addRecord() {
            let lastRecord = $('form .records .record:last'),
                id = lastRecord.find('.row_id').val();

            // $('#account_id'+id).select2('destroy');
            // $('#related_entity_id'+id).select2('destroy');

            ++id;
            let newName = 'records[' + id + ']',
                html = lastRecord.clone();

            html.addClass('mt-1');
            html.find('input').val('');
            html.find('.related_entity_id').html('<option value="">نامشخص</option>');
            html.find('.row_id').attr('name', newName + '[row_order]').val(id);
            html.find('.account_id').val(null)
            html.find('.debtor_amount').val(0)
            html.find('.creditor_amount').val(0)

            lastRecord.after(html);
            $('input.row_id').trigger('change')
            // $('select.select2').select2()

            let recordCount = parseInt($('.record-count').text());
            $('.record-count').text(++recordCount);
        }

        function updateSumCreditor() {
            let sum = 0;
            $.each($('.creditor_amount'), function (index, item) {
                sum = parseInt(item.value != '' ? item.value : 0) + sum
            });
            $('#sum_creditor').text(sum.toLocaleString('en-US'));
            let sumD = $('#sum_debtor').text().replace(',', '');
            $('#balance span').text((sum - parseInt(sumD)).toLocaleString('en-US'))
            $('#balance span').trigger('change');
        }

        function updateSumDebtor() {
            let sum = 0;
            $.each($('.debtor_amount'), function (index, item) {
                sum = parseInt(item.value) + sum
            });
            $('#sum_debtor').text(sum.toLocaleString('en-US'));
            let sumC = $('#sum_creditor').text().replace(',', '');
            $('#balance span').text((parseInt(sumC) - sum).toLocaleString('en-US'));
            $('#balance span').trigger('change');
        }

        $(document).on('click', '.add-record', function (e) {
            e.preventDefault();

            addRecord();
        });

        $(document).on('keydown', '.creditor_amount', function (e) {
            if (e.keyCode == 13 || e.keyCode == 9) {
                e.preventDefault();
                addRecord();

                let inputs = $(this).parents('form').eq(0).find("input,select"),
                    idx = inputs.index(this);

                if (idx == inputs.length - 1) {
                    let input = inputs[0],
                        _input = $(inputs[0]);
                    input.focus();
                    _input.trigger('change');
                    _input.trigger('focus');

                } else {
                    let input = inputs[idx + 1],
                        _input = $(inputs[idx + 1]);
                    input.focus();
                    _input.trigger('change');
                    _input.trigger('focus');
                }

                return false;
            }
        });

        $(document).on('keyup', '.debtor_amount', function () {
            updateSumDebtor();
        });

        $(document).on('keyup', '.creditor_amount', function () {
            updateSumCreditor();
        });

        $(document).on('click', '.delete-record', function (e) {
            e.preventDefault();

            let _this = $(this),
                recordCount = $('.records .record').length;

            if (recordCount == 1) {
                alert('شما نمی توانید این رکورد را حذف کنید.');
                return false;
            }

            _this.parent().parent().remove();

            $.each($('input.row_id'), function (index, item) {
                $(item).val(index + 1);
                $(item).trigger('change');
            });

            $('.record-count').text(--recordCount);
            updateSumCreditor();
            updateSumDebtor();
        });

        $(document).on('change', '#balance span', function (e) {
            let _this = $(this),
                btn = $('#formSubmit');

            if (parseInt(_this.text()) != 0) {
                btn.attr('disabled', 'disabled');
            } else {
                btn.attr('disabled', false);
            }
        });

        $(document).on('change', 'input.row_id', function (e) {
            let _this = $(this),
                id = _this.val(),
                newName = 'records[' + id + ']',
                record = _this.parent().parent().parent();

            record.find('.row_id').attr('name', newName + '[row_order]').val(id);
            record.find('.account_id').attr('name', newName + '[account_id]').attr('id', 'account_id' + id)
                .attr('data-target', '#related_id' + id);
            record.find('.related_id').attr('name', newName + '[related_id]').attr('id', 'related_id' + id);
            record.find('.debtor_amount').attr('name', newName + '[debtor_amount]').attr('id', 'debtor_amount' + id);
            record.find('.creditor_amount').attr('name', newName + '[creditor_amount]').attr('id', 'creditor_amount' + id);
            record.find('.description').attr('name', newName + '[description]').attr('id', 'description' + id);

        });
    </script>
@endsection
