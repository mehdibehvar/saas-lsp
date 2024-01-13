<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="lg" src="<?=Vite::asset('resources/assets/img/demo/course').'/'.($i+1).'.png' ?>" alt="">
            <div class="list-col lg">
                <small class="subtitle">پرداخت کامل</small>
                <span class="title"><?=FAKER('course') ?></span>
            </div>
            <div class="separator si-receipt"></div>
            <div class="list-col">
                <small class="subtitle">تاریخ ثبت نام:</small>
                <span class="title"><?=FAKER('date') ?></span>
            </div>
        </div>
        <div class="list-col me-auto min-w-fit">
            <span class="title text-success"><?='تسویه شده در '.FAKER('date') ?></span>
        </div>
        <a href="" class="row-icon btn-circle sm si-chart-bar"></a>
    </div>
</div>
