<div class="tab-content">
    <div class="padding-x">
        @isset($workflow)
            <form action="{{ route('bpms.workflow.variables', $workflow->id) }}" method="post">
                @csrf

                <div class="row">
                    <div class="col-md-4 col-sm-6">
                        <div class="input-group">
                            <label>نوع</label>
                            <select name="type">
                                @foreach(\App\Core\BPMS\Enums\WorkflowVariablesType::cases() as $case)
                                    <option value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="input-group">
                            <label>عنوان فارسی</label>
                            <input type="text" name="name_fa">
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="input-group">
                            <label>عنوان انگلیسی</label>
                            <input type="text" name="name_en" class="ltr">
                        </div>
                    </div>

                    <div class="col-md-6 col-12">
                        <p>اعتبار سنجی</p>
                        <div class="textarea">
                            <textarea name="validation" rows="2" class="ltr"></textarea>
                        </div>
                        <div class="fs-12 text-warning">required|fullname|numeric|in:1,2|email|mobile|string|datetime</div>
                    </div>

                    <div class="col-md-6 col-12">
                        <p>توضیحات دسته بندی</p>
                        <div class="textarea">
                            <textarea name="description" rows="2" id=""></textarea>
                        </div>
                    </div>

                    <div class="col-12 d-flex">
                        <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                    </div>
                </div>
            </form>
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endif
    </div>
</div>
