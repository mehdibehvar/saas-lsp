@extends('app.default.layout.base')
@section('title', 'ویرایش مقاله')
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <form action="{{ route('cms.post.partial.update', $post->id) }}" method="post" data-jsc="ajax-form">
                @csrf
                <input type="hidden" name="id" value="{{ $post->id }}">
                <div class="row d-lg-none">
                    <div class="col-12 d-flex align-items-center">
                        <button class="btn-success sm me-2">
                            <i class="si-check-circle d-none d-sm-inline-flex"></i>
                            ذخیره
                        </button>
                        <button class="btn-circle sm si-filter-2 me-2 filter-btn drawer-section-btn"></button>
                    </div>
                </div>
                <section>
                    <div class="header padding-bottom flex-wrap">
                    <span class="title w-100 w-sm-fit">
                        <i class="icon si-edit-3"></i>
                        ویرایش محتوا</span>
                        <div class="me-auto mt-2 mt-sm-0 d-none d-lg-inline-flex">
                            <select name="status">
                                @foreach(\App\Modules\CMS\Enums\PostStatus::cases() as $postStatus)
                                    <option value="{{ $postStatus->value }}"
                                            @if($postStatus->value == $post->status) selected="selected" @endif>{{ $postStatus->toPersian() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn-success me-2 mt-2 mt-sm-0 d-none d-lg-inline-flex">
                            <i class="si-diskette"></i>
                            ذخیره
                        </button>
                    </div>
                    <div class="content padding-x">
                        <div class="row g-2 align-items-center">
                            <div class="col-12">
                                <div class="input-group">
                                    <label>عنوان</label>
                                    <input type="text" name="title" placeholder="عنوان را اینجا بنویسید..."
                                           value="{{ $post->title }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <input class="ltr" type="text" name="slug" placeholder="type..."
                                           value="{{ $post->slug }}">
                                    <label class="ltr">slug</label>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                {{--                            <div class="editor" name="content" style="min-height: 650px"></div>--}}
                                <textarea name="content" id="" cols="30" rows="10"
                                          style="min-height: 650px">{{ $post->content }}</textarea>
                            </div>
                        </div>
                    </div>
                </section>
            </form>
            <section style="margin-bottom: calc(var(--gutter) * 15)" data-jsc="tabs">
                <div class="header p-0 card-info ">
                    <a class="item active">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">سئو</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">مقالات مرتبط</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-chart-bar"></i>
                        <div class="text">
                            <span class="title">مدیای اختصاصی</span>
                        </div>
                    </a>
                </div>
                <div class="content padding-x tab-content active" data-jsc="tabs">
                    <div class="header pt-2">
                        <a class="item btn-outline-primary active mb-1"><i class="si-gear-2"></i> عمومی</a>
                        <a class="item btn-outline-primary mb-1"><i class="si-star"></i>اپن‌گراف</a>
                        <a class="item btn-outline-primary mb-1"><i class="si-briefcase"></i> اسکیما</a>
                    </div>
                    <form action="{{route('core.seo.create')}}" method="post"
                          data-jsc="ajax-form">
                        @csrf
                        <input type="hidden" name="et" value="post">
                        <input type="hidden" name="ei" value="{{ $post->id }}">
                        {{--عمومی--}}
                        <div class="tab-content padding-top active">
                            <div class="line-separator first">تگ‌های متا</div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group">
                                        <label>عنوان سئو</label>
                                        <input type="text" name="seo[title]" value="{{ $post->seo['title'] ?? '' }}">
                                    </div>
                                </div>
                                <span class="t-subtitle align-items-start px-0">این چیزی است که وقتی این نوشته در نتایج جستجو نشان داده می شود، در خط اول ظاهر می شود.</span>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="input textarea">
                                    <textarea name="seo[description]">{{ $post->seo['description'] ?? '' }}</textarea>
                                    <label>توضیحات سئو</label>
                                </div>
                                <span class="t-subtitle align-items-start px-0">این همان توضیحی است که هنگام نمایش در نتایج جستجو دیده می شود.</span>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group">
                                        <label>کلمه کلیدی اصلی</label>
                                        <input type="text" name="seo[focus_keyword]"
                                               value="{{ $post->seo['focus_keyword'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group">
                                        <label>کیووردهای سئو</label>
                                        <select id="ms-seo-keyboards" name="seo[keywords][]">
                                            @foreach($post->seo['keywords'] ?? [] as $keyword)
                                                <option value="{{ $keyword }}"
                                                        selected="selected">{{ $keyword }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group ltr">
                                        <label>Canonical Url</label>
                                        <input type="text" name="seo[canonical_url]"
                                               value="{{ $post->seo['canonical_url'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="row align-items-center">
                                        <div class="col-xl-12">
                                            <label class="ms-4">
                                                <input class="switch" type="checkbox" name="seo[noindex]" id="noindex"
                                                       @if(($post->seo['noindex'] ?? '') == 'on') checked="checked" @endif>
                                                صفحه noindex شود
                                            </label>
                                            <br>
                                            <label class="ms-4">
                                                <input class="switch" type="checkbox" name="seo[nofollow]"
                                                       id="nofollow"
                                                       @if(($post->seo['nofollow'] ?? '') == 'on') checked="checked" @endif>
                                                صفحه nofollow شود
                                            </label>
                                            <br>
                                            <label class="ms-4">
                                                <input class="switch" type="checkbox" name="seo[is_pillar]"
                                                       id="is_pillar"
                                                       @if(($post->seo['is_pillar'] ?? '') == 'on') checked="checked" @endif>
                                                محتوای پیلار است
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button class="btn-primary sm me-auto">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                        </div>
                        {{--Open Graph--}}
                        <div class="tab-content padding-top">
                            <div class="line-separator first">فیلدهای عمومی</div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group">
                                        <label>عنوان صفحه</label>
                                        <input type="text" name="seo[og][title]"
                                               value="{{ $post->seo['og']['title'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="input textarea">
                                    <textarea
                                        name="seo[og][description]">{{ $post->seo['og']['description'] ?? '' }}</textarea>
                                    <label>توضیح</label>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group">
                                        <label>نوع صفحه</label>
                                        <select name="seo[og][type]">
                                            @foreach(\App\Modules\CMS\Enums\PostType::cases() as $postType)
                                                <label>
                                                    <option value="{{ $postType }}"
                                                            @if($postType->value == ($post->seo['og']['type'] ?? '')) checked="checked" @endif>
                                                        {{ $postType->toPersian() }}
                                                        <i class="icon {{ $postType->icon() }} me-auto ms-0"></i>
                                                </label>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group ltr">
                                        <label>Url</label>
                                        <input type="text" name="seo[og][url]"
                                               value="{{ $post->seo['og']['url'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input">
                                        <label>تصویر شاخص (سایز استاندارد لطفا)</label>
                                        <input type="text" name="seo[og][image]" class="ltr"
                                               value="{{ $post->seo['og']['image'] ?? '' }}">
                                        <a class="btn si-export-r" href="https://7learn.com/uploader/"
                                           target="_blank"></a>
                                    </div>
                                </div>
                                <span class="t-subtitle align-items-start px-0">به صورت پیش فرض تصویر شاخص هر صفحه است اما شما امکان تغییر تصویر را دارید</span>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="input-group max-w-fit">
                                        <label>زبان محلی که برای آن محتوا نوشتید</label>
                                        <select name="seo[og][locale]" id="">
                                            <option @if($post->seo['og']['locale'] ?? '' == 'fa') selected="selected"
                                                    @endif value="fa">FA - فارسی
                                            </option>
                                            <option @if($post->seo['og']['locale'] ?? '' == 'en') selected="selected"
                                                    @endif value="en">EN - انگلیسی
                                            </option>
                                            <option @if($post->seo['og']['locale'] ?? '' == 'de') selected="selected"
                                                    @endif value="de">DE - آلمانی
                                            </option>
                                            <option @if($post->seo['og']['locale'] ?? '' == 'ar') selected="selected"
                                                    @endif value="ar">AR - عربی
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <span class="t-subtitle align-items-start px-0">به عنوان مثال برای زبان فارسی می توان از عبارت رو به رو استفاده کرد fa_IR</span>
                            </div>
                            <div class="line-separator">فیلدهای مقاله</div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="row">
                                        <div class="col-xxl-6 col-lg-12 col-md-6">
                                            <div class="input-group">
                                                <label>زمان انتشار مقاله</label>
                                                <input type="text" name="seo[og][article:published_time]"
                                                       class="datepicker ltr"
                                                       value="{{ $post->seo['og']['article:published_time'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-lg-12 col-md-6">
                                            <div class="input-group">
                                                <label>آخرین زمانی که مقاله را تغییر دادیم</label>
                                                <input type="text" name="seo[og][article:modified_time]"
                                                       class="datepicker ltr"
                                                       value="{{ $post->seo['og']['article:modified_time'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="row">
                                        <div class="col-xxl-6 col-lg-12 col-md-6">
                                            <div class="input-group">
                                                <label>نام نویسنده مقاله</label>
                                                <select name="seo[og][article:author]" id="">
                                                    <option>لیست نویسنده ها</option>
                                                    @foreach($authors as $author)
                                                        <option
                                                            @if($post->seo['og']['article:author'] ?? '' == $author->id) selected="selected"
                                                            @endif
                                                            value="{{ $author->id }}">{{ $author->display_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-lg-12 col-md-6">
                                            <div class="input-group">
                                                <label>نام دسته بندی مقاله</label>
                                                <select name="seo[og][article:section]" id="">
                                                    <option>لیست دسته بندی ها</option>
                                                    @foreach($categories as $category)
                                                        <option
                                                            @if($post->seo['og']['article:section'] ?? '' == $category->id) selected="selected"
                                                            @endif value="{{ $category->id }}">{{ $category->name_fa }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="line-separator">فیلدهای تصویر مقاله</div>
                            <div class="card padding bg-secondary-3 mb-2">
                                <div class="px-0">
                                    <div class="row">
                                        <div class="col-xl-4 col-lg-12 col-md-4">
                                            <div class="input-group">
                                                <label>فرمت تصویر</label>
                                                <select name="seo[og][image:type]" id="" class="ltr">
                                                    <option
                                                        @if($post->seo['og']['image:type'] ?? '' == 'image/avif') selected="selected"
                                                        @endif value="image/avif">image/avif
                                                    </option>
                                                    <option
                                                        @if($post->seo['og']['image:type'] ?? '' == 'image/jpeg') selected="selected"
                                                        @endif value="image/jpeg">image/jpeg
                                                    </option>
                                                    <option
                                                        @if($post->seo['og']['image:type'] ?? '' == 'image/jpg') selected="selected"
                                                        @endif value="image/jpg">image/jpg
                                                    </option>
                                                    <option
                                                        @if($post->seo['og']['image:type'] ?? '' == 'image/jfif') selected="selected"
                                                        @endif value="image/jfif">image/jfif
                                                    </option>
                                                    <option
                                                        @if($post->seo['og']['image:type'] ?? '' == 'image/png') selected="selected"
                                                        @endif value="image/png">image/png
                                                    </option>
                                                    <option
                                                        @if($post->seo['og']['image:type'] ?? '' == 'image/svg+xml') selected="selected"
                                                        @endif value="image/svg+xml">image/svg+xml
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-12 col-md-4">
                                            <div class="input-group">
                                                <label>ارتفاع تصویر</label>
                                                <input type="number" name="seo[og][image:height]"
                                                       value="{{ $post->seo['og']['image:height'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-12 col-md-4">
                                            <div class="input-group">
                                                <label>عرض تصویر</label>
                                                <input type="number" name="seo[og][image:width]"
                                                       value="{{ $post->seo['og']['image:width'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="input textarea">
                                                <textarea
                                                    name="seo[og][image:alt]">{{ $post->seo['og']['image:alt'] ?? '' }}</textarea>
                                                <label>توضیحات کوتاه درباره تصویر</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button class="btn-primary sm me-auto">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                        </div>
                        {{--اسکیما--}}
                        <div class="tab-content padding-top">
                        </div>
                    </form>
                </div>
                <div class="content tab-content">
                    <div class="list hoverable-list">
                        @for($i = 1; $i <= 6; $i++)
                            <a href="#"><i class="si-chart-bar-r icon"></i><?= FAKER('article') ?></a>
                        @endfor
                    </div>
                </div>
                <div class="content padding-x tab-content">
                    <div class="input-group mt-2">
                        <select name="" id="" class="max-w-fit">
                            <option value="">فرمت</option>
                            <option value="">فایل ویدیویی</option>
                            <option value="">فایل صوتی</option>
                        </select>
                        <input type="text" name="" placeholder="اسم فایل" class="max-w-fit">
                        <input type="text" name="" class="ltr" placeholder="https://...">
                        <a class="btn si-export-r" href="https://7learn.com/uploader/" target="_blank"></a>
                    </div>
                </div>
            </section>
        </section>
        <section class="parent radius sm drawer-lg drawer-section">
            <section style="padding: calc(var(--gutter) * 1.25) calc(var(--gutter) * 1.5) !important;">
                <div class="row g-0 p-3">
                    <div class="col-4">
                        <span
                            class="t-subtitle fw-700 text-primary">{{ $post->status->toPersian() }}</span>
                    </div>
                    <div class="col-8 me-auto text-start">
                        <span class="t-subtitle sm">
                            ددلاین: {{ $post->deadlineInPersian }}
                        </span>
                    </div>
                </div>
            </section>
            <section class="collapse collapsed">
                <div class="header">
                    <span class="title">راهنمای نویسنده</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                          onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content">
                    <p class="padding-x t-subtitle lh-1-75">{{ $post->note }}</p>
                </div>
            </section>
            <section class="collapse @if(!is_null($post->type)) collapsed @endif">
                <div class="header">
                    <span class="title">
                        نوع مقاله
                        @if(!is_null($post->type))
                            <span class="badge-primary-light sm me-2">{{ $post->type->toPersian() }}</span>
                        @endif
                    </span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                          onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content">
                    <form action="{{ route('cms.post.partial.update', $post->id) }}" method="post" data-jsc="ajax-form">
                        @csrf
                        <input type="hidden" name="id" value="{{ $post->id }}">
                        <div class="list hoverable-list p-sm">
                            @foreach(\App\Modules\CMS\Enums\PostType::cases() as $postType)
                                <label>
                                    <input type="radio" name="type" value="{{ $postType }}"
                                           @if($postType->value == $post->type->value) checked="checked" @endif>
                                    {{ $postType->toPersian() }}
                                    <i class="icon {{ $postType->icon() }} me-auto ms-0"></i>
                                </label>
                            @endforeach
                        </div>
                        <button class="btn-primary sm me-auto">
                            <i class="si-diskette d-none d-sm-inline-flex"></i>
                            ذخیره
                        </button>
                    </form>
                </div>
            </section>
            <form action="{{ route('cms.post.partial.update', $post->id) }}" method="post" data-jsc="ajax-form">
                @csrf
                <input type="hidden" name="id" value="{{ $post->id }}">
                <section class="collapse  @if($post->terms->where('type','category')->count() != 0) collapsed @endif">
                    <div class="header">
                        <span class="title">
                            دسته‌بندی
                            @if($post->terms->where('type','category')->count() != 0)
                                <span
                                    class="badge-primary-light sm me-2"
                                    title="{{ implode(' | ', $post->terms->where('type', 'category')->pluck('name_fa')->toArray()) }}">{{ $post->terms->where('type','category')->count() }} عدد</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content">
                        <div action="" class="padding-x mb-2 mb-sm-4">
                            <div class="input-group sm">
                                <input class="sm" type="text" placeholder="جستجو...">
                                <button class="sm si-search-r" type="submit"></button>
                            </div>
                        </div>
                        <div class="list hoverable-list p-xs t-sm scrollable" style="max-height: 250px;">
                            @relativeInclude('partials._categories-item', [
                                'categories' => $categories->where('parent_id', null),
                                'allCategories' => $categories
                            ])
                        </div>
                        <button class="btn-primary sm me-auto">
                            <i class="si-diskette d-none d-sm-inline-flex"></i>
                            ذخیره
                        </button>
                    </div>
                </section>
                <section class="collapse mt-3 @if($post->terms->where('type','tag')->count() != 0) collapsed @endif">
                    <div class="header">
                        <span class="title">
                            برچسب‌ها
                            @if($post->terms->where('type','tag')->count() != 0)
                                <span
                                    class="badge-primary-light sm me-2"
                                    title="{{ implode(' | ', $post->terms->where('type', 'tag')->pluck('name_fa')->toArray()) }}">{{ $post->terms->where('type','tag')->count() }} عدد</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                              onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x padding-bottom">
                        <div class="input-group">
                            <select name="tags" class="select-js-tag">
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id }}"
                                            @if((in_array($tag->id, $post->terms->pluck('id')->all()))) selected="selected" @endif>{{ $tag->name_fa }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn-primary sm me-auto mt-2">
                            <i class="si-diskette d-none d-sm-inline-flex"></i>
                            ذخیره
                        </button>
                    </div>
                </section>
            </form>
            <section class="collapse @if(!is_null($post->thumbnail)) collapsed @endif">
                <div class="header">
                    <span class="title">تصویر شاخص</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                          onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content padding-x padding-bottom">
                    <label class="btn sm w-100" for="file-thumbnail">
                        <i class="si-image-download"></i>
                        قرار دادن به‌عنوان تصویر شاخص
                        <input type="file" name="thumbnail" id="file-thumbnail" class="d-none">
                    </label>
                    <div class="progress mt-4">
                        <div class="progress-bar" style="--bg:var(--primary);width: 74%">در حال آپلود</div>
                    </div>
                    <span class="t-subtitle mt-4">
                        <i class="si-info fs-18"></i>
                         حداکثر اندازه پرونده برای بارگذاری: 500 مگابایت.
                    </span>
                </div>
            </section>
            <span class="t-subtitle pb-4 pb-md-5 pe-3 pe-sm-0">
                <i class="si-arrow-swap-r" style="transform: rotate(90deg)"></i>
                می‌توانید سکشن‌های بالا را جابجا کنید
            </span>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    @include('AppScript::date-picker')

    <script>
        $('.select-js-tag').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100',
        });
        $('#ms-seo-keyboards').magicSuggest({
            placeholder: 'تایپ کنید ...',
            cls: 'select-js w-100',
        });
    </script>
@endsection
