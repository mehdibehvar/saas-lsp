<div class="list-row calendar">
    <div class="content">
        <div class="scrollable">
            <?php
                $array = array("done","deadline","");
                ?>
            <div class="date {{ $array[rand(0,2)] }}">
                <span class="title">{{ PERSIAN_NUMBER(rand(1,30)) }}</span>
                <small class="subtitle">فروردین</small>
            </div>
            <div class="list-col lg">
                <span class="title">{{ FAKER('course') }}</span>
                <small class="subtitle">{{ FAKER('career-path-en') }}</small>
            </div>
            <div class="separator si-users-r"></div>
            <div class="list-col lg">
                <span class="title">
                    @include('AppComponent::avatar-stack', ['count' => '', 'class' => '']) {{ PERSIAN_NUMBER(rand(10, 2000)) . ' مشترک' }}
                </span>
            </div>
        </div>
        <a target="_blank" href="{{ route('lms-product-edit', rand(1,100)) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
