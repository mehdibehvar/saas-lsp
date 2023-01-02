{{--special classes: sl-replay verified--}}
<div class="replay timeline">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content">{!! $reply->content !!}</div>
    <div class="row justify-content-between align-items-end">
        <div class="col-xl-7 col-lg-6 col-sm-6 d-inline-flex align-items-center vote-box">
            @relativeInclude('_single-votes', ['entity' => $reply])
        </div>
        <div class="col-lg-4 col-sm-5 col-7 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-user bg-secondary-70" title="مدرس دوره"></i>
                </div>
                <div class="text">
                    <span class="title">{{ $reply->replier->display_name }}</span>
                    <span class="subtitle">{{ $reply->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{--<div class="replay timeline sl-replay">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content"><p>درود</p><p>سوال بسیار سختی پرسیدید :))) و بنده تابحال روی این مورد که border در هر دوطرف اعمال بشه دقتی نداشتم، چند مورد رو تست میکنم و اگر جواب داد باهاتون درمیون میذارم.</p><p>اما به طور کلی خاصیت border به این صورت هست که به درون اضافه میشه و برای اینکه از خارج اعمال بشه باید از <a href="https://www.w3schools.com/css/css_outline.asp" target="_blank" style="color: rgb(0, 123, 236);">outline</a> استفاده کنید.</p></div>
    <div class="row justify-content-between align-items-end">
        <div class="col-lg-7">
            <div class="alert bg-success flex-wrap flex-sm-nowrap">
                <i class="icon si-question d-none d-sm-inline"></i>
                این پاسخ مشکلت رو حل کرد ؟
                <button class="sm action-start w-100 w-sm-fit">بله</button>
            </div>
        </div>
        <div class="col-lg-4 col-sm-5 col-7 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-user" title="منتور دوره"></i>
                </div>
                <div class="text">
                    <span class="title"><?=FAKER('full_name') ?></span>
                    <span class="subtitle">۲ روز پیش</span>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="replay timeline sl-replay verified">
    <div class="header">
        <div class="actions">
            <a href="#" class="btn-circle sm si-edit-3-r"></a>
            <a href="#" class="btn-circle sm si-cross-r"></a>
        </div>
    </div>
    <div class="content"><p>خواهش میکنم</p><p>خیر برخلاف چیزی که بنظر میرسه از پراپرتیهاش نیست: <a href="https://stackoverflow.com/questions/44664935/which-part-of-the-box-model-does-the-outline-property-belong-to#:~:text=The%20outline%20property%20is%20not%20part%20of%20the%20CSS%20Box%20Model." target="_blank">توضیحات بیشتر درخصوص outline &amp; boxmodel</a></p></div>
    <div class="row justify-content-between align-items-end">
        <div class="col-lg-7"></div>
        <div class="col-lg-4 col-sm-5 col-7 me-auto">
            <div class="badge-info">
                <div class="avatar">
                    <img class="avatar" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                    <i class="si-user bg-success" title="TA دوره"></i>
                </div>
                <div class="text">
                    <span class="title"><?=FAKER('full_name') ?></span>
                    <span class="subtitle">۲ روز پیش</span>
                </div>
            </div>
        </div>
    </div>
</div>--}}
