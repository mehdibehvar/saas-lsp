<div class="list inline hoverable-list borderable">
    <a class="padding-x" href="#">
        <i class="icon bigger responsive si-play-circle text-success-70"></i>
        <span class="truncate">کلیدهای میانبر</span>
        <span class="info d-none d-lg-flex">
                        <span>۴۹:۵۸<i
                                class="si-time-r position-relative" style="top: -2px"></i></span>
                    </span>
    </a>
    @for($i=0;$i<=30;$i++)
        <a class="padding-x" href="#">
            <i class="icon bigger responsive si-play-circle {{ rand(0,1) == 0 ? 'text-success-70' : 'text-secondary-15' }}"></i>
            <span class="truncate">{{ FAKER('lesson') }}</span>
            <span class="info d-none d-lg-flex">
                            <span>{{ PERSIAN_NUMBER(rand(0,59)).':'.PERSIAN_NUMBER(rand(0,59)) }}<i
                                    class="si-time-r position-relative" style="top: -2px"></i></span>
                        </span>
        </a>
    @endfor
</div>
