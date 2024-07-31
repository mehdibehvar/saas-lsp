<div class="tab-content active">
    @relativeInclude('partials._video')
    <div class="padding">
        @relativeInclude('partials._content')
        @if(!empty($startItemTransformer['item']->media->whereNotIn('collection_name', [\App\Core\Media\Enums\MediaCollectionEnum::VIDEO->value])->toArray()))
            @relativeInclude('partials._attachment')
        @endif
    </div>
</div>
