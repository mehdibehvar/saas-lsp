<form class="modal sm" id="import" action="{{ route('accounting.account.import') }}" enctype="multipart/form-data" method="POST">
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-user-plus"></i>
            فعالسازی دوره هدیه <span class="d-none d-sm-inline position-relative end-neg-8">برای دانشجویان قبلی</span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <label class="btn w-100 full position-relative" for="attachment">
                <i class="si-paperclip-r"></i>اطلاعات شما
                <input type="file" name="json-file" id="attachment" class="d-none">
            </label>
        </div>
        <div class="col-12">
            <div class="text-warning">دقت داشته باشید با ایمپورت اطلاعات، اطلاعات شما جایگزین اطلاعات فعلی در بخش درختواره حساب ها خواهد شد.</div>
            <div class="ajax-response"></div>
        </div>
        <div class="footer m-0">
            <button class="btn-primary w-100">ایمپورت</button>
        </div>
    </div>
</form>
