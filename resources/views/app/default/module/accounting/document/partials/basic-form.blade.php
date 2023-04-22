<form class="tab-content active" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($accountingDocument) ? route('accounting.document.update', $accountingDocument->id) : route('accounting.document.store') }}">
    @csrf

    <div class="row padding-x pt-lg-5">
        <div class="col-lg-2 col-md-6 col-12">
            <div class="input-group">
                <input type="text" class="text-center" placeholder="شماره سند" name="doc_id" value="{{ $accountingDocument->doc_id ?? null }}">
            </div>
        </div>

        <div class="col-lg-2 col-md-6 col-12">
            <div class="input-group">
                <label style="min-width: auto">نوع</label>
                <select name="type" id="type" class="sm">
                    @foreach(\App\Modules\Accounting\Enums\DocumentType::cases() as $type)
                        <option value="{{ $type->value }}"
                            {{ isset($accountingDocument) && $accountingDocument->type == $type->value ? 'selected' : '' }}>{{ $type->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-lg-2 col-md-6 col-12">
            <div class="input-group">
                <label style="min-width: auto">وضعیت</label>
                <select name="is_temporary" id="is_temporary" class="sm">
                    <option value="0" {{ ! isset($accountingDocument) || ! $accountingDocument->is_temporary ? 'selected' : '' }}>موقت</option>
                    <option value="1" {{ isset($accountingDocument) && $accountingDocument->is_temporary ? 'selected' : '' }}>دائمی</option>
                </select>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
            <div class="input-group">
                <select name="parent_id" id="parent_id" class="sm select2">
                    <option value="">شماره عطف (سند مادر)</option>
                    @foreach($documents as $parent)
                        <option value="{{ $parent['id'] }}"
                            {{ isset($accountingDocument) && $accountingDocument->parent_id == $parent['id'] ? 'selected' : '' }}>{{ $parent['doc_id'] }}
                            . {{ $parent['description1'] }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-lg-3 col-sm-6 col-12">
            <div class="input-group">
                <input type="text" name="paid_at" placeholder="تاریخ پرداخت" class="datepicker sm pdp-el"
                       value="{{ isset($accountingDocument->paid_at) ? $accountingDocument->paid_at->format('Y-m-d') : null }}">
            </div>
        </div>

        <div class="col-lg-6 col-12">
            <div class="input-group">
                <input type="text" placeholder="توضیحات" name="description1" value="{{ $accountingDocument->description1 ?? '' }}">
            </div>
        </div>

        <div class="col-lg-6 col-12">
            <div class="input-group">
                <input type="text" placeholder="توضیحات دوم" name="description2" value="{{ $accountingDocument->description1 ?? '' }}">
            </div>
        </div>

        <div class="col-12 mb-0 mt-3 d-flex align-items-center">
            <h4 class="m-0">رکوردهای سند</h4>
            <a href="#" class="mb-2 fs-13 add-record btn-primary sm me-auto">افزودن رکورد</a>
        </div>
        <div class="records row px-0">
            <div class="head">
                <div class="content align-items-center row px-0">
                    <div class="col-1 px-1 fw-600">ردیف</div>
                    <div class="col-2 px-1 fw-600">حساب</div>
                    <div class="col-2 px-1 fw-600">مرتبط با</div>
                    <div class="col-4 px-1 fw-600">شرح</div>
                    <div class="col-1 px-1 fw-600">بدهکار</div>
                    <div class="col-1 px-1 fw-600">بستانکار</div>
                </div>
            </div>

            @if(isset($accountingDocument) && $accountingDocument->records->count() > 0)
                @foreach($accountingDocument->records->sortBy('row_order') as $record)
                    @relativeInclude('record-form', ['record' => $record])
                @endforeach
            @else
                @relativeInclude('record-form', ['record' => null])
            @endif

            <div class="footer">
                <div class="content align-items-center row px-0">
                    <div class="col-1 px-1"><span class="fs-13 text-secondary-85">مجموع</span>: <span class="record-count">{{ isset($accountingDocument) && $accountingDocument->records->count() ?? 1 }}</span></div>
                    <div class="col-2 px-1"></div>
                    <div class="col-2 px-1"></div>
                    <div class="col-4 px-1"></div>
                    <div class="col-1 px-1 fw-600  text-danger"
                         id="sum_debtor">{{ isset($accountingDocument) ? number_format($accountingDocument->sumDebtorAmountRecords()) : 0 }}</div>
                    <div class="col-1 px-1 fw-600 text-success"
                         id="sum_creditor">{{ isset($accountingDocument) ? number_format($accountingDocument->sumCreditorAmountRecords()) : 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 text-danger d-flex">
            <div class="me-auto ltr" id="balance">اختلاف‌ : <span>{{ isset($accountingDocument) ? number_format($accountingDocument->balanceAmount()) : 0 }}</span></div>
        </div>


        <div class="col-12">
            <button type="submit" id="formSubmit" class="btn-primary px-5">ذخیره
                <i class="si-arrow-left-r"></i>
            </button>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
    </div>
</form>
