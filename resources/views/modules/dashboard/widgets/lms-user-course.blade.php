<section>
    <div class="header card-info p-0">
        <div class="item active">
            <span class="title">دوره های من</span>
        </div>
    </div>
    <div class="padding">
        <div class="row align-items-stretch">
            @foreach($enrollments as $enrollment)
                <div class="col-xl-4 col-sm-6">
                    @include('modules._partials._enrollment-item-with-thumbnail')
                </div>
            @endforeach
            <div class="col-xxl-4">
                <a href="{{ safe_route('me.enrollment.list') }}" class="card-add-section secondary flex-xxl-column justify-content-center">
                    <i class="si-playlist-play"></i>
                    <span class="title fa-number">مشاهده همه</span>
                </a>
            </div>
        </div>
    </div>
</section>
