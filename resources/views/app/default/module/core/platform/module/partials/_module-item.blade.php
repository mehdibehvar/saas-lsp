<div class="list-row">
    <div class="content">
        <div class="scrollable">
            @if(!empty($module->icon_class))
                <i class="icon {{$module->icon_class}}"></i>
            @else
                <i class="icon si-alert-circle-r"></i>
            @endif
            <div class="list-col">
                <span class="title md">{{ $module->name_fa }}</span>
                <small class="subtitle">{{ $module->name_en }}</small>
            </div>
            <div class="separator"></div>
            @if(!empty($module->parent_id))
                <div class="list-col sm">{{ 'والد: ' . $module->parent->name_en }}</div>
            @else
                <div class="list-col sm">ماژول اصلی</div>
            @endif
            @if($module->type)
                <div class="list-col sm">
                    @if($module->type->value == 'module')
                        <span class="badge-primary-light">{{ $module->type->toPersian() }}</span>
                    @elseif($module->type->value == 'sub_module')
                        <span class="badge-success-light">{{ $module->type->toPersian() }}</span>
                    @elseif($module->type->value == 'entity')
                        <span class="badge-secondary-light">{{ $module->type->toPersian() }}</span>
                    @endif
                </div>
            @endif
        </div>
        <div class="d-flex align-items-center">
            @if($module->type->value != 'entity')
                <form action="{{ route('platform.module.update', $module->id) }}" method="post"
                      data-jsc="ajax-form-onChange">
                    @csrf
                    <label class="btn btn-rounded sm ms-4">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" class="switch" name="is_active" value="1"
                               @if($module->is_active) checked="checked" @endif>
                        فعال/غیرفعال
                    </label>
                </form>
            @endif
            <a href="{{ route('platform.module.edit', $module->id) }}"
               class="row-icon btn-circle sm si-edit-3"></a>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('platform.module.delete', ["module" => $module->id]) }}","backurl":"{{ route('platform.module.management') }}","header":"حذف ماژول","message":"آیا قصد دارید این ماژول را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
</div>
