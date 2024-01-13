<div class="tab-content active">
    @relativeInclude('partials._video')
    <div class="padding">
        @relativeInclude('partials._content')
        @if(!empty($startItemTransformer['item']->attachments->whereNotIn('type', [\App\Core\Attachment\Enums\AttachmentType::MAIN_VIDEO])->toArray()))
            @relativeInclude('partials._attachment')
        @endif
    </div>
</div>
