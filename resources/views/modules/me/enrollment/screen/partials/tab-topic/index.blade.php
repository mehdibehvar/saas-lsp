<div class="tab-content pt-2 pt-lg-4 padding-bottom">
    <div class="row padding-x mb-4">
        @relativeInclude('partials._header')
        @relativeInclude('partials._form-add')
    </div>
    @for($i=0;$i<=30;$i++)
        @relativeInclude('partials._topic-item')
    @endfor
</div>
