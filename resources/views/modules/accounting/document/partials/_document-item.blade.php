<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar xxl"
                 src="{{ $document->user?->avatar_image['url'] ?? '' }}"
                 alt="{{ $document->creator->name ?? 'Robot' }}"
                 data-tooltip="سند توسط {{ $document->creator->display_name ?? 'سیستم' }} با {{ to_persian(sizeof($document->records)) }} رکورد ایجاد شد.">
            <div class="list-col lg d-none d-md-flex">
                <span class="title">{!! $document->user?->display_name !!}</span>
                <span class="subtitle">{!! $document->description1 !!}</span>
            </div>
        </div>
        <div class="list-col sm">
            <span class="title"> {{ $document->type->toPersian() }} </span>
            <span class="subtitle fa-number">{{ number_format($document->sum_amount) }} تومان</span>
        </div>
        <div class="list-col sm ">
            <span
                class="title fs-14 {{ $document->is_temporary ? 'text-danger' : 'text-success' }}">{{ $document->is_temporary ? 'موقت' : 'دائمی' }}</span>
            <span class="subtitle fa-number">{{ nice_date($document->created_at, 'H:i Y-m-d') }}</span>

        </div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-layers" data-jsc="footer.records"></span>
            <a href="{{ safe_route('accounting.document.edit', $document->id) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
            <span class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ safe_route('accounting.document.delete', $document->id) }}","header":"حذف سند","message":"آیا قصد دارید این سند را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer records" style="display: none;">
        <div class="mt-3">
            <div class="content">
                <div class="row mx-0">
                    <div class="col overflow-x-scroll px-0">
                        <div class="list-row head">
                            <div class="content align-items-center">
                                <div class="list-col md">
                                    <span class="title">کدمعین</span>
                                </div>
                                <div class="list-col flex-grow-1">
                                    <span class="title">شرح</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">بدهکار</span>
                                </div>
                                <div class="list-col sm">
                                    <span class="title">بستانکار</span>
                                </div>
                            </div>
                        </div>
                        @foreach($document->records as $record)
                            @relativeInclude('_record-item')
                        @endforeach
                        <div class="list-row bg-primary-3">
                            <div class="content align-items-center">
                                <div class="list-col md">
                                    <span class="title fs-15">مجموع:</span>
                                </div>
                                <div class="list-col flex-grow-1"></div>
                                <div class="list-col sm">
                                    <span
                                        class="title text-danger">{{ to_persian(number_format($document->sum_debtor_amount_records)) }}</span>
                                </div>
                                <div class="list-col sm">
                                    <span
                                        class="title text-success">{{ to_persian(number_format($document->sum_creditor_amount_records)) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
