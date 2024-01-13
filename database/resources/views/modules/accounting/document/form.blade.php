@extends('layouts.base')
@php($title = isset($accountingDocument) ? 'ویرایش سند' : 'افزودن سند')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('accounting.document.list') => 'سندهای حسابداری', $title])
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
    @include('Script::date-picker')
    <style>
        button[disabled=disabled] {
            opacity: 0.6;
        }
        span.select2 {
            min-width: 100%;
        }
    </style>
    <script type="module">
        $(document).ready(function () {
            $('#parent_id').select2({
                placeholder: "سند مادر",
                ajax: {
                    url: '{{ route('accounting.document.getForSelect', ['currentDocument' => $accountingDocument->id ?? null]) }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.description1,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            buildAccount($('.account_id'));

            buildRelatedEntity($('.related_entity'));

        });

        function buildAccount(elm) {
            elm.select2({
                ajax: {
                    url: '{{ route('accounting.account.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        data = data.data.data.data ?? data.data.data;
                        let results = data.map(item => {
                            let textData = [],
                                id = item.id,
                                code = toFaNumber(item.code),
                                title = item.title;

                            while (item.parent) {
                                item = item.parent
                                textData.push(item.title)
                            }
                            textData.reverse();

                            return {
                                id: id,
                                text: code + ': ' + textData.join(' > ') + ' > ' + title,
                            };
                        });
                        return {
                            results: results,
                        };
                    },
                }
            });
        }

        function buildRelatedEntity(elm) {
            elm.select2({
                ajax: {
                    url: '{{ route('accounting.document.getRelatedEntities') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                            account: this[0].getAttribute('data-account'),
                        };
                    },
                    processResults: function (data) {
                        let tableName = data.data.table;
                        data = data.data.data.data ?? data.data.data;
                        let results = data.map(item => {
                            return {
                                id: tableName+','+item.id,
                                text: item.display_name ?? (item.title ?? item.name_fa)
                            };
                        });
                        return {
                            results: results,
                        };
                    },
                }
            });
        }

        function addRecord() {
            let lastRecord = $('form .records .record:last'),
                id = lastRecord.find('.row_id').val();

            ++id;
            let newName = 'records[' + id + ']',
                html = lastRecord.clone();

            html.addClass('mt-1');
            html.find('input').val('');
            html.find('.text-row-id').text(id);
            html.find('.row_id').attr('name', newName + '[row_order]').val(id);

            let account = html.find('.account_id');
            account.val(null).removeAttr('data-select2-id').parent().find('span.select2').remove();
            html.find('.account_id option').remove();

            let relatedEntity = html.find('.related_entity');
            relatedEntity.val(null).removeAttr('data-select2-id').parent().find('span.select2').remove();
            html.find('.related_entity option').remove();
            // buildRelatedEntity(html.find('.related_entity'))

            html.find('.debtor_amount').val(0)
            html.find('.creditor_amount').val(0)

            lastRecord.after(html);
            html.find('.row_id').trigger('change');
            // $('select.select2').select2()
            buildAccount(account);
            account.parent().find('span.select2').css('width', account.parent().width())
            buildRelatedEntity(relatedEntity);
            relatedEntity.parent().find('span.select2').css('width', relatedEntity.parent().width())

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

        $(document).on('change', '.account_id', function (e) {
            let _this = $(this),
                target = _this.parent().parent().find('.related_entity');

            target.attr('data-account', _this.val()).attr('disabled', false);
            target.find('option').remove();

            target.parent().find('.entity_type').val(null);
            target.parent().find('.entity_id').val(null);
        });

        $(document).on('change', '.related_entity', function (e) {
            let _this = $(this),
                value = _this.val();

            if(value == undefined) {
                return;
            }
            value = value.split(',')
            _this.parent().find('.entity_type').val(value[0]);
            _this.parent().find('.entity_id').val(value[1]);
        });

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

        $(document).on('change', '#balance span', function () {
            let _this = $(this),
                btn = $('#formSubmit');

            if (parseInt(_this.text()) != 0) {
                btn.attr('disabled', 'disabled');
            } else {
                btn.attr('disabled', false);
            }
        });

        $(document).on('change', 'input.row_id', function () {
            let _this = $(this),
                id = _this.val(),
                newName = 'records[' + id + ']',
                record = _this.parent().parent();

            record.find('.account_id').attr('name', newName + '[account_id]').attr('id', 'account_id' + id);
            record.find('.related_entity').attr('name', newName + '[related_id]').attr('id', 'related_id' + id);
            record.find('.entity_type').attr('name', newName + '[entity_type]').attr('id', 'account_id' + id);
            record.find('.entity_id').attr('name', newName + '[entity_id]').attr('id', 'account_id' + id);
            record.find('.debtor_amount').attr('name', newName + '[debtor_amount]').attr('id', 'debtor_amount' + id);
            record.find('.creditor_amount').attr('name', newName + '[creditor_amount]').attr('id', 'creditor_amount' + id);
            record.find('.description').attr('name', newName + '[description]').attr('id', 'description' + id);

        });
    </script>
@endsection
