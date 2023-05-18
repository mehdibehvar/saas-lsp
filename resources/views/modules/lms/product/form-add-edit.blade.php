@extends('layouts.base')
@section('title', 'افزودن محصول')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-box"></i>
                    <div class="text">
                        <span class="title">افزودن محصول</span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="{{ route('api.lms.product.save') }}"
                  data-jsc="ajax-form"
                  data-after-success="refresh"
                  enctype="multipart/form-data"
            >
                @csrf
                <input type="hidden" name="backurl" value="{{ route('lms.product.list') }}">
                <input type="hidden" name="api_key"
                       value="<?= generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) ?>">
                <input type="hidden" name="lms_product_id" value="{{ $product?->id }}">
                @if($isEdit)
                    <input type="hidden" name="product_id" value="{{ $product?->id }}">
                @endif
                <div class="row justify-content-center">
                    <div class="col-lg-10 padding-y">
                        <div class="row flex-column">
                            <div class="row align-items-center">
                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="title" value="{{ $product->title ?? ''  }}">
                                        <label>عنوان محصول</label>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input ltr">
                                        <input type="text" name="slug" value="{{ $product->slug ?? '' }}">
                                        <label>slug</label>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label for="ms-categories">دسته بندی</label>
                                        <select id="ms-categories" name="categories">
                                            @foreach($categories as $category)
                                                <option
                                                    value="{{ $category->id }}"
                                                    @if(in_array($category->id, $productCategories)) selected="selected" @endif> {{ $category->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label for="ms-tags">تگ ها</label>
                                        <select id="ms-tags" name="tags">
                                            @foreach($tags as $tag)
                                                <option
                                                    value="{{ $tag->id }}"
                                                    @if(in_array($tag->id, $productTags)) selected="selected" @endif> {{ $tag->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 mb-4">
                                    <div class="input-group">
                                        <label>محصول های پیش نیاز (به ترتیب)</label>
                                        <select id="ms-courses" class="select2" name="pre_reqs"></select>
                                    </div>
                                </div>
                                <div class="col-12 mb-4">
                                    <div class="input-group">
                                        <label>محصول های هدیه</label>
                                        <select id="gift-courses" class="select2" name="gift_products[]"
                                                data-default-ids="[<?= implode(', ', $product->gift_products_ids) ?>]"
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
                                            @foreach($ageRange as $key => $type)
                                                <option
                                                    value="{{ $key }}" {{ $key == $product->age_range ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @if(!empty($productSuperTypeSetting->toArray()))
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>سوپر تایپ محصولات آموزشی </label>
                                            <select name="supertype" id="">
                                                <option value="">هیچکدام</option>
                                                @foreach($productSuperTypeSetting as $superType)
                                                    <option
                                                        value="{{ $superType->id }}" {{ $superType->id == $product->supertype ? 'selected' : '' }}>{{ $superType->name_fa }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($personas->toArray()))
                                    <div class="col-xl-6">
                                        <div class="input-group">
                                            <label>پرسونا</label>
                                            <select name="persona_ids[]" id="persona_ids">
                                                @foreach($personas as $persona)
                                                    <option
                                                        value="{{ $persona->id }}" {{ in_array($persona->id, $product->persona_ids ?? []) ? 'selected' : '' }}>{{ $persona->name }}</option>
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
                                            @foreach($supportType as $key => $value)
                                                <option
                                                    value="{{ $key }}" {{ $key == $product->support_type ? 'selected'  : ''}}>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>نوع محصول</label>
                                        <select name="type" id="">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productTypes as $key => $type)
                                                <option
                                                    value="{{ $key }}" {{ $key == $product->type?->value ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>رایگان برای نقش های</label>
                                        <select name="free_access[]" id="free_access">
                                            @foreach($careerPositions as $position)
                                                <option
                                                    value="{{ $position->name_en }}" {{ in_array($position?->name_en, $product->free_access  ?? []) ? 'selected' : ''  }}>{{ $position->name_fa }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>سرویس ذخیره سازی و پخش ویدیو</label>
                                        <select name="stream_service" id="">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($productStreamService as $key => $value)
                                                <option
                                                    value="{{ $key }}" {{ $key == $product->stream_service ? 'selected' : '' }}>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <div class="input">
                                        <input type="text" name="stream_id" value="{{ $product->stream_id ?? ''  }}">
                                        <label>آیدی فولدر یا محصول در سرویس استریمینگ</label>
                                    </div>
                                </div>

                                <div class="col-xl-6">
                                    <label>
                                        <input class="switch" type="checkbox"
                                               name="is_downloadable" {{ $product->is_downloadable == 1 ? 'checked' : '' }}>
                                        اجازه دانلود محتوا داده شود
                                    </label>
                                </div>
                                <div class="col-12">
                                    <div class="line-separator first empty"></div>
                                </div>
                                <div class="col-xl-4">
                                    <label>
                                        <input class="switch" type="checkbox"
                                               name="required_interview" {{ $product->required_interview == 1 ? 'checked' : '' }}>
                                        نیازمند مصاحبه ورودی
                                    </label>
                                </div>
                                <div class="col-xl-8">
                                    <div class="input-group">
                                        <label>مصاحبه کنندگان اختصاصی</label>
                                        <select name="interviewer_ids[]" id="interviewer_ids">
                                            {{--                                            <option value="">انتخاب کنید ...</option>--}}
                                            @foreach($interviewers as $interviewer)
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
                                               value="{{ $product->starts_at?->format('Y-m-d') ?? '' }}">

                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label class="d-inline">تعداد روز فروش فعال قبل از برگزاری</label>
                                        <input class="text-center" type="number" min="1" name="sale_days"
                                               value="{{ $product->sale_days ?? 14 }}" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input-group">
                                        <label for="cycle_days">چرخه زمانی فروش</label>
                                        <select id="cycle_days" name="cycle_days">
                                            @foreach($productCycleDays as $key => $name)
                                                <option
                                                    value="{{ $key }}" {{ $key == $product->cycle_days ? 'selected' : '' }}> {{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="input-group">
                                        <label>مدت زمان <span class="d-none d-sm-inline">پیشهادی برای</span>
                                            یادگیری</label>
                                        <select name="estimated_time">
                                            <option>انتخاب کنید</option>
                                            @foreach($estimatedTime as $key => $value)
                                                <option
                                                    value="{{ $key }}" {{ $product?->estimated_time == $key ? 'selected' :'' }}>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="line-separator">
                                اطلاعات مدرس
                            </div>
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="teacher_id">مدرس اصلی </label>
                                        <select name="teacher_id" id="teacher_id">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($teachers as $teacher)
                                                <option
                                                    value="{{ $teacher->id }}" {{ ($teacher->id == ($product->teachers_id[0] ?? '')) ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-sm-2 col-3">
                                    <input type="number" name="teacher_share" class="text-center ltr" placeholder="سهم"
                                           value="{{ ($product->teachers_share[0] ?? '') }}" autocomplete="off">
                                </div>
                                <div class="col-sm-2 col-1">
                                    <label>
                                        <span class="d-none d-sm-flex">درصد</span>
                                        <span class="d-sm-none">٪</span>
                                    </label>
                                </div>
                            </div>
                            <div class="row align-items-center mt-3 mt-sm-0">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="teacher2_id">مدرس دوم </label>
                                        <select name="teacher2_id" id="teacher2_id">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($teachers as $teacher)
                                                <option
                                                    value="{{ $teacher->id }}" {{ ($teacher->id == ($product->teachers_id[1] ?? '')) ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-sm-2 col-3">
                                    <input type="number" name="teacher2_share" class="ltr text-center" placeholder="سهم"
                                           value="{{ ($product->teachers_share[1] ?? '') }}" autocomplete="off"></div>
                                <div class="col-sm-2 col-1">
                                    <label>
                                        <span class="d-none d-sm-flex">درصد</span>
                                        <span class="d-sm-none">٪</span>
                                    </label>
                                </div>
                            </div>
                            <div class="row align-items-center mt-3 mt-sm-0">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <label for="teacher3_id">مدرس سوم </label>
                                        <select name="teacher3_id" id="teacher3_id">
                                            <option value="">انتخاب کنید ...</option>
                                            @foreach($teachers as $teacher)
                                                <option
                                                    value="{{ $teacher->id }}" {{ ($teacher->id == ($product->teachers_id[2] ?? '')) ? 'selected' : '' }}>{{ $teacher->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-xl-2 col-sm-2 col-3">
                                    <input type="number" name="teacher3_share" class="ltr text-center" placeholder="سهم"
                                           value="{{ ($product->teachers_share[2] ?? '') }}" autocomplete="off">
                                </div>
                                <div class="col-sm-2 col-1">
                                    <label>
                                        <span class="d-none d-sm-flex">درصد</span>
                                        <span class="d-sm-none">٪</span>
                                    </label>
                                </div>
                            </div>

                        </div>

                        <div class="line-separator">
                            قیمت و مدل پرداخت
                        </div>

                        <div class="row align-items-center">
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
                                           value="{{  $product->price ?? '' }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="line-separator">
                                وضعیت محصول
                            </div>
                        </div>
                        <div class="mt-4 row align-items-center">
                            <div class="col-xl-4 col-md-4">
                                <div class="input-group">
                                    <label class="min-w-fit">وضعیت محصول</label>
                                    <select name="status" id="">
                                        @foreach($productStatuses as $key => $value)
                                            <option
                                                value="{{ $key }}" {{ $key == $product->status  ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-4 col-sm-6">
                                <label>
                                    <input class="switch" type="checkbox" name="is_on_sale"
                                           id="is_on_sale" {{ $product->is_on_sale == 1 ? 'checked' : '' }}>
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
    @include('Script::magic-suggest')
    @include('Script::date-picker')
    @include('Script::select2')

    <script>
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
                                default_ids: [<?= implode(',', $product->gift_products_ids ?? []) ?>]
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            {{--$('#ms-courses').select2({--}}
            {{--    ajax: {--}}
            {{--        url: '<?= route('api.lms.product.search') ?>',--}}
            {{--        dataType: 'json',--}}
            {{--        data: function (params) {--}}
            {{--            return {--}}
            {{--                s: params.term,--}}
            {{--                with_chapter: true,--}}
            {{--            };--}}
            {{--        },--}}
            {{--        processResults: function (data) {--}}
            {{--            let results = data.data.map(item => {--}}
            {{--                return {--}}
            {{--                    id: item.id,--}}
            {{--                    text: item.title,--}}
            {{--                };--}}
            {{--            });--}}
            {{--            return {--}}
            {{--                results: results,--}}
            {{--            };--}}
            {{--        }--}}
            {{--    }--}}
            {{--});--}}
        });
    </script>

    <script>
        $('#ms-courses').magicSuggest({
            placeholder: 'تایپ کنید ...',
            data: window.location.origin + '/app/api/teachers',
            allowFreeEntries: false,
            maxSelection: 1,
        });

        $('#interviewer_ids').magicSuggest({
            placeholder: 'تایپ کنید ...',
            // data: window.location.origin + '/app/api/teachers',
            allowFreeEntries: false,
            // maxSelection: 1,
            method: 'get',
            {{--value:<?= json_encode(isset($product)?["{$product->teacher_id}"]:[]) ?>--}}
        });

        $('#free_access').magicSuggest({
            placeholder: 'تایپ کنید ...',
            // data: window.location.origin + '/app/api/teachers',
            allowFreeEntries: false,
            // maxSelection: 1,
            method: 'get',
            {{--value:<?= json_encode(isset($product)?["{$product->teacher_id}"]:[]) ?>--}}
        });

        $('#ms-interviewers').magicSuggest({
            placeholder: 'تایپ کنید ...',
            data: window.location.origin + '/app/api/users',
            allowFreeEntries: false,
            method: 'get',
        });


        $('#ms-categories').magicSuggest({
            placeholder: 'تایپ کنید ...',
            data: window.location.origin + '/app/api/categories',
            allowFreeEntries: false,
            maxSelection: 1,
            method: 'get',
            {{--value:<?= json_encode(isset($product)?["{$product->category_id}"]:[]) ?>--}}
        });

        $('#ms-tags').magicSuggest({
            placeholder: 'تایپ کنید ...',
            data: window.location.origin + '/app/api/tags',
            allowFreeEntries: false,
            maxSelection: 10,
            method: 'get',
            {{--value:<?= json_encode(isset($product)?$product->tags:[]) ?>,--}}
        });

        $('#persona_ids').magicSuggest({
            placeholder: 'تایپ کنید ...',
            data: window.location.origin + '/app/api/tags',
            allowFreeEntries: false,
            maxSelection: 10,
            method: 'get',
            {{--value:<?= json_encode(isset($product)?$product->tags:[]) ?>,--}}
        });
    </script>
@endsection
