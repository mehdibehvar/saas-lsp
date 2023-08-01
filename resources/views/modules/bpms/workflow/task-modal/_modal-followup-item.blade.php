<?php
$array_status = array("success","danger","warning");
$array_status_rand = $array_status[rand(0,2)];

$array_type = array(
    [
        'si-phone-r',
        'تماس'
    ],
    [
        'si-procent-circle-r',
        'کد تخفیف'
    ],
    [
        'si-credit-card-r',
        'خرید'
    ],
    [
        'si-edit-3-r',
        'ویرایش اطلاعات'
    ]);
$array_type_rand = $array_type[rand(0,3)];
?>

<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="sticky-note sm {{ $array_status_rand }}">
                <span class="title fa-number">{{ verta($followup->created_at)->format('d') }}</span>
                <small class="subtitle">{{ verta($followup->created_at)->format('%B') }}</small>
            </div>
            <div class="list-col md">
                <span class="title">{{ $followup->task->owner->display_name }}</span>
                <small class="subtitle">{{ $followup->task->getEntityTitle() }}</small>
            </div>
            <div class="separator {{ $array_type_rand[0] }}" data-tooltip="{{ $array_type_rand[1] }}"></div>
            <div class="list-col lg">
                <p class="subtitle">تماس گرفته شد و کاربر تمایل به خرید دوره رو نداشت</p>
            </div>
        </div>
    </div>
</div>
