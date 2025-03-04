@php
    $hooks = $data['HookIndexData']->result ?? [];
@endphp
<div class="list lg inline b-0 hoverable-list padding-top">
    @foreach ($hooks as $hook)
        <div class="justify-content-between">
            <div class="d-flex g-1">
                <i class="icon si-anchor"></i>
                <span>{{ $hook->title_fa }}</span>
            </div>
            @if ( $hook->status->value == \App\Modules\CMS\Enums\HookStatus::Published->value )
                <span class="dropdown left rtl border-radius-50 d-block">
                    <button class="row-icon btn-circle sm si-copy-r"></button>
                    <div class="menu xl p-2 gap-2">
                        @relativeInclude('._hooks-copy-btns',['hooks' => $hook])
                    </div>
                </span>
            @else
                <a href="{{ safe_route('cms.hook.edit', $hook->id) }}" class="d-flex gap-1">
                    <i class="icon si-external-link-r text-warning"></i>
                    {{ $hook->status->to_persian }}
                </a>
            @endif
        </div>
    @endforeach
    @if (sizeof($hooks) == 0)
        <span class="text-secondary-30 justify-content-center">
            <span>هیچ قلاب مرتبطی یافت نشد!</span>
        </span>
    @endif
</div>
