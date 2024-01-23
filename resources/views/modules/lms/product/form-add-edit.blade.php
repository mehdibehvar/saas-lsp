@extends('layouts.base')
@php($title = $productTransformer['page_title'])
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('lms.product.list')=>'محصولات',$title])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">{{$title}}</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="{{ route('api.lms.product.save') }}"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  enctype="multipart/form-data"
            >
                @csrf
                <input type="hidden" name="api_key"
                       value="<?= generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) ?>">
                <input type="hidden" name="lms_product_id" value="{{ $productTransformer['product']['id'] }}">
                @if($productTransformer['isEdit'])
                    <input type="hidden" name="product_id" value="{{ $productTransformer['product']['id'] }}">
                @endif
                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        <div class="row flex-column">
                            <div class="row">
                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title" value="{{ $productTransformer['product']['title']  }}">
                                        <label>عنوان محصول</label>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input ltr">
                                        <input type="text" name="slug" value="{{ $productTransformer['product']['slug'] }}">
                                        <label>slug</label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label for="ms-categories">دسته بندی</label>
                                        <select class="select2" name="categories">
                                            <option></option>
                                            @foreach($productTransformer['categories'] as $category)
                                                <option
                                                    value="{{ $category->id }}"
                                                    @if(in_array($category->id, $productTransformer['productCategories'])) selected="selected" @endif> {{ $category->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>تگ ها</label>
                                        <select class="select2" name="tags[]" multiple="multiple">
                                            @foreach($productTransformer['tags'] as $tag)
                                                <option
                                                    value="{{ $tag->id }}"
                                                    @if(in_array($tag->id, $productTransformer['productTags'])) selected="selected" @endif> {{ $tag->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-6 mb-4">
                                    <div class="input-group">
                                        <label>محصول های پیش نیاز (به ترتیب)</label>
                                        <select id="select-course-list" class="select2" name="pre_reqs[]"
                                                multiple></select>
                                    </div>
                                </div>
                                @if(!$productTransformer['communities']->isEmpty())
                                    <div class="col-6 mb-4">
                                        <div class="input-group">
                                            <label>جامعه</label>
                                            <select name="community_id" class="select2">
                                                <option value="">انتخاب کنید ...</option>
                                                @foreach($productTransformer['communities'] as $community)
                                                    <option
                                                        value="{{ $community->id }}" {{ $community->id == $productTransformer['product']['community_id'] ? 'selected' : '' }}>{{ $community->name_fa . " ($community->name_en)" }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-12 mb-4">
                                    <div class="input-group">
                                        <label>محصول های هدیه</label>
                                        <select id="gift-courses" class="select2" name="gift_products[]"
                                                data-default-ids="[{{ $productTransformer['product']['gift_products_ids'] }}]"
                                                multiple></select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>بازه سنی</label>
                                        <select name="age_range" id="">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTransformer['ageRange'] as $key => $type)
                                                <option
                                                    value="{{ $key }}" {{ $key == $productTransformer['product']['age_range'] ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @if(!empty($productTransformer['productSuperTypeSetting']->toArray()))
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>سوپر تایپ محصولات آموزشی </label>
                                            <select name="supertype" id="">
                                                <option value="">هیچکدام</option>
                                                @foreach($productTransformer['productSuperTypeSetting'] as $superType)
                                                    <option
                                                        value="{{ $superType->id }}" {{ $superType->id == $productTransformer['product']['supertype'] ? 'selected' : '' }}>{{ $superType->name_fa }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($productTransformer['personas']->toArray()))
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>پرسونا</label>
                                            <select name="persona_ids[]" id="persona_ids" class="select2"
                                                    multiple="multiple">
                                                @foreach($productTransformer['personas'] as $persona)
                                                    <option
                                                        value="{{ $persona->id }}" {{ in_array($persona->id, $productTransformer['product']['persona_ids']) ? 'selected' : '' }}>{{ $persona->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>نوع پشتیبانی</label>
                                        <select name="support_type" id="">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTransformer['supportType'] as $key => $value)
                                                <option
                                                    value="{{ $key }}" {{ $key == $productTransformer['product']['support_type'] || $key == 'no-support' ? 'selected'  : ''}}>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>نوع محصول</label>
                                        <select name="type" id="">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTransformer['productTypes'] as $key => $type)
                                                <option
                                                    value="{{ $key }}" {{ $key == $productTransformer['product']['type']?->value ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>رایگان برای نقش های</label>
                                        <select name="free_access[]" class="select2" multiple="multiple">
                                            @foreach($productTransformer['careerPositions'] as $position)
                                                <option
                                                    value="{{ $position->name_en }}" {{ in_array($position?->name_en, $productTransformer['product']['free_access']) ? 'selected' : ''  }}>{{ $position->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @if($productTransformer['streaming_config']['product']['new'])
                                    @relativeInclude('partials._stream-service', ['title'=> sprintf("سرویس %s", \App\Modules\LMS\Product\Enums\ProductStreamService::nameToPersian(config('services.video_streaming.provider'))), 'icon' => ''])
                                @endif
                                @if($productTransformer['streaming_config']['product']['exists'])
                                    @relativeInclude('partials._stream-service', ['title' => sprintf("سرویس %s (فولدر: %s)", ($productTransformer['product']['stream_service'] ? \App\Modules\LMS\Product\Enums\ProductStreamService::from($productTransformer['product']['stream_service'])->toPersian() : ''), $productTransformer['product']['stream_id']), 'icon' => 'si-checkbox-circle-r'])
                                @elseif($productTransformer['streaming_config']['stream_id'])
                                    @relativeInclude('partials._stream-service', ['title' => sprintf("سرویس %s (بدون فولدر آیدی)", \App\Modules\LMS\Product\Enums\ProductStreamService::nameToPersian(config('services.video_streaming.provider'))), 'icon' => 'si-alert-triangle'])
                                    <p class="alert bg-danger"><i class="icon si-alert-triangle"></i> {{sprintf("فولدر دوره در %s ایجاد نشده است. برای ایجاد آن لطفا
                                        فرم دوره را مجدد ذخیره کنید.",
                                        \App\Modules\LMS\Product\Enums\ProductStreamService::nameToPersian(config('services.video_streaming.provider')))}}</p>
                                @elseif($productTransformer['streaming_config']['stream_service']['null'])
                                    @relativeInclude('partials._stream-service', ['title' => sprintf("سرویس %s (بدون فولدر آیدی)", \App\Modules\LMS\Product\Enums\ProductStreamService::nameToPersian(config('services.video_streaming.provider'))), 'icon' => 'si-alert-triangle'])
                                    <p class="alert bg-danger"><i class="icon si-alert-triangle"></i> {{sprintf("فولدر دوره در %s ایجاد نشده است. برای ایجاد آن لطفا
                                        فرم دوره را مجدد ذخیره کنید.",
                                        \App\Modules\LMS\Product\Enums\ProductStreamService::nameToPersian(config('services.video_streaming.provider')))}}</p>
                                @elseif($productTransformer['streaming_config']['stream_service']['false_use_streaming'])
                                    @relativeInclude('partials._stream-service', ['title' => sprintf("سرویس %s (فولدر: %s)", \App\Modules\LMS\Product\Enums\ProductStreamService::from($productTransformer['product']['stream_service'])->toPersian(), $productTransformer['product']['stream_id']), 'icon' => 'si-checkbox-circle-r'])
                                @endif


                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                <div class="col-xl-4">
                                    <label>
                                        <input class="switch" type="checkbox"
                                               name="required_interview" {{ $productTransformer['product']['required_interview'] == 1 ? 'checked' : '' }}>
                                        نیازمند مصاحبه ورودی
                                    </label>
                                </div>
                                <div class="col-xl-8">
                                    <div class="input-group">
                                        <label>مصاحبه کنندگان اختصاصی</label>
                                        <select name="interviewer_ids[]" class="select2">
                                            <option></option>
                                            @foreach($productTransformer['interviewers'] as $interviewer)
                                                <option
                                                    value="{{ $interviewer->id }}">{{ $interviewer->display_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator">
                                        زمان برگزاری و فروش
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label>تاریخ شروع</label>
                                        <input type="text" name="starts_at" class="datepicker ltr" autocomplete="off"
                                               value="{{ $productTransformer['product']['starts_at_in_format'] }}">

                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label class="d-inline">تعداد روز فروش فعال قبل از برگزاری</label>
                                        <input class="text-center" type="number" min="1" name="sale_days"
                                               value="{{ $productTransformer['product']['sale_days'] }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label for="cycle_days">چرخه زمانی فروش</label>
                                        <select id="cycle_days" name="cycle_days">
                                            @foreach($productTransformer['productCycleDays'] as $key => $name)
                                                <option
                                                    value="{{ $key }}" {{ $key == $productTransformer['product']['cycle_days'] ? 'selected' : '' }}> {{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>مدت زمان <span class="d-none d-sm-inline">پیشنهادی برای</span>
                                            یادگیری</label>
                                        <select name="estimated_time">
                                            <option>انتخاب کنید</option>
                                            @foreach($productTransformer['estimatedTime'] as $key => $value)
                                                <option
                                                    value="{{ $key }}" {{ $productTransformer['product']['estimated_time'] == $key ? 'selected' :'' }}>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="line-separator">
                                اطلاعات مدرس
                            </div>
                            <div class="row align-items-center mt-3 mt-sm-0">
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <label for="teacher_id">مدرس اصلی </label>
                                        <select name="teacher_id" id="teacher_id">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTransformer['teachers'] as $teacher)
                                                <option
                                                    value="{{ $teacher->user_id }}" {{ ($teacher->user_id == ($productTransformer['product']['teachers']['main_teacher']['id'] ?? null)) ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <div class="input-group">
                                        <label for="teacher_share">
                                            <span class="d-none d-sm-flex">درصد</span>
                                            <span class="d-sm-none">٪</span>
                                        </label>
                                        <input type="number" name="teacher_share" id="teacher_share" class="text-center ltr" placeholder="سهم"
                                               value="{{ $productTransformer['product']['teachers']['main_teacher']['share'] ?? null }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-sm-3 col-2">
                                    <div class="input-group">
                                        <label for="teacher_type">مدرس یا منتور</label>
                                        <select name="teacher_type" id="teacher_type">
                                            @foreach(\App\Modules\LMS\Faculty\Enums\FacultyType::cases() as $case)
                                                <option value="{{ $case->value }}"
                                                        {{ ($productTransformer['product']['teachers']['main_teacher']['type'] ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-2">
                                    <div class="input-group">
                                        <label for="teacher_level">سطح</label>
                                        <select name="teacher_level" id="teacher_level">
                                            @foreach(\App\Modules\LMS\Faculty\Enums\FacultyLevel::cases() as $case)
                                                <option value="{{ $case->value }}"
                                                        {{ ($productTransformer['product']['teachers']['main_teacher']['level'] ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row align-items-center mt-3 mt-sm-0">
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <label for="teacher2_id">مدرس دوم </label>
                                        <select name="teacher2_id" id="teacher2_id">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTransformer['teachers'] as $teacher)
                                                <option
                                                    value="{{ $teacher->user_id }}" {{ ($teacher->user_id == ($productTransformer['product']['teachers']['second_teacher']['id'] ?? null)) ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <div class="input-group">
                                        <label for="teacher2_share">
                                            <span class="d-none d-sm-flex">درصد</span>
                                            <span class="d-sm-none">٪</span>
                                        </label>
                                        <input type="number" name="teacher2_share" id="teacher2_share" class="text-center ltr" placeholder="سهم"
                                               value="{{ $productTransformer['product']['teachers']['second_teacher']['share'] ?? null }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-sm-3 col-2">
                                    <div class="input-group">
                                        <label for="teacher2_type">مدرس یا منتور</label>
                                        <select name="teacher2_type" id="teacher2_type">
                                            @foreach(\App\Modules\LMS\Faculty\Enums\FacultyType::cases() as $case)
                                                <option value="{{ $case->value }}"
                                                        {{ ($productTransformer['product']['teachers']['second_teacher']['type'] ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-2">
                                    <div class="input-group">
                                        <label for="teacher2_level">سطح</label>
                                        <select name="teacher2_level" id="teacher2_level">
                                            @foreach(\App\Modules\LMS\Faculty\Enums\FacultyLevel::cases() as $case)
                                                <option value="{{ $case->value }}"
                                                        {{ ($productTransformer['product']['teachers']['second_teacher']['level'] ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row align-items-center mt-3 mt-sm-0">
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <label for="teacher3_id">مدرس سوم </label>
                                        <select name="teacher3_id" id="teacher3_id">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTransformer['teachers'] as $teacher)
                                                <option
                                                    value="{{ $teacher->user_id }}" {{ ($teacher->user_id == ($productTransformer['product']['teachers']['third_teacher']['id'] ?? null)) ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-3">
                                    <div class="input-group">
                                        <label for="teacher3_share">
                                            <span class="d-none d-sm-flex">درصد</span>
                                            <span class="d-sm-none">٪</span>
                                        </label>
                                        <input type="number" name="teacher3_share" id="teacher3_share" class="text-center ltr" placeholder="سهم"
                                               value="{{ $productTransformer['product']['teachers']['third_teacher']['share'] ?? null }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-sm-3 col-2">
                                    <div class="input-group">
                                        <label for="teacher3_type">مدرس یا منتور</label>
                                        <select name="teacher3_type" id="teacher3_type">
                                            @foreach(\App\Modules\LMS\Faculty\Enums\FacultyType::cases() as $case)
                                                <option value="{{ $case->value }}"
                                                        {{ ($productTransformer['product']['teachers']['third_teacher']['type'] ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3 col-2">
                                    <div class="input-group">
                                        <label for="teacher3_level">سطح</label>
                                        <select name="teacher3_level" id="teacher3_level">
                                            @foreach(\App\Modules\LMS\Faculty\Enums\FacultyLevel::cases() as $case)
                                                <option value="{{ $case->value }}"
                                                        {{ ($productTransformer['product']['teachers']['third_teacher']['level'] ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="line-separator">
                            قیمت و مدل پرداخت
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <label for="price_model">مدل پرداخت</label>
                                    <select name="price_model" id="price_model">
                                        <option value="0">یکبار پرداخت</option>
                                        <option value="1">اشتراک ماهانه</option>
                                        <option value="12">اشتراک سالانه</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-4">
                                <div class="input-group">
                                    <label class="min-w-fit">قیمت به تومان</label>
                                    <input class="ltr" type="number" name="price" id="price"
                                           placeholder="مثلا: 2500000" autocomplete="off"
                                           value="{{  $productTransformer['product']['price'] }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="line-separator">
                                وضعیت محصول
                            </div>
                        </div>
                        <div class="mt-4 row">
                            <div class="col-xl-4 col-md-4">
                                <div class="input-group">
                                    <label class="min-w-fit">وضعیت محصول</label>
                                    <select name="status" id="">
                                        @foreach($productTransformer['productStatuses'] as $key => $value)
                                            <option
                                                value="{{ $key }}" {{ $key == $productTransformer['product']['status']?->value  ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-sm-6">
                                <label>
                                    <input class="switch" type="checkbox" name="is_on_sale"
                                           id="is_on_sale" {{ $productTransformer['product']['is_on_sale'] == 1 ? 'checked' : '' }}>
                                    فعال بودن وضعیت فروش
                                </label>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn-primary px-5 w-100 w-sm-fit">ذخیره و ارسال</button>
                            </div>
                        </div>
                        <div class="ajax-response mt-4"></div>
                    </div>
                </div>

            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    <script type="module">
        $(document).ready(function () {
            $('#gift-courses').select2({
                ajax: {
                    url: '<?= route('api.lms.product.search') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                            with_chapter: true,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            return {
                                id: item.id + "-" + item.item_type,
                                text: item.title,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('#select-course-list').select2({
                ajax: {
                    url: '<?= route('api.lms.product.search') ?>',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                            with_chapter: true,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.title,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection
