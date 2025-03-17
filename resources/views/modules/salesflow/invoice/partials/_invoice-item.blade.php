<div class="nestable">
    <div class="list-row sm grid py-1">
        <div class="content">
            @php
                $payments = collect($invoice->payments);
                $sortedPayments = $payments->sort(function ($first, $second) {
                    if ($first->due_date) {
                        return $first->due_date->timestamp > $second->due_date->timestamp;
                    }

                    return $first->id > $second->id;
                });

                $unpaidSortedPayments = $sortedPayments->where('status.name', 'UNPAID');
                $paymentCount = $payments->count();
                $paymentPaidCount = $payments->where('status.name', 'PAID')->count();
                $paidPrice = $payments->where('status.name', 'PAID')->sum('amount.main');
                $paymentPercent = App\Core\General\Utilities\PercentageCalculation::part($paidPrice)->whole($invoice->final_price->main)->calculate();
                if ($invoice->status->name === 'PAID' && $invoice->final_price->main === 0) {
                    $paymentPercent = 100;
                }
                $comments = collect($invoice->payments)->pluck('comments')->flatten(1);
            @endphp
            <div class="scrollable">
                @php
                    if ($invoice->is_installment) {
                        $paidPrice = number_format($paidPrice);
                        $tooltip = "$paymentPaidCount از $paymentCount قسط پرداخت شده ($paidPrice/{$invoice->final_price->readable})";
                    } else {
                        $tooltip = $invoice->status->name === 'PAID' ? "پرداخت شده" : "پرداخت نشده";
                    }
                @endphp
                <div data-tooltip="{{ $tooltip }}">
                    @include('Component::progress-circle', ['class' => 'd-none nins d-sm-flex', 'percent' => $paymentPercent])
                </div>
                <div class="list-col md">
                    <span class="title">{{ $invoice->user->full_name }}<small
                            class="subtitle me-1">{{ $invoice->user->mobile }}</small></span>
                    <small class="subtitle fs-11"
                           data-tooltip="ایجاد شده در تاریخ {{ $invoice->created_at->jalali->human }} ساعت {{ $invoice->created_at->jalali->hour }}">
                        <span class="badge sm pe-0 ">{{$invoice->id}}</span>
                        {{ $invoice->creator->full_name ?? '' }} در {{ $invoice->created_at->jalali->diff_for_human }}
                    </small>
                </div>

                <div class="list-col lg">
                    @if(!$invoice->is_installment)
                            <?php $payment = $payments->where('status.name', 'PAID')->first() ?>
                        <div class="workflow-states without-icon sm fs-12"
                             data-tooltip="{{ $payment ? 'پرداخت در ' . $payment->verified_at->jalali->human : 'پرداخت نشده' }}">
                            <span style="--theme: #5ca6f9;padding-right: 10px;min-width: 60px;">نقدی</span>
                            <span
                                style="--theme: #c1deff; padding-right:5px;min-width: 130px;">{{ $invoice->final_price->readable }}
                                تومان</span>
                        </div>
                        <span class="subtitle fs-11 me-1">
                            <b class="fs-12 text-center" style="min-width: 12px;">{{ $invoice->items_count }}</b>
                            <i style="margin-right: -4px;" class="si-shopping-cart fs-15"></i> |
                            @foreach (array_column($invoice->items, 'entity_title') as $product_title)
                                <span class="badge sm px-1"
                                      data-tooltip="{{$product_title}}">{{strtok($product_title, "(")}}</span>
                            @endforeach
                        </span>
                    @else
                            <?php $lastPayment = $unpaidSortedPayments->last(); ?>
                        <div class="workflow-states without-icon sm fs-12"
                             data-tooltip="{{ $lastPayment ? 'آخرین پرداخت در ' . $lastPayment->due_date->jalali->human : '' }}">
                            <span style="--theme: #ffc107;padding-right: 10px;min-width: 60px;">اقساطی</span>
                            <span
                                style="--theme: #f6e6b5; padding-right:5px;min-width: 130px;">{{ $invoice->final_price->readable }}
                                تومان</span>
                        </div>
                        <span class="subtitle fs-11 me-1">
                            <b class="fs-12 text-center" style="min-width: 12px;">{{ $invoice->items_count }}</b>
                            <i style="margin-right: -4px;" class="si-shopping-cart fs-15"></i> |
                            @foreach (array_column($invoice->items, 'entity_title') as $product_title)
                                <span class="badge sm px-1"
                                      data-tooltip="{{$product_title}}">{{strtok($product_title, "(")}}</span>
                            @endforeach
                        </span>
                    @endif
                </div>
            </div>

            <span class="title d-none d-xl-block text-center">
                @if($invoice->status->name === 'CANCELED')
                    <span class="fs-14 d-block fw-700" style="color:#ae3535">لغو شده</span>
                    <span class="fs-12 text-secondary-50">در {{ $invoice->updated_at->jalali->human }}</span>
                @elseif($invoice->type->name === 'PROFORMA' && $paymentPaidCount === 0)
                    <span class="fs-14 d-block fw-700" style="color:#607D8B">پیش فاکتور</span>
                    @if($invoice->is_expired)
                        <span class="fs-12 text-danger-50">منقضی شده</span>
                    @elseif($invoice->expires_at)
                        <span class="fs-12 text-secondary-50"
                              data-tooltip="تاریخ انقضا: {{ $invoice->expires_at->jalali->human }} ساعت {{ $invoice->expires_at->jalali->hour }}">
                        معتبر تا {{ $invoice->expires_at->jalali->diff_for_human }}
                        </span>
                    @else
                        <span class="fs-12 text-secondary-50">بدون تاریخ انقضا</span>
                    @endif
                @elseif((int) $paymentPercent === 100 && $invoice->type->name === 'INVOICE' && $invoice->status->name === 'PAID')
                    <span class="fs-14 d-block fw-700" style="color:#4CAF50">تکمیل شده</span>
                    <span class="fs-12 text-secondary-50">در {{ $invoice->updated_at->jalali->human }}</span>
                @elseif($invoice->is_installment && $invoice->type->name === 'INVOICE' && $unpaidSortedPayments->count() > 0)
                    @php
                        $pendingPayment = $unpaidSortedPayments->first();
                    @endphp
                    <span class="fs-14 d-block fw-700" style="color:#ffc107">پرداخت قسطی</span>
                    <span class="fs-12 text-secondary-50"
                          data-tooltip="سررسید پرداخت بعدی: {{ $pendingPayment->due_date->jalali->human }} ساعت {{ $pendingPayment->due_date->jalali->hour }}">
                        قسط {{ convert_number_to_persian_word($paymentPaidCount+1, true) }}:
                        {{ $pendingPayment->due_date->jalali->diff_for_human }}
                    </span>
                @endif
            </span>
            <!-- این موارد برای همین صفحه شخصی سازی شده اند. نیازی به انتقال به اینام نیست  -->
            @php
                $status_meta = [
                    'draft' => ['class'=>'si-newspaper','color'=>'#ec9a42','tooltip'=>'پیش فاکتور در انتظار تایید مالی'],
                    'pending' => ['class'=>'si-thumbs-up','color'=>'#1794e0','tooltip'=>'مورد تایید مالی و در انتظار پرداخت'],
                    'paid' => ['class'=>'si-verified','color'=>'#2bc48a','tooltip'=>'پرداخت شده'],
                    'canceled' => ['class'=>'si-cross-circle','color'=>'#e76565','tooltip'=>'لغو شده']
                ];
            @endphp
            @if((int) $paymentPercent !== 100 && $invoice->type->name === 'INVOICE' && $invoice->status->name === 'PAID')
                <i class="si-list-unordered-3-r row-icon btn-circle lg d-none d-md-flex"
                   style="color: rgb(255, 193, 7) !important;"></i>
            @else
                <i class="{{$status_meta[$invoice->status->value]['class']}} row-icon btn-circle lg d-none d-md-flex"
                   data-tooltip="{{$status_meta[$invoice->status->value]['tooltip']}}"
                   style="color: {{$status_meta[$invoice->status->value]['color']}} !important"></i>
            @endif

            <a href="" target="_blank" data-jsc="footer.payments"
               class="row-icon btn-circle lg si-invoice d-none d-md-flex" data-tooltip="پرداخت ها">
                <span class="badge xs">{{ $paymentCount }}</span>
            </a>
            <a href="" target="_blank" data-jsc="footer.history"
               class="row-icon btn-circle lg si-history-r d-none d-md-flex" data-tooltip="تاریخچه اقدامات">
                @if($comments->count())
                    <span class="badge xs">{{ $comments->count() }}</span>
                @endif
            </a>
            <a class="row-icon btn-circle lg d-none d-md-flex si-external-link-r" data-tooltip="صفحه پرداخت فاکتور"
               target="_blank" href="{{ client_url("inv/{$invoice->hash_id}") }}"></a>
        </div>
        <div class="footer payments gap-1 pt-4">
            @php
                $sortColumn = 'created_at.main';
                $desc = true;
                if ($invoice->is_installment) {
                    $sortColumn = 'id';
                    $desc = false;
                }
            @endphp
            <div class="invoice-products">
                <span class="badge bg-primary-10 mb-3 px-4 py-3 sm ms-3">
                    <b> {{($invoice->is_installment) ? "اقساطی در $paymentCount مرحله" : "نقدی"}}: </b>
                    @if($invoice->total_price->main != $invoice->final_price->main)
                        <del>{{$invoice->total_price->human}}</del> <span>{{$invoice->final_price->human}}</span>
                    @else
                        <span>{{$invoice->final_price->human}}</span>
                    @endif
                </span>
                @foreach ($invoice->items as $product_item)
                    <span class="badge bg-secondary-7 mb-3 px-4 py-3 sm ms-3">{{$product_item->entity_title}} |
                        {{$product_item->price->human}} </span>
                @endforeach
            </div>
            @foreach(collect($invoice->payments)->sortBy($sortColumn, descending: $desc) as $index => $payment)
                <div class="list-row grid mb-0">
                    <div class="content">
                        <div class="scrollable">
                            @if($invoice->is_installment)
                                <span
                                    class="numbox {{ str_replace('text-', '', $payment->status->to_class) }}">{{ $index + 1 }}</span>
                                <div class="list-col"><span class="title">قسط
                                        {{ convert_number_to_persian_word($index + 1, true) }}</span>
                                </div>
                                <div class="list-col">
                                    <span class="title">{{ $payment->amount->readable }} تومان</span>
                                    <span class="subtitle">سررسید: {{ $payment->due_date->jalali->human }}</span>
                                </div>
                            @else
                                <div class="list-col"><span class="title">پرداختی</span></div>
                                <div class="list-col">
                                    <span class="title">{{ $payment->amount->readable }} تومان</span>
                                    <span class="subtitle">در تاریخ: {{ $payment->updated_at->jalali->human }}</span>
                                </div>
                            @endif
                        </div>
                        @if($payment->status->name === 'PAID')
                            <span class="title d-none d-xl-block text-center" style="min-width: 110px;">
                                <span class="title text-success d-none d-md-flex">پرداخت شده</span>
                                <span class="subtitle">{{ $payment->verified_at->jalali->human }}</span>
                            </span>
                        @elseif($payment->status->name === 'UNPAID' && $payment->due_date && $payment->due_date->timestamp < now()->timestamp)
                            <span class="title d-none d-xl-block text-center" style="min-width: 110px;">
                                <span class="title text-danger d-none d-md-flex">تاخیر خورده</span>
                                <span class="subtitle">
                                    {{ $payment->due_date->jalali->diff_in_day > 0 ? "{$payment->due_date->jalali->diff_in_day} روز " : "{$payment->due_date->jalali->diff_in_hour} ساعت " }}
                                    عقب افتاده
                                </span>
                            </span>
                        @elseif($payment->status->name === 'UNPAID')
                            <span class="title d-none d-xl-block text-center" style="min-width: 110px;">
                                <span class="title d-none d-md-flex">پرداخت نشده</span>
                                @if($payment->due_date)
                                    <span class="subtitle">{{ str_replace('بعد', '', $payment->due_date->diff_for_human) }} تا سررسید</span>
                                @endif
                            </span>
                        @endif
                        <span class="row-icon btn-circle lg si-comment-plus" data-jsc="sub-footer.comment"></span>
                    </div>
                    <div class="sub-footer comment p-3" style="display: none;">
                        <form action="{{ safe_route('salesflow.payment.api.admin.v3.payment.update', $payment->id) }}"
                              method="post" enctype="multipart/form-data" data-jsc="ajax-form" data-after-success="refresh">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-12">
                                    <textarea name="comment"
                                              placeholder="نتیجه پیگیری یا کامنت خود را بنویسید..."></textarea>
                                </div>

                                @if($payment->status->name === 'UNPAID')
                                    <div class="col-12">
                                        <div class="input-group">
                                            <label>
                                                پرداخت کاربر
                                            </label>
                                            <label>
                                                <input type="checkbox" name="status" value="1">
                                                پرداخت کاربر بررسی و تایید شد.
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-2">
                                    @php
                                        $uniqueId = create_unique_id();
                                    @endphp
                                    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
                                    <v-uploader :simple-uploader="true" uploader-text="پیوست" collection-name="attachment"
                                                unique-id="{{ $uniqueId }}">
                                    </v-uploader>
                                </div>
                                <div class="col-10">
                                    <button type="submit" class="btn btn-primary d-block mt-2 me-auto">
                                        ثبت
                                        <i class="si-arrow-left-r"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
            <div class="status-form mt-3 mb-2">
                @if($invoice->status->name === 'DRAFT')
                    <form action="{{ safe_route('salesflow.receivable.api.admin.v3.cart.update', $invoice->id) }}"
                          method="post" data-jsc="ajax-form" data-after-success="refresh">
                        @csrf
                        @method('PUT')
                        <div class="input-group">
                            <label><b>تعیین وضعیت</b></label>
                            <span class="px-2 bg-success-20" style="max-width: 140px;">
                            <label class="me-2 px-2 py-2" style="cursor: pointer;">
                                <input type="radio" name="status" value="{{ \App\Modules\SalesFlow\Cart\Enums\CartStatus::PENDING }}"> مورد تایید
                            </label>
                        </span>
                            <span class="px-2 bg-danger-20" style="max-width: 140px;">
                            <label class="me-2 px-2 py-2" style="cursor: pointer;">
                                <input type="radio" name="status" value="{{ \App\Modules\SalesFlow\Cart\Enums\CartStatus::CANCELED }}"> رد شده
                            </label>
                        </span>
                            <input type="text" name="comment" placeholder="توضیح  یا دلیل رد شدن  ...">
                            <button class="btn btn-primary px-4">ثبت وضعیت</button>
                        </div>
                    </form>
                @elseif(in_array($invoice->status->name, ['PENDING', 'CANCELED']))
                    <div class="input-group">
                        <label><b>وضعیت</b></label>
                        @php
                            $text = $invoice->status->name === 'PENDING' ? 'تایید شده' : 'رد شده';

                            if($invoice->checked_at && $invoice->checkedBy) {
                                $text .= "  در {$invoice->checked_at->jalali->human} توسط {$invoice->checkedBy->full_name}";
                            }
                            if ($invoice->comment) {
                                $text .= " توضیحات: {$invoice->comment->content->full}";
                            }
                        @endphp
                        <div>
                            {{ $text }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
        <div class="footer history pt-4">
            <div id="timelines" class="padding-x">
                <div class="timeline-flow-parent">
                    @php
                        $first = false;
                    @endphp
                    @foreach($comments->sortByDesc('created_at.timestamp') as $comment)
                        @if(!$first)
                            <div class="timeline-flow-heading" style="background: none;"></div>
                            @php
                                $first = true;
                            @endphp
                        @endif
                        <div class="timeline-flow-row" style="--line-bg: var(--primary-30); --bullet-bg: var(--primary);">
                            <div class="timeline-col w-fix gap-1">
                                <small class="microtitle"
                                       data-tooltip="{{ $comment->created_at->jalali->human }} ساعت {{ $comment->created_at->jalali->hour }}">
                                    {{ $comment->created_at->jalali->diff_for_human }}
                                </small>
                            </div>
                            @php
                                $payment = collect($payments)->where('id', $comment->entity_id)->first();
                                if ($paymentCount === $paymentPaidCount) {
                                    $title = 'تکمیل پرداخت';
                                    $icon = 'si-check-circle';
                                } elseif ($payment && $payment->status->name === 'PAID') {
                                    $title = 'پرداخت کاربر';
                                    $icon = 'si-dollar-r';
                                } else {
                                    $title = 'ثبت پیگیری';
                                    $icon = 'si-comment-text';
                                }
                            @endphp
                            <div class="timeline {{ $icon }}"></div>
                            <div class="timeline-col content">
                                <span class="title md">{{ $title }}</span>
                                <div class="timeline-row lg-col">
                                    <div class="timeline-row justify-content-between flex-grow-1 lg-col">
                                        <small class="subtitle">
                                            {{ $comment->content->full }}
                                        </small>
                                        @isset($comment->media[0])
                                            <div class="timeline-row flex-wrap lg-gap-sm text-primary">
                                                <a download="download" href="{{ $comment->media[0]->url }}">دانلود فایل پیوست</a>
                                            </div>
                                        @endisset
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
