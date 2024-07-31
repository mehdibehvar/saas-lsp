@php
    $uniqueId = create_unique_id();
@endphp

<form class="content" enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($topic) ? safe_route('okb.topic.update', $topic->id) : safe_route('okb.topic.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('okb.topic.list') }}">
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">

    <div class="row mt-2 mb-3 align-items-center">

        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>نوع</label>
                <select name="super_type" id="super_type">
                    <option value="">انتخاب کنید ...</option>
                    @foreach ($customTypes as $type)
                        <option {{ isset($topic) && $topic->super_type_id === $type->id ? 'selected' : '' }}
                                value="{{ $type->id }}">{{ $type->name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>دسته بندی</label>
                <select name="category" id="category">
                    <option value="">انتخاب کنید ...</option>
                    @foreach ($categories as $category)
                        <option {{ isset($topicCategory) && $topicCategory?->id === $category->id ? 'selected' : '' }}
                                value="{{ $category->id }}">{{ $category->name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="input">
                <input type="text" name="title" value="{{ $topic->title ?? '' }}">
                <label>عنوان تاپیک</label>
            </div>
        </div>
        <div class="col-12">
            <textarea class="mini-editor" name="content" rows="4"
                      @isset($topic)
                          data-et="{{ $topic->getMorphClass() }}" data-ei="{{ $topic->id }}"
                      @else
                          data-unique_id="{{ $uniqueId }}"
                      @endisset
                      placeholder="متن تاپیک">{!! $topic->content ?? '' !!}</textarea>
        </div>
        <div class="col-12">
            <select data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                    class="related_to select2-standard" data-placeholder="مرتبط با">
                @if(isset($topic) && null !== $topic->entity)
                    <option value="{{ $topic->entity_type .','.$topic->entity_id }}">{{ $topic->entityTitle ?? '' }}</option>
                @endisset
            </select>
            <input type="hidden" name="entity_type" value="{{ $topic->entity_type ?? '' }}">
            <input type="hidden" name="entity_id" value="{{ $topic->entity_id ?? '' }}">
        </div>

        <div class="col-md-5 col-12">
            <label>
                <input class="switch" type="checkbox" name="is_private" {{ isset($topic) && !$topic->is_public ? 'checked' : '' }}>
                <span>تاپیک خصوصی (درون سازمانی)</span>
            </label>
        </div>
        <div class="col-md-4 col-6">
            <v-uploader
                :simple-uploader="true"
                collection-name="media"
                unique-id="{{ $uniqueId }}"
                thumb-class="full-width"
                uploader-text="پیوست/ پاسخ صوتی یا ویدیویی"
            >
            </v-uploader>
            <input type="hidden" name="unique_id" value="{{ $uniqueId }}">
        </div>
        <div class="col-md-3 col-6 d-flex me-auto">
            <button type="submit" class="btn-primary px-5 me-auto">
                @isset($topic)
                    <span>ویرایش تاپیک</span>
                @else
                    <span>ایجاد تاپیک</span>
                @endif
                <i class="si-arrow-left-r"></i>
            </button>
        </div>
    </div>
</form>
