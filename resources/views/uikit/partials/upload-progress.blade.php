<section class="">
    <div class="header p-0 card-info sticky-header">
        <div class="item">
            <div class="text">
                <span class="title">مگو و مشنو</span>
            </div>
        </div>
        <div class="item py-0 me-auto search-box-parent sm">
            @include('Component::search-box', ['parent_class' => '','input_class' => 'start'])
        </div>
    </div>

    <div class="content">
        <form id="dadsadadsadas" method="post" action="response.php" data-jsc="ajax-form"
              class="list-row-simple collapse collapsed pb-3"
              data-after-success="refresh" enctype="multipart/form-data"
              novalidate="novalidate">
            <input type="hidden" name="api_key" value="<?= generateStorageJWTToken(1) ?>">
            <div class="row align-items-center">
                <div class="col-lg-5 col-md-5 col-6">
                    <div class="input">
                        <input type="text" name="title" value="">
                        <label>عنوان</label>
                    </div>
                </div>
                <div class="col-lg-5 col-md-5 col-6">
                    <label class="btn w-100 position-relative">
                        <i class="si-paperclip-r"></i> پیوست
                        <input type="file" name="file" class="d-none">
                    </label>
                </div>
                <div class="col-lg-2 col-md-2 col-6">
                    <button class="w-100 btn-success" type="submit">شروع آپلود</button>
                </div>
            </div>
        </form>
    </div>
</section>
