<div class="row mx-0">
    @foreach($modules as $module)
        @relativeInclude('_module-item', ['module' => $module])
    @endforeach
</div>
