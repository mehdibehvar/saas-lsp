<div class="nestable">
    <div class="list-row sm grid">
        <div class="content {{ $module->children->count() > 0 ? 'nestable-collapse-toggle' : '' }}">
            <div class="scrollable">
                @if(!empty($module->icon_class))
                    <i class="icon {{ $module->icon_class }}"></i>
                @else
                    <i class="icon si-alert-circle-r"></i>
                @endif
                <div class="list-col">
                    <div class="title md">
                        <span class="text-{{ $module->type->toClass() }}">{{ $module->type->toPersian() }}:</span>
                        <span>{{ $module->name_fa }}</span>
                    </div>
                    <small class="subtitle">{{ $module->name_en }}</small>
                </div>
                <div class="separator"></div>
            </div>
            <div class="d-flex align-items-center">
                @if($module->type->isModule())
                    <form action="{{ safe_route('platform.module.update', $module->id) }}" method="post"
                          data-jsc="ajax-form-onChange">
                        @csrf
                        <label class="btn btn-rounded sm ms-4">
                            <input type="hidden" name="is_expanded" value="0">
                            <input type="checkbox" class="switch" name="is_expanded" value="1"
                                   @if($module->is_expanded) checked="checked" @endif>
                            باز شده
                        </label>
                    </form>
                @endif
                @if(!$module->type->isEntity())
                    <form action="{{ safe_route('platform.module.update', $module->id) }}" method="post"
                          data-jsc="ajax-form-onChange">
                        @csrf
                        <label class="btn btn-rounded sm ms-4">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="switch" name="is_active" value="1"
                                   @if($module->is_active) checked="checked" @endif>
                            فعال
                        </label>
                    </form>
                @endif
                @if($module->children->count() > 0)
                    <span class="row-icon btn-circle sm si-arrow-bottom-circle"></span>
                @else
                    <span class="row-icon btn-circle sm si-arrow-bottom-circle-r"></span>
                @endif
                <a href="{{ safe_route('platform.module.edit', $module->id) }}"
                   class="row-icon btn-circle sm si-edit-3"></a>
            </div>
        </div>
    </div>
    @if($module->children->count() > 0)
        @foreach($module->children as $child)
            @relativeInclude('_module-item', ['module' => $child])
        @endforeach
    @endif
</div>
