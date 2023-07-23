<?php
$array_status = array("success","danger","warning");
$array_status_rand = $array_status[rand(0,2)];

$array_icon = array('si-phone-r','si-procent-circle-r','si-credit-card-r','si-edit-3-r');
$array_icon_rand = $array_icon[rand(0,3)];
?>

<div class="list-row sticky-note icon-sm">
    <div class="content">
        <div class="scrollable">
            <div class="sticky-note sm {{ $array_status_rand }}">
                <span class="title">{{ PERSIAN_NUMBER(rand(1,30)) }}</span>
                <small class="subtitle">فروردین</small>
            </div>
            <div class="list-col">
                <span class="title">{{ FAKER('full_name') }}</span>
                <small class="subtitle">{{ FAKER('course') }}</small>
            </div>
            <div class="separator {{ $array_icon_rand }}"></div>
            <div class="list-col lg">
                <p class="subtitle">تماس گرفته شد و کاربر تمایل به خرید دوره رو نداشت</p>
            </div>
        </div>
    </div>
</div>
