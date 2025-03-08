<div class="list-row type-text post approved hover-action">
    <div class="content">
        <div class='bg-cover-45'
             style="background: url('{{ $post->thumbnail['url'] ?? '' }}');"
             data-tooltip="{{ $post->type->toPersian() }}"
        >
        </div>
{{--        <i class="icon sm {{ $post->type->icon() }} fs-20" data-tooltip="{{ $post->type->toPersian() }}"></i>--}}
        <div class="list-col flex-grow-1">
            <a href="{{ safe_route('cms.post.edit', $post->id) }}"
               class="title sm fw-600 text-primary-dark">{{ $post->title }}</a>
            <div class="options ha-show">
                <a href="#" data-jsc="footer.edit-post">ویرایش سریع</a>
                <a href="#" data-jsc="footer.upload-thumbnail">آپلود تامبنیل</a>
                @if(request()->get('status') == 'trash')
                    <a class="text-danger hoverable" data-jsc="ajax-request"
                       data-method="DELETE"
                       data-ajax='{"route": "{{ safe_route('cms.post.delete', $post->id) }}","status":"trash","id":"{{$post->id}}"}'
                       data-after-success="refresh">حذف برای همیشه</a>
                @else
                    <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                       data-method="PUT"
                       data-ajax='{"route": "{{ safe_route('cms.post.move-to-trash', $post->id) }}","status":"trash","id":"{{$post->id}}"}'
                       data-after-success="refresh">افزودن به زباله‌دان</a>
                @endif
            </div>
        </div>
        <div class="list-col sm">
            <a href="#" class="subtitle text-primary-dark">
                {{ $post->user?->display_name }}
            </a>
            <span class="subtitle t-subtitle sm">{{ $post->createdAtInPersian }}</span>
        </div>
        <div class="list-col sm">
            <a href="#" class="subtitle text-primary-dark">
                {{ $post->mainCategory->name_fa ?? '-' }}
            </a>
        </div>
        <div class="list-col sm">
            <span class="subtitle">{{ $post->postStatusInPersian }}</span>
        </div>
        <div class="list-col xs align-items-center">
            <span class="subtitle">
                <i class="icon sm si-comment-text-r fs-20" data-tooltip="تعداد کامنت"></i>
                {{ $post->totalComments }}
            </span>
            <span class="subtitle">
                <i class="icon sm si-eye-r fs-20" data-tooltip="تعداد بازدید"></i>
                {{ $post->views }}
            </span>
        </div>
        <div class="list-col xs ms-0 align-items-end">
            <div class="row-icon btn-circle sm dropdown left ha-show" title="سئو">
                <i class="si-info"></i>
                <div class="menu lg">
                    <div class="subtitle truncate pb-0">
                        <i class="si-chart-line"></i>
                        جزئیات سئو:
                    </div>
                    <div class="separator"></div>
                    <span><span>کلمه کلیدی:</span><span class="subtitle lh-1">تنظیم نشده</span></span>
                    <span><span>طرحواره:</span><span class="subtitle lh-1">{{ $post->postTypeInPersian }}</span></span>
                    <span>
                        <span>پیوندها:</span>
                        <span class="subtitle lh-1 ps-2"><i class="sm si-link-2-r"></i>۱۲</span>
                        <span class="subtitle lh-1 ps-2"><i class="sm si-arrow-top-right-r"></i>۱۲</span>
                        <span class="subtitle lh-1"><i class="sm si-arrow-bottom-left-r"></i>۱۲</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="footer edit-post">
        <div class="card-inline row justify-content-between align-items-start">
            <form class="row" action="{{ safe_route('cms.api.admin.v3.post.update', $post->id) }}" method="post"
                  data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $post->id }}">
                <div class="col-xxl-6 col-lg-6 col-md-6 mt-2">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="post_title" value="{{ $post->title }}" placeholder="عنوان">
                    </div>
                </div>
                <div class="col-xxl-6 col-lg-6 col-md-6 mt-2">
                    <div class="input-group">
                        <label>اسلاگ</label>
                        <input type="text" name="slug" value="{{ $post->slug }}" placeholder="اسلاگ" class="ltr">
                    </div>
                </div>
                <div class="col-xxl-6 col-lg-6 col-md-6 mt-2">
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
                    </select>
                    </div>
                </div>

                <div class="col-xxl-4 col-lg-4 col-md-6 mt-2">
                    <div class="input-group">
                        <label>وضعیت</label>
                        <select name="status">
                            @foreach($postStatuses as $postStatus)
                                <option value="{{ $postStatus->value }}"
                                        @if($postStatus->value == $post->status->value) selected="selected" @endif>{{ $postStatus->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-xxl-2 col-lg-2 col-md-6 mt-2 mt-2">
                    <button class="btn-primary sm me-auto w-100">
                        <i class="si-diskette d-none d-sm-inline-flex"></i>
                        بروزرسانی
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="footer upload-thumbnail">
        <div class="card-inline row justify-content-between align-items-start">
            <form class="row" action="{{ safe_route('cms.post.partial.update', $post->id) }}" method="post"
                  data-jsc="ajax-form"
                  data-after-success="refresh">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $post->id }}">
                <div class="col-xxl-4 col-lg-4 col-md-4">
                    <v-uploader :simple-uploader="true" entity-type="cms_posts" entity-id="{{ $post->id }}"
                                uploader-text="آپلود تصویر شاخص" thumb-class="full-width" collection-name="image"
                                clear-media="0">
                    </v-uploader>
                </div>
            </form>
        </div>
    </div>
</div>
