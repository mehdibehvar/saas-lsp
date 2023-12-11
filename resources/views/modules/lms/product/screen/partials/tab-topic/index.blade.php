<div class="tab-content pt-2 pt-lg-4 padding-bottom">
    <div class="row padding-x mb-4 align-items-center">
        @relativeInclude('partials._header')
        @relativeInclude('partials._form-add')
    </div>
    @foreach($startItemTransformer['topics'] as $topic)
        @relativeInclude('partials._topic-item')
    @endforeach
</div>
