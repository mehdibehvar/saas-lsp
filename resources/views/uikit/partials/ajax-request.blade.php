<section class="no-header">
    <div class="content padding-x">
        <div class="ltr d-flex align-items-center">
            <span class="d-inline-block">Ajax request</span>
            <!-- action: [replace, refresh]-->
            <a href="#" class="btn btn-primary sm ms-auto" data-jsc="ajax-request"
               data-after-success="replace" data-target="#request-content"
               data-ajax='{"route": "{{ safe_route('uikit.response') }}"}'>Run</a>
        </div>
        <div id="request-content">
            <div class="screen-alert">
                <i class="si-plug-slash-r icon"></i>
                <h1 class="title">۴۰۴</h1>
                <p class="text">صفحه مورد نظر یافت نشد</p>
            </div>
        </div>
    </div>
</section>
