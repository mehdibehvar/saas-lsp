<form class="tab-content active" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($accountingDocument) ? route('accounting.document.update', $accountingDocument->id) : route('accounting.document.store') }}">
    @csrf

    <div class="row justify-content-center pt-0 pt-xl-4">
        <div class="col-lg-11">
            <div class="row padding">
                <div class="col-12">

                </div>
                <div class="col-xxl-2 col-md-4 col-12">
                    <input type="text" class="text-center ltr" placeholder="شماره سند" name="doc_id" value="{{ $accountingDocument->doc_id ?? null }}">
                </div>
                <div class="col-xxl-2 col-md-4 col-sm-6 col-12">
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
                <div class="col-xxl-2 col-md-4 col-sm-6 col-12">
                    <div class="input-group">
                        <label style="min-width: auto">وضعیت</label>
                        <select name="is_temporary" id="is_temporary" class="sm">
                            <option value="0" {{ ! isset($accountingDocument) || ! $accountingDocument->is_temporary ? 'selected' : '' }}>موقت</option>
                            <option value="1" {{ isset($accountingDocument) && $accountingDocument->is_temporary ? 'selected' : '' }}>دائمی</option>
                        </select>
                    </div>
                </div>
                <div class="col-xxl-3 col-sm-6 col-12">
                    <select name="parent_id" id="parent_id" class="sm select2">
                        <option value="">شماره عطف (سند مادر)</option>
                        @foreach($documents as $parent)
                            <option value="{{ $parent['id'] }}"
                                {{ isset($accountingDocument) && $accountingDocument->parent_id == $parent['id'] ? 'selected' : '' }}>{{ $parent['doc_id'] }}
                                . {{ $parent['description1'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xxl-3 col-sm-6 col-12">
                    <input type="text" name="paid_at" placeholder="تاریخ پرداخت" class="datepicker pdp-el"
                           value="{{ isset($accountingDocument->paid_at) ? $accountingDocument->paid_at->format('Y-m-d') : null }}">
                </div>
                <div class="col-xxl-6 col-md-6">
                    <input type="text" placeholder="توضیحات" name="description1" value="{{ $accountingDocument->description1 ?? '' }}">
                </div>
                <div class="col-xxl-6 col-md-6">
                    <input type="text" placeholder="توضیحات دوم" name="description2" value="{{ $accountingDocument->description1 ?? '' }}">
                </div>
                <div class="col-12">
                    <div class="line-separator align-items-center">
                        رکوردهای سند
                        <a href="#" class="mb-2 fs-13 add-record btn-success sm me-auto">
                            <i class="si-plus-r"></i>
                            افزودن رکورد
                        </a>
                    </div>

                </div>
                <div class="col-12">
                    <div class="table-responsive-all fix-x">
                        <table class="records item-padding hover-focus">
                            <thead>
                            <tr>
                                <th style="min-width: 110px">ردیف</th>
                                <th style="min-width: 160px">حساب</th>
                                <th style="min-width: 160px">مرتبط با</th>
                                <th style="min-width: 300px">شرح</th>
                                <th style="min-width: 190px">بدهکار</th>
                                <th style="min-width: 190px">بستانکار</th>
                                <th style="min-width: 80px"></th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(isset($accountingDocument) && $accountingDocument->records->count() > 0)
                                @foreach($accountingDocument->records->sortBy('row_order') as $record)
                                    @relativeInclude('record-form', ['record' => $record])
                                @endforeach
                            @else
                                @relativeInclude('record-form', ['record' => null])
                            @endif
                            <tr class="footer">
                                <td>
                                    مجموع
                                    <span class="record-count">{{ isset($accountingDocument) && $accountingDocument->records->count() ?? 1 }}</span>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td id="sum_debtor">
                                    {{ isset($accountingDocument) ? number_format($accountingDocument->sumDebtorAmountRecords()) : 0 }}
                                </td>
                                <td id="sum_creditor">
                                    {{ isset($accountingDocument) ? number_format($accountingDocument->sumCreditorAmountRecords()) : 0 }}
                                </td>
                                <td id="balance">
                                    اختلاف‌ : <span>{{ isset($accountingDocument) ? number_format($accountingDocument->balanceAmount()) : 0 }}</span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-4 me-auto">
                    <button type="submit" id="formSubmit" class="btn-primary mt-0 mt-xl-4 w-100">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
                <div class="col-12">
                    <div class="ajax-response"></div>
                </div>
            </div>
        </div>
    </div>
</form>
