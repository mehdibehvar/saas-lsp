<a href="{{ route('support.topic.screen', rand(1,100)) }}" class="list-row">
    <div class="content">
        <!--                        <div class="status bg-danger-70"></div>-->
        <div class="scrollable">
            <div class="info {{ rand(0,1) == 1 ? 'resolved' : '' }}">
                <span class="title">{{ PERSIAN_NUMBER(rand(1,7)) }}</span>
                <span class="subtitle">پاسخ</span>
            </div>
            <div class="list-col full">
                <span class="title md">{{ FAKER('question') }}</span>
                <small class="subtitle">
                    <img class="avatar sm d-none d-sm-inline" title="{{ FAKER('full_name') }}"
                         src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}">
                    {{ FAKER('course') }}
                </small>
            </div>
        </div>
        <span class="subtitle d-none d-lg-flex" title="{{ 'آخرین پاسخ توسط '.FAKER('full_name') }}">
                                    {{ FAKER('date') }}<img class="avatar sm left"
                                                            src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}">
                                </span>
    </div>
</a>
