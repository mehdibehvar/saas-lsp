<h4 class="t-title md padding-x mt-5 mb-2">پیوست‌ها</h4>
@foreach($startItemTransformer['item']->getMedia('*') as $media)
    @if($media->collection_name != \App\Core\Media\Enums\MediaCollectionEnum::VIDEO->value)
        <a href="{{ $media->full_path_url }}" class="list-row" target="_blank">
            <div class="content">
                <i class="icon sm si-file-text-r"></i>
                <span class="title">{{ $media->title }}</span>
                <small
                    class="subtitle me-auto ltr">{{ $media->humanReadableSize }}</small>
            </div>
        </a>
    @endif
@endforeach
