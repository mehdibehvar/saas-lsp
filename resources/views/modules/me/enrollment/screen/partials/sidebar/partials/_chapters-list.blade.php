<div class="list inline hoverable-list borderable d-none bg-primary-10" id="chapters">
    @for($i=0;$i<=5;$i++)
        <a class="padding-x" href="#">
            <i class="icon si-chart-bar"></i>
            <span class="truncate">{{ FAKER('lesson') }}</span>
            <span class="info">
                                    <span>{{ PERSIAN_NUMBER(rand(1,100)).'٪' }}</span>
                                    <span>{{ PERSIAN_NUMBER(rand(1,50)).' جلسه' }}</span>
                                </span>
        </a>
    @endfor
</div>
