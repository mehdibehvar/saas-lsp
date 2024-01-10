<section class="collapse collapsed">
    <div class="header pt-2">
        <span class="title">باز شود دیده شود!!!</span>
        <button class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></button>
    </div>
    <div class="content collapse-content">
        <form class="content ajax-form" enctype="multipart/form-data" method="post" id="persona-form"
              data-after-success="refresh"
              action="http://7learn.localhost/app/core/persona/9/edit"
              novalidate="novalidate">
            <input type="hidden" name="_token" value="MTLIdUNHks2rajOq7lOdfodJC4OIM9gibIoJV0lN">
            <input type="hidden" name="backurl" value="http://7learn.localhost/app/core/persona/list">

            <div class="row padding-x pt-lg-5 justify-content-center">
                <div class="col-xl-7 col-lg-9">
                    <div class="row mt-2 mb-3 align-items-center">
                        <div class="col-12">
                            <div class="input not_empty focus">
                                <input type="text" name="name" value="Ali">
                                <label>عنوان پرسونا</label>
                            </div>
                        </div>
                        <input type="hidden" name="api_key"
                               value="eyJ0eXBlIjoiSldUIiwiYWxnIjoiU0hBMjU2In0.eyJpZCI6bnVsbCwiZXhwIjoxNjcyMDAwMzY0fQ.HoXAARZusFhnqQ-5L7oPHXdK57zJ90fKGb3LXmq7jd4">
                        <input type="hidden" name="entity_type" value="core_personas">
                        <input type="hidden" name="entity_id" value="9">
                        <div class="col-12">
                            <div class="input-group">
                                <label><img style="height:60%"
                                            src="http://uploader.localhost/s/2022/12/persona9/photo-2018-12-25-02-38-44-4qs7.jpg"
                                            alt="Ali"></label>
                                <label class="btn primary full position-relative"
                                       for="file-image">
                                    <i class="si-user-circle"></i>انتخاب تصویر پروفایل <span
                                        class="d-none d-sm-inline-flex"> پرسونا</span>
                                    <input type="file" name="image" id="file-image"
                                           class="d-none">
                                </label>
                            </div>
                        </div>
                        <div class="col-12 mt-xxl-4">
                                            <textarea name="description"
                                                      placeholder=" در حداکثر صد کلمه شخصیت این پرسونا را تعریف کنید">test</textarea>
                        </div>
                        <div class="col-sm-8">
                            <label>
                                <input class="switch" type="checkbox" name="is_active">
                                وضعیت فعال
                            </label>
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn-primary w-100">ایجاد پرسونا
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
