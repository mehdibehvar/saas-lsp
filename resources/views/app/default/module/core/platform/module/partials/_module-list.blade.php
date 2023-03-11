@foreach($modules as $module)
    @relativeInclude('_module-item', ['module' => $module])
@endforeach
