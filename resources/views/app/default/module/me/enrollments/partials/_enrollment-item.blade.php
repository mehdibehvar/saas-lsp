<div class="col-xl-4 col-md-6">
    <a href="product.php" class="card-course" style="--theme: <?=COLOR_MAKER() ?>">
                            <span class="text">
                                <span class="title lg"><?=FAKER('course') ?></span>
                            <small class="subtitle"><?='مدرس: '.FAKER('full_name') ?></small>
                            </span>
        <i class="icon <?=FAKER('course_icon') ?>"></i>
        <span class="progress bg-white">
                                    <span style="width: <?=rand(0,100)?>%"></span>
                                </span>
        <span class="side-badge"><?=PERSIAN_NUMBER(rand(0,100))?>٪</span>
    </a>
</div>
