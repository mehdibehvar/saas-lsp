<?php
$array_status = array("success","danger","warning");
$array_status_rand = $array_status[rand(0,2)];

//whatsapp = \eb0f
//telegram = \ead3
//email = \e9ba
//sms = \e98b

$array_icon = array('\eb0f','\ead3','\e9ba','\e98b');
$array_icon_rand = $array_icon[rand(0,3)];
?>

<div class="list-row timeline icon-sm" style='--icon:"{!! $array_icon_rand !!}"' >
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ FAKER('date') .' ساعت: ۱۳:۵۴' }}</span>
                <small class="subtitle">
                    <img src="{{ asset('img/demo/avatar').'/'.rand(1,22).'.png' }}"
                         alt="{{ FAKER('full_name') }}" class="avatar sm">
                    {{ 'توسط: '.FAKER('full_name') }}
                </small>
            </div>
            <div class="separator si-comment-text-r"></div>
            <div class="list-col lg">
                <p class="subtitle">قالب: اطلاع رسانی</p>
                <p class="subtitle">تماس گرفته شد و کاربر تمایل به خرید دوره رو نداشت</p>
            </div>
        </div>
    </div>
</div>
