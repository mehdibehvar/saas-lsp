<?php
$array = array("مدیریت","مهارت‌های سخت","مهارت‌های نرم","شخصیت");
$array_rand = $array[rand(0,3)];
?>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ FAKER('employees_position_fa') }}</span>
                <small class="subtitle">{{ FAKER('employees_position_en') }}</small>
            </div>
            <div class="separator si-folder-r"></div>
            <div class="list-col md">
                <span class="title">{{ $array_rand }}</span>
            </div>
        </div>
        <span class="title">{{ PERSIAN_NUMBER(rand(1,40)).' سوال' }}</span>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
