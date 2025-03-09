@extends('layouts.base')
@section('title', isset($data->result) ? 'ویرایش مقاله' : 'ایجاد مقاله جدید')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.post.list') => 'مقالات', isset($data->result) ? 'ویرایش مقاله' : 'ایجاد مقاله جدید'])
    @endcomponent
@endsection
@section('content')
    @php
        $post = $data['PostShowData']->result ?? null;
        $statuses = \App\Modules\CMS\Enums\PostStatus::cases();
        $types = \App\Modules\CMS\Enums\PostType::cases();
        $morphClass = 'cms_posts';
        $unique_id = create_unique_id();
    @endphp
    <div class="dash-content p-stable">
        <form class="d-flex gap-3 fn-cms-post-form"
            action="{{ isset($post) ? safe_route('cms.api.admin.v3.post.update', $post->id) : safe_route('cms.api.admin.v3.post.store') }}"
            method="post" data-jsc="ajax-form" data-after-success="{{ isset($post) ? '' : 'redirect' }}"
            data-redirect-route-name='cms.post.edit'>
            @csrf
            @if (isset($post))
                @method('PUT')
                <input type="hidden" name="id" value="{{ $post->id }}">
            @endif
            @if (empty($post))
                <input type="hidden" name="unique_id" value="{{ $unique_id }}">
            @endif
            <section class="parent">
                <div class="row d-lg-none">
                    <div class="col-12 d-flex align-items-center">
                        <button type="submit" class="btn-success sm me-2">
                            <i class="si-check-circle d-none d-sm-inline-flex"></i>
                            ذخیره
                        </button>
                        <button type="button" class="btn-circle sm si-filter-2 me-2 filter-btn drawer-section-btn">
                        </button>
                    </div>
                </div>
                <section>
                    <div class="header padding-bottom flex-wrap position-relative">
                        <span class="title w-100 w-sm-fit">
                            <i class="icon si-edit-3"></i>
                            {{ isset($post) ? 'ویرایش محتوا' : 'ایجاد محتوای جدید' }}</span>
                        <div class="me-auto mt-2 mt-sm-0 d-none d-lg-inline-flex">
                            <select name="status">
                                @foreach ($statuses as $postStatus)
                                    <option value="{{ $postStatus->value }}"
                                        @if (isset($post) && $postStatus->value == $post->status->value) selected="selected" @endif>
                                        {{ $postStatus->toPersian() }}
                                    </option>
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
                                    <input type="text" name="post_title" placeholder="عنوان را اینجا بنویسید..."
                                        value="{{ $post->title ?? '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <input class="ltr" type="text" name="slug" placeholder="type..."
                                        value="{{ $post->slug ?? '' }}">
                                    <label class="ltr">slug</label>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <textarea name="content" class="editor" cols="30" rows="10" data-et="{{ $morphClass }}"
                                    @if (empty($post)) data-unique_id="{{ $unique_id }}" @endif
                                    @if (!empty($post)) data-ei="{{ $post->id }}" @endif style="min-height: 650px">{{ $post->content->full ?? '' }}</textarea>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <label>پرسونا</label>
                                    <select multiple data-placeholder="این مقاله برای کدام پرسونا مناسب است؟"
                                        name="persona_ids[]" class="select2-template" data-template="default-v3"
                                        data-data_path="result" data-searchable-fields="id,name,public_name"
                                        data-ajax_url="{{ safe_route('core.persona.api.admin.v3.persona.keyValList', ['field' => 'name']) }}"
                                        data-class="sm b-0" data-dropdown-class="b-0" data-maximum-selection-length="1">
                                        @if (!empty($post->personas))
                                            @foreach ($post->personas as $persona)
                                                <option value="{{ $persona->id }}" selected>
                                                    {{ $persona->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group">
                                    <label>نویسنده</label>
                                    <select data-placeholder="نویسنده" name="author_id" class="select2-template"
                                        data-template="simple-users" data-data_path="result"
                                        data-searchable-fields="id,mobile,email,display_name,real_name,slug,city"
                                        data-ajax_url="{{ safe_route('core.user.api.admin.v3.user.index', ['module' => 'cms', 'permission_type' => 'create']) }}"
                                        data-class="sm b-0" data-dropdown-class="b-0">
                                        @if (isset($post->author))
                                            <option value="{{ $post->author->id }}" selected>
                                                {{ $post->author->real_name }}
                                            </option>
                                        @endif
                                        @if (!isset($post->author))
                                            <option value="{{ Auth::user()->id }}" selected>
                                                {{ Auth::user()->real_name }}
                                            </option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group">
                                    <label>ددلاین</label>
                                    <input type="text" class="datepicker ltr" name="deadline"
                                        value="{{ isset($post->deadline) ? $post->deadline->default : '' }}">
                                </div>
                            </div>
                            @if (empty($post))
                                <div class="col-12 mt-4">
                                    <textarea name="note" placeholder="نکات مهم برای نویسنده مقاله" rows="3"></textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
                <section style="margin-bottom: calc(var(--gutter) * 15)" data-jsc="tabs">
                    <div class="header p-0 card-info ">
                        <a class="item active">
                            <i class="icon si-google"></i>
                            <div class="text">
                                <span class="title">سئو</span>
                            </div>
                        </a>
                        <a class="item cms-post-ajax-tab gray
                        "
                            data-ajax='{"route":"{{ safe_route('cms.hook.relatedHooks', [
                                'customFilters' => 'related_hooks',
                                'terms' => $post
                                    ? array_merge(array_column($post->tags ?? [], 'id'), array_column($post->categories ?? [], 'id'))
                                    : [],
                            ]) }}"}'
                            data-backurl="" data-method="get" data-jsc="ajax-request" data-after-success="replace"
                            data-target="#related-hooks">

                            <i class="icon si-anchor"></i>
                            <div class="text">
                                <span class="title">قلاب
                                    {{-- @if (count($transformer['related_hooks']) > 0)
                                    <span
                                        class="badge-primary sm me-2 fa-number">{{ count($transformer['related_hooks']) }}</span>
                                @endif --}}
                                </span>
                            </div>
                        </a>
                        <a class="item">
                            <i class="icon si-video-queue"></i>
                            <div class="text">
                                <span class="title">پادکست / ویدیو
                                    @if (!empty($post->uploaded_media_count) && $post->uploaded_media_count > 0)
                                        <span
                                            class="badge-primary sm me-2 fa-number">{{ $post->uploaded_media_count }}</span>
                                    @endif
                                </span>
                            </div>
                        </a>
                        <a class="item">
                            <i class="icon si-image-check"></i>
                            <div class="text">
                                <span class="title">گالری / پیوست ها
                                    @if (!empty($post->uploaded_gallery_count) && $post->uploaded_gallery_count > 0)
                                        <span
                                            class="badge-primary sm me-2 fa-number">{{ $post->uploaded_gallery_count }}</span>
                                    @endif
                                </span>
                            </div>
                        </a>
                    </div>
                    <div class="content padding-x tab-content active">
                        @relativeInclude('partials._seo-tab', ['post' => $post ?? null, 'seo' => $post->seo ?? null])
                    </div>
                    <div id="related-hooks" class="tab-content padding">
                    </div>
                    <div class="content padding-x tab-content">
                        @if (!empty($post))
                            <v-uploader :has-upload-btn="true" row-status-text="نمایش در مقاله" clear-media="0"
                                :has-gallerylistrow="true" entity-type="{{ $morphClass }}" collection-name="media"
                                entity-id="{{ $post->id ?? '' }}">
                            </v-uploader>
                        @else
                            <v-uploader :has-upload-btn="true" row-status-text="نمایش در مقاله" clear-media="0"
                                :has-gallerylistrow="false" entity-type="{{ $morphClass }}" collection-name="media"
                                unique-id="{{ $unique_id }}">
                            </v-uploader>
                        @endif
                    </div>
                    <div class="content padding-x tab-content">
                        @if (!empty($post))
                            <v-uploader :has-upload-btn="true" row-status-text="نمایش در مقاله" :has-gallerylistrow="true"
                                clear-media="0" collection-name="gallery" entity-type="{{ $morphClass }}"
                                entity-id="{{ $post->id ?? '' }}">
                            </v-uploader>
                        @else
                            <v-uploader :has-upload-btn="true" row-status-text="نمایش در مقاله" :has-gallerylistrow="false"
                                clear-media="0" collection-name="gallery" entity-type="{{ $morphClass }}"
                                unique-id="{{ $unique_id }}">
                            </v-uploader>
                        @endif
                    </div>
                </section>
            </section>
            <section class="parent radius sm drawer-lg drawer-section">
                @if (!empty($post))
                    <section style="padding: calc(var(--base-gutter) * 1.25) calc(var(--base-gutter) * 1.5) !important;">
                        <div class="row g-0">
                            <div class="col-4">
                                <span class="t-subtitle fw-700 text-primary">{{ $post->status->to_persian ?? '' }}</span>
                            </div>
                            <div class="col-8 me-auto text-start">
                                <span class="t-subtitle sm">
                                    ددلاین: {{ $post->deadline->jalali->short ?? '' }}
                                </span>
                            </div>
                        </div>
                    </section>
                @endif
                <section class="simple p-0">
                    <div class="w-100">
                        <label class="title w-100 simple justify-content-between cursor-pointer">
                            مقاله ویژه
                            <input type="checkbox" name="is_featured" class="switch me-2"
                                @if (isset($post) && !empty($post->meta->is_featured) && $post->meta->is_featured) checked="checked" @endif>
                        </label>
                    </div>
                </section>
                <section class="collapse @if (isset($post) && !empty($post->thumbnail)) collapsed @endif">
                    <div class="header">
                        <span class="title">تصویر شاخص</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x">
                        @if (isset($post) && !empty($post->thumbnail))
                            <v-uploader uploader-text="تصویر شاخص" :simple-uploader="true" :has-preview="true"
                                thumb-class="full-width" entity-type="{{ $morphClass }}" collection-name="image"
                                entity-id="{{ $post->id }}">
                            </v-uploader>
                        @else
                            <v-uploader :simple-uploader="true" uploader-text="تصویر شاخص"
                                unique-id="{{ $unique_id }}" collection-name="image" thumb-class="full-width">
                            </v-uploader>
                        @endif
                    </div>
                </section>
                <section class="collapse">
                    <div class="header">
                        <span class="title">
                            دسته‌بندی
                            @if (isset($post) && count($post->categories))
                                <span class="badge-primary-light sm me-2 fa-number"
                                    title="">{{ count($post->categories) }}
                                    عدد</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content pb-0">
                        <div class="padding-x mb-2 mb-sm-4">
                            <div class="input-group">
                                <select data-placeholder="دسته بندی اصلی" name="main_category"
                                    class="select2-standard" data-template="default-v3" data-data_path="result"
                                    data-searchable-fields="name_en,name_fa"
                                    data-ajax_url="{{ safe_route('core.term.api.admin.v3.term.keyValList', ['field' => 'name_fa', 'customFilters' => 'filter_type_and_module', 'type' => 'category', 'module' => 'cms']) }}"
                                    data-class="sm fs-14" data-dropdown-class="b-0">
                                @if (!empty($post->main_category))
                                    <option value="{{ $post->main_category->id }}" selected>
                                        {{ $post->main_category->name_fa }}
                                    </option>
                                @endif
                            </select>
                            </div>
                        </div>
                        <div>
                            @relativeInclude('partials._categories-item', [
                                'type' => 'category',
                                'module' => 'cms',
                                'categories' => $post->categories ?? [],
                                'name' => 'category_ids[]',
                            ])
                        </div>
                        <div class="padding">
                            <button class="btn-primary sm w-100">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                            <div class="error-msg-container mt-1">
                                <span name="main_category"></span>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="collapse @if (isset($post) && count($post->tags)) collapsed @endif">
                    <div class="header">
                        <span class="title">
                            برچسب‌ها
                            @if (isset($post) && count($post->tags) > 0)
                                <span class="badge-primary-light sm me-2 fa-number"
                                    title="">{{ count($post->tags) }}
                                    عدد</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x pb-0">
                        <div class="input-group">
                            <select id='post-tags-select2' data-placeholder="برچسب‌ها" name="tag_ids[]"
                                class="select2-template" multiple data-template="default-v3" data-data_path="result"
                                data-searchable-fields="id,name_fa,name_en,slug"
                                data-ajax_url="{{ safe_route('core.term.api.admin.v3.term.keyValList', [
                                    'field' => 'name_fa',
                                    'search' => 'type:tag,module:cms',
                                    'searchFields' => 'type,module',
                                    'searchJoin' => 'and',
                                ]) }}"
                                data-class="sm b-0" data-dropdown-class="b-0">
                                @if (!empty($post->tags))
                                    @foreach ($post->tags as $tag)
                                        <option value="{{ $tag->id }}" selected>
                                            {{ $tag->name_fa }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="padding-y">
                            <button class="btn-primary sm w-100" type="submit">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                        </div>
                    </div>
                </section>
                <section class="collapse @if (isset($post)) collapsed @endif">
                    <div class="header">
                        <span class="title">
                            نوع مقاله
                            @if (!is_null($post->type ?? null))
                                <span class="badge-primary-light sm me-2 fa-number">{{ $post->type->to_persian }}</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content pb-0">
                        <div class="list hoverable-list p-sm">
                            @foreach ($types as $postType)
                                <label>
                                    <input class="article-type" type="radio" name="type"
                                        value="{{ $postType }}"
                                        @if (
                                            (isset($post) && $postType->value == $post->type->value) ||
                                                (empty($post) && $postType->value == request()->get('type'))) checked="checked" @endif>
                                    {{ $postType->toPersian() }}
                                    <i class="icon {{ $postType->icon() }} me-auto ms-0"></i>
                                </label>
                            @endforeach
                        </div>
                        <div class="row bg-primary-3 mx-0 p-2 {{ (isset($post) && in_array($post->type->value, [\App\Modules\CMS\Enums\PostType::Terminology->value, \App\Modules\CMS\Enums\PostType::Encyclopedia->value])) || (!isset($post) && in_array(request()->get('type'), [\App\Modules\CMS\Enums\PostType::Terminology->value, \App\Modules\CMS\Enums\PostType::Encyclopedia->value])) ? 'd-block' : 'd-none' }}"
                            id="terminology_options">
                            <div class="col-12 mb-2">
                                <input type="text" class="form-control ltr" placeholder="English term"
                                    name="vocabulary_en" value="{{ $post->vocabulary_en ?? '' }}">
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="واژه به فارسی"
                                    name="vocabulary_fa" value="{{ $post->vocabulary_fa ?? '' }}">
                            </div>
                        </div>
                        <div class="padding">
                            <div id="type-response">
                            </div>
                            <button class="btn-primary sm w-100">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                            <div class="error-msg-container mt-1">
                                <span name="type"></span>
                            </div>
                        </div>
                    </div>
                </section>
                @if (isset($post) && strlen(strip_tags($post->note)) > 10)
                    <section class="collapse">
                        <div class="header">
                            <span class="title">راهنمای نویسنده</span>
                            <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                                onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                        </div>
                        <div class="content collapse-content">
                            <p class="padding-x t-subtitle lh-1-75">{{ strip_tags($post->note) }}</p>
                        </div>
                    </section>
                @endif
            </section>
        </form>
        <v-confirmdialog></v-confirmdialog>

    </div>
@endsection
@section('footer')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/cms/post-change-hooks-url.js') }}">
        < script >
            @include('Script::date-picker')
    @endsection
    @section('modals')
        @include('Component::action-modal')
    @endsection
