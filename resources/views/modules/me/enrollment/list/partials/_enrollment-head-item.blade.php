<a href="{{ safe_route('me.enrollment.screen', [$enrollment->entity->id,$enrollment->last_visited_chapter?->id ?? 0,$enrollment->last_visited_item?->id ?? 0]) }}" class="flex-wrap">
    <i class="icon si-play-circle-r"></i>
    <span><?= FAKER('lesson') ?></span>
    <span class="info w-100 w-lg-fit">
                                    <span>
                                        <i class="icon <?=FAKER('course_icon')?>" style="color:<?=COLOR_MAKER()?>"></i>
                                    </span>
                                    <span><?= PERSIAN_NUMBER(rand(10, 300)) ?> جلسه</span>
                                </span>
</a>
