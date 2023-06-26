<form class="list-row-simple collapse collapsed m-0" action="{{ route('bpms.workflow.var.save', $workflow->id) }}" method="post">
    @csrf
    <input type="hidden" name="type" value="category">
    <div class="row align-items-center">
        <div class="col-md-4 col-sm-6">
            <div class="input">
                <input type="text" name="type">
                <label>نوع</label>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="input">
                <input type="text" name="name_fa">
                <label>عنوان فارسی</label>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="input">
                <input type="text" name="name_en" class="ltr">
                <label>عنوان انگلیسی</label>
            </div>
        </div>
        <div class="col-md-6 col-sm-6">
            <div class="input textarea">
                <textarea name="validation" class="ltr" placeholder="required|fullname|numeric|in:1,2|email|mobile|string|datetime"></textarea>
                <label>نقش های اعتبار سنجی</label>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="input textarea">
                <textarea name="description" id=""></textarea>
                <label>توضیحات دسته بندی</label>
            </div>
        </div>
        <div class="col-md-3 col-5 me-auto mt-auto">
            <button class="w-100 btn-success" type="submit">افزودن</button>
        </div>
    </div>
</form>
