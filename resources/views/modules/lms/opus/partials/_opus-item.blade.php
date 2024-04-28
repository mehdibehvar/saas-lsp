<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <x-user-info :user="$opus->user"></x-user-info>
                <div class="separator"></div>
                <div class="list-col">
                    <small class="title">{{ $opus->title }}</small>
                    <small class="subtitle">{{ $opus->product->title }}</small>
                </div>
            </div>
            <label class="ms-4 d-none d-sm-flex" data-tooltip="اثر برجسته">
                <form action="{{ safe_route('lms.product.api.admin.v3.opus.toggle-featured', $opus->id)}}"
                      data-jsc="ajax-form-onChange" method="post">
                    @method('patch')
                    @csrf
                    <input type="checkbox" class="switch success" name="is_featured"
                           @if($opus->is_featured == 1) checked @endif>
                </form>
            </label>
            <span class="row-icon btn-circle sm si-edit-3 d-none d-md-flex"
                  data-jsc="footer.collapse-content" data-tooltip="ویرایش"></span>
            <span class="dropdown left rtl border-radius-50 d-block">
            <button class="row-icon btn-circle sm si-copy-r"></button>
            <div class="menu xl p-2 gap-2">
                @relativeInclude('._opus-copy-btns',['opus' => $opus])
            </div>
        </span>
        </div>
        <div class="footer collapse-content">
            <div class="card-inline row justify-content-between align-items-start">
                <div class="col-xl-5 col-lg-4">
                    <span class="card-title">توضیحات :</span>
                    <p class="card-text">{{$opus->description}}</p>
                </div>
                <form action="{{ safe_route('lms.product.api.admin.v3.opus.update', $opus->id) }}" method="post"
                      class="col-xl-6 col-lg-7 mt-3 mt-lg-0" data-jsc="ajax-form">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-12">
                            <label>
                                <input type="hidden" name="status" value="0" />
                                <input class="switch" type="checkbox"
                                       value="1"
                                       name="status" {{ isset($opus) && $opus->status->value ? 'checked' : '' }}>
                                بررسی شده
                            </label>
                        </div>
                        <div class="col-8">
                            <div class="input-group">
                                <label for="min_cart_price">نمره</label>
                                <input type="number" min="0" max="10" name="score" value="{{ $opus->score ?? 0 }}">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-3 me-auto">
                            <button class="btn-primary w-100">ذخیره</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
