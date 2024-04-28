<?php
$array = array("success","danger","warning");
$array_rand = $array[rand(0,2)];
?>

<div class="list-row sticky-note timeline {{ $array_rand }}">
    <div class="content">
        <div class="scrollable">
            <div class="sticky-note {{ $array_rand }}">
                <span class="title">{{ PERSIAN_NUMBER(rand(1,30)) }}</span>
                <small class="subtitle">فروردین</small>
            </div>
            <div class="list-col lg">
                <span class="title">{{ FAKER('course') }}</span>
                <small class="subtitle">{{ FAKER('career-path-en') }}</small>
            </div>
            <div class="separator si-calendar-note-r"></div>
            <div class="list-col lg">
                <span class="title">
                    @include('Component::avatar-stack', ['count' => '', 'class' => '']) {{ PERSIAN_NUMBER(rand(10, 2000)) . ' مشترک' }}
                </span>
            </div>
        </div>
        <a target="_blank" href="{{ safe_route('lms.product.edit', rand(1,100)) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
