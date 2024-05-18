@extends('layouts.base')
@section('title', 'ویرایش مقاله')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('cms.post.list') => 'مقالات', 'ویرایش مقاله'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable" id="app">
        <section class="parent">
            <form action="{{ safe_route('cms.post.partial.update', $transformer['post']->id) }}" method="post"
                data-jsc="ajax-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $transformer['post']->id }}">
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
                    <div class="header padding-bottom flex-wrap position-relative">
                        <span class="title w-100 w-sm-fit">
                            <i class="icon si-edit-3"></i>
                            ویرایش محتوا</span>
                        <div class="me-auto mt-2 mt-sm-0 d-none d-lg-inline-flex">
                            <select name="status">
                                @foreach ($transformer['statuses'] as $postStatus)
                                    <option value="{{ $postStatus->value }}"
                                        @if ($postStatus->value == $transformer['post']->status->value) selected="selected" @endif>
                                        {{ $postStatus->toPersian() }}</option>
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
                                        value="{{ $transformer['post']->title }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <input class="ltr" type="text" name="slug" placeholder="type..."
                                        value="{{ $transformer['post']->slug }}">
                                    <label class="ltr">slug</label>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <textarea name="content" class="editor" cols="30" rows="10"
                                    data-et="{{ $transformer['post']->getMorphClass() }}" data-ei="{{ $transformer['post']->id }}"
                                    style="min-height: 650px">
                                    {{ $transformer['post']->content }}
                                </textarea>
                            </div>
                        </div>
                    </div>
                </section>
            </form>
            <section style="margin-bottom: calc(var(--gutter) * 15)" data-jsc="tabs">
                <div class="header p-0 card-info ">
                    <a class="item active">
                        <i class="icon si-google"></i>
                        <div class="text">
                            <span class="title">سئو</span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-anchor"></i>
                        <div class="text">
                            <span class="title">قلاب
                                @if (count($transformer['related_hooks']) > 0)
                                    <span
                                        class="badge-primary sm me-2 fa-number">{{ count($transformer['related_hooks']) }}</span>
                                @endif
                            </span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-video-queue"></i>
                        <div class="text">
                            <span class="title">پادکست / ویدیو
                                @if (count($transformer['podcast_videos']) > 0)
                                    <span
                                        class="badge-primary sm me-2 fa-number">{{ count($transformer['podcast_videos']) }}</span>
                                @endif
                            </span>
                        </div>
                    </a>
                    <a class="item">
                        <i class="icon si-image-check"></i>
                        <div class="text">
                            <span class="title">گالری / پیوست ها
                                @if (count($transformer['galleries']) > 0)
                                    <span
                                        class="badge-primary sm me-2 fa-number">{{ count($transformer['galleries']) }}</span>
                                @endif
                            </span>
                        </div>
                    </a>
                </div>
                <div class="content padding-x tab-content active" data-jsc="tabs">
                    @relativeInclude('partials._seo-tab')
                </div>
                <div class="content tab-content padding">
                    @relativeInclude('partials._hooks-tab', ['hooks' => $transformer['related_hooks']])
                </div>
                <div class="content padding-x tab-content">
                    {{-- <form method="post" action="{{ safe_route('cms.post.upload.media', $transformer['post']->id) }}"
                        data-jsc="ajax-form" data-after-success="replace" data-target="#podcast-video-section">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="backurl" value="">
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                        <div class="input-group mt-2">
                            <input type="text" name="title" placeholder="عنوان">
                            <label class="bg-white cursor-pointer">
                                نمایش در مقاله
                                <input type="hidden" class="switch me-2" name="is_displayed" value="false">
                                <input type="checkbox" class="switch me-2" name="is_displayed" value="true">
                            </label>
                            <label class="btn sm position-relative">
                                <i class="si-file-upload"></i>
                                انتخاب فایل
                                <input type="file" name="media" class="d-none">
                            </label>
                            <button type="submit" class="text-primary">آپلود</button>
                        </div>
                    </form> --}}
                    <v-uploader collection-name="videos" row-status-text="نمایش در مقاله"  clear-media="0" :has-gallerylistrow="true"
                    :has-drop-zone="false" entity-type="cms_posts" collection-name="videos" entity-id="{{ $transformer['post']->id }}">
                   </v-uploader>
                    {{-- <div id="podcast-video-section">
                        @relativeInclude('upload-media', ['post' => $transformer['post'], 'attachments' => $transformer['podcast_videos'], 'infoTitle' => 'نمایش در مقاله'])
                    </div> --}}
                </div>
                <div class="content padding-x tab-content" id="app">
                    {{-- <form method="post" action="{{ safe_route('cms.post.upload.media', $transformer['post']->id) }}" data-jsc="ajax-form"
                          data-after-success="replace" data-target="#post-media-section">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="backurl" value="">
                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                        <div class="input-group mt-2">
                            <input type="text" name="title" placeholder="عنوان">
                            <label class="bg-white cursor-pointer">
                                نمایش در گالری
                                <input type="hidden" class="switch me-2" name="is_gallery_item" value="false">
                                <input type="checkbox" class="switch me-2" name="is_gallery_item" value="true">
                            </label>
                            <label class="btn sm position-relative">
                                <i class="si-file-upload"></i>
                                انتخاب فایل
                                <input type="file" name="media" class="d-none">
                            </label>
                            <button type="submit" class="text-primary">آپلود</button>
                        </div>
                    </form> --}}
                    <v-uploader collection-name="images" row-status-text="نمایش در مقاله"  :has-gallerylistrow="true" clear-media="0" collection-name="images"
                    :has-drop-zone="false" entity-type="cms_posts" entity-id="{{ $transformer['post']->id }}">
                   </v-uploader>
                    {{-- <div id="post-media-section">
                        @relativeInclude('upload-media', ['post' => $transformer['post'], 'attachments' => $transformer['galleries'], 'infoTitle' => 'نمایش در گالری'])
                    </div> --}}
                </div>
            </section>
        </section>
        <section class="parent radius sm drawer-lg drawer-section">
            <section style="padding: calc(var(--base-gutter) * 1.25) calc(var(--base-gutter) * 1.5) !important;">
                <div class="row g-0">
                    <div class="col-4">
                        <span
                            class="t-subtitle fw-700 text-primary">{{ $transformer['post']->status->toPersian() }}</span>
                    </div>
                    <div class="col-8 me-auto text-start">
                        <span class="t-subtitle sm">
                            ددلاین: {{ $transformer['post']->deadlineInPersian }}
                        </span>
                    </div>
                </div>
            </section>
            <section class="simple p-0">
                <form action="{{ safe_route('cms.post.featured', $transformer['post']->id) }}" class="w-100"
                    data-jsc="ajax-form-onChange" method="post">
                    @method('PUT')
                    <label class="title w-100 simple justify-content-between cursor-pointer">
                        مقاله ویژه
                        <input type="hidden" class="switch me-2" name="is_featured" value="false">
                        <input type="checkbox" class="switch me-2" name="is_featured" value="true"
                            @if ($transformer['post']->is_featured) checked="checked" @endif>
                    </label>
                </form>
            </section>
            <section class="collapse @if (!is_null($transformer['post']->type)) collapsed @endif">
                <div class="header">
                    <span class="title">
                        نوع مقاله
                        @if (!is_null($transformer['post']->type))
                            <span
                                class="badge-primary-light sm me-2 fa-number">{{ $transformer['post']->type->toPersian() }}</span>
                        @endif
                    </span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                        onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content pb-0">
                    <form action="{{ safe_route('cms.post.partial.update', $transformer['post']->id) }}" method="post"
                        data-jsc="ajax-form" data-after-success="replace" data-target="#type-response">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $transformer['post']->id }}">
                        <div class="list hoverable-list p-sm">
                            @foreach ($transformer['types'] as $postType)
                                <label>
                                    <input type="radio" name="type" value="{{ $postType }}"
                                        @if ($postType->value == $transformer['post']->type->value) checked="checked" @endif>
                                    {{ $postType->toPersian() }}
                                    <i class="icon {{ $postType->icon() }} me-auto ms-0"></i>
                                </label>
                            @endforeach
                        </div>
                        <div class="padding">
                            <div id="type-response">
                            </div>
                            <button class="btn-primary sm w-100">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                        </div>
                    </form>
                </div>
            </section>
            <form action="{{ safe_route('cms.post.partial.update', $transformer['post']->id) }}" method="post"
                data-jsc="ajax-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $transformer['post']->id }}">
                <section class="collapse  @if ($transformer['categories']['count'] != 0) collapsed @endif">
                    <div class="header">
                        <span class="title">
                            دسته‌بندی
                            @if ($transformer['categories']['count'] != 0)
                                <span class="badge-primary-light sm me-2 fa-number"
                                    title="{{ $transformer['categories']['inline'] }}">{{ $transformer['categories']['count'] }}
                                    عدد</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content pb-0">
                        <div action="" class="padding-x mb-2 mb-sm-4">
                            <div class="input-group sm">
                                <input class="sm" type="text" placeholder="جستجو...">
                                <button class="sm si-search-r" type="submit"></button>
                            </div>
                        </div>
                        <div class="list hoverable-list p-xs t-sm scrollable" style="max-height: 250px;">
                            @relativeInclude('partials._categories-item', [
                                'categories' => $transformer['categories']['parents'],
                                'allCategories' => $transformer['categories']['data'],
                            ])
                        </div>
                        <div class="padding">
                            <button class="btn-primary sm w-100">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                        </div>
                    </div>
                </section>
                <section class="collapse mt-3 @if ($transformer['tags']['count']) collapsed @endif">
                    <div class="header">
                        <span class="title">
                            برچسب‌ها
                            @if ($transformer['tags']['count'])
                                <span class="badge-primary-light sm me-2 fa-number"
                                    title="{{ $transformer['tags']['inline'] }}">{{ $transformer['tags']['count'] }}
                                    عدد</span>
                            @endif
                        </span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content padding-x pb-0">
                        <div class="input-group">
                            <select name="tags[]" class="select2" multiple="multiple">
                                @foreach ($transformer['tags']['data'] as $tag)
                                    <option value="{{ $tag->id }}"
                                        @if (in_array($tag->id, $transformer['tags']['ids'])) selected="selected" @endif>{{ $tag->name_fa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="padding-y">
                            <button class="btn-primary sm w-100">
                                <i class="si-diskette d-none d-sm-inline-flex"></i>
                                ذخیره
                            </button>
                        </div>
                    </div>
                </section>
            </form>
            <section class="collapse @if (!is_null($transformer['post']->persona_ids)) collapsed @endif">
                <div class="header">
                    <span class="title">پرسونا
                        @if (sizeof($transformer['post']->persona_ids) != 0)
                            <span
                                class="badge-primary-light sm me-2 fa-number">{{ sizeof($transformer['post']->persona_ids) }}
                                عدد</span>
                        @endif
                    </span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                        onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content">
                    <form action="{{ safe_route('cms.post.partial.update', $transformer['post']->id) }}" method="post"
                        data-jsc="ajax-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $transformer['post']->id }}">
                        @foreach ($transformer['personas'] as $persona)
                            <div class="list hoverable-list p-xs t-sm scrollable">
                                {{--                                <div class="card-checked"> --}}
                                <label data-tooltip="{{ $persona->description }}">
                                    <input class="hide" type="checkbox" name="persona_ids[]"
                                        value="{{ $persona->id }}"
                                        @if (in_array($persona->id, $transformer['post']->persona_ids)) checked="checked" @endif>
                                    <span class="fw-700">{{ $persona->name }}</span>
                                </label>
                            </div>
                        @endforeach
                        <div class="padding">
                            <button type="submit" class="btn-primary sm w-100">ذخیره</button>
                        </div>
                    </form>
                </div>
            </section>
            <section class="collapse @if (!is_null($transformer['post']->thumbnail)) collapsed @endif">
                <div class="header">
                    <span class="title">تصویر شاخص</span>
                    <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                        onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                </div>
                <div class="content collapse-content padding-x">
                    <v-uploader uploader-text="تصویر شاخص":simple-uploader="true" :has-preview="true" :has-drop-zone="false"
                        thumb-class="full-width" entity-type="cms_posts" entity-id="{{ $transformer['post']->id }}">
                    </v-uploader>
                    {{-- <form method="POST" action="{{ safe_route('cms.post.partial.update', $transformer['post']->id) }}" data-jsc="ajax-form"
                          data-after-success="replace" data-target="#thumbnail-container">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $transformer['post']->id }}">
                        <label class="btn sm w-100 position-relative" for="file-thumbnail">
                            <i class="si-image-download"></i>
                            قرار دادن به‌عنوان تصویر شاخص
                            <input type="file" name="thumbnail" id="file-thumbnail" class="d-none">
                        </label>

                        <input type="hidden" name="backurl" value="">

                        <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                        <div id="thumbnail-container" class="d-flex mt-4">
                            @if (isset($transformer['post']->thumbnail))
                                <img class="radius-3" width="250" src="{{ $transformer['post']->thumbnail }}" alt="">
                            @endif
                        </div>

                        <div class="padding-y">
                            <button type="submit" class="btn-primary sm w-100">ارسال</button>
                        </div>

                    </form> --}}
                </div>
            </section>
            @if (strlen(strip_tags($transformer['post']->note)) > 10)
                <section class="collapse">
                    <div class="header">
                        <span class="title">راهنمای نویسنده</span>
                        <span class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
                            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"></span>
                    </div>
                    <div class="content collapse-content">
                        <p class="padding-x t-subtitle lh-1-75">{{ strip_tags($transformer['post']->note) }}</p>
                    </div>
                </section>
            @endif
        </section>
        <v-confirmdialog></v-confirmdialog>
    </div>
@endsection
@section('footer')
    @include('Script::date-picker')
    @include('Script::ckeditor')
    @include('Script::vue-template')
@endsection
@section('modals')
    @include('Component::action-modal')
@endsection
