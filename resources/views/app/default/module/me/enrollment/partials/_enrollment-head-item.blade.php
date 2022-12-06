<a href="{{ route('me.enrollment.screen', rand(1,100)) }}" class="flex-wrap">
    <i class="icon si-play-circle-r"></i>
    <span><?= FAKER('lesson') ?></span>
    <span class="info w-100 w-lg-fit">
                                    <span>
                                        <i class="icon <?=FAKER('course_icon')?>" style="color:<?=COLOR_MAKER()?>"></i>
                                    </span>
                                    <span><?= PERSIAN_NUMBER(rand(10, 300)) ?> جلسه</span>
                                </span>
</a>
