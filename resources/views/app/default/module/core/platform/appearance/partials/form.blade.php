<form class="row flex-column ajax-form" data-jsc="ajax-form" method="post" action="" data-after-success="refresh">
    <div class="col">
        <div class="line-separator first">اطلاعات تم</div>
    </div>
    <div class="row">
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>نام فارسی</label>
                <input type="text" name="name_fa" value="{{ $theme->name_fa ?? '' }}">
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <input type="text" class="ltr" name="name_fa" value="{{ $theme->name_en ?? '' }}">
                <label class="ltr">نام انگلیسی</label>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="input-group">
                <label>مود تم</label>
                <select name="type" id="type" class="sm">
                    @foreach(\App\Core\Platform\Enums\ThemeMode::cases() as $mode)
                        <option value="{{ $mode->value }}"
                            {{ isset($theme) && $theme->mode == $mode->value ? 'selected' : '' }}>{{ $mode->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="line-separator first">رنگ‌های پایه</div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label>primary</label>
            <input type="color" class="min-w-fit color" style="max-width: 46px" value="{{ $theme->variables->primary ?? '#2978a0' }}">
            <input type="text" class="base-color" name="primary" value="{{ $theme->variables->primary ?? '#2978a0' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label>secondary</label>
            <input type="color" class="min-w-fit color" style="max-width: 46px" value="{{ $theme->variables->secondary ?? '#253031' }}">
            <input type="text" class="base-color" name="secondary" value="{{ $theme->variables->secondary ?? '#253031' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label>success</label>
            <input type="color" class="min-w-fit color" style="max-width: 46px" value="{{ $theme->variables->success ?? '#315659' }}">
            <input type="text" class="base-color" name="success" value="{{ $theme->variables->success ?? '#315659' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label>warning</label>
            <input type="color" class="min-w-fit color" style="max-width: 46px" value="{{ $theme->variables->warning ?? '#bcab79' }}">
            <input type="text" class="base-color" name="warning" value="{{ $theme->variables->warning ?? '#bcab79' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label>danger</label>
            <input type="color" class="min-w-fit" style="max-width: 46px" value="{{ $theme->variables->danger ?? '#bc7979' }}">
            <input type="text" class="color" name="danger" value="{{ $theme->variables->danger ?? '#bc7979' }}">
        </div>
    </div>
    <div class="col">
        <div class="line-separator">تنظیمات ظاهری</div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">base background</label>
            @relativeInclude('select-color', ['name' => 'base_bg', 'value' => $theme->variables->base_bg ?? '--primary-7'])
            <label style="background: var(--base-bg);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">base color</label>
            @relativeInclude('select-color', ['name' => 'base_color', 'value' => $theme->variables->base_color ?? '--secondary'])
            <label style="background: var(--base-color);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">stickybar background</label>
            @relativeInclude('select-color', ['name' => 'stickybar_bg', 'value' => $theme->variables->stickybar_bg ?? '--primary-15'])
            <label style="background: var(--stickybar-bg);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">stickybar item color</label>
            @relativeInclude('select-color', ['name' => 'stickybar_item_color', 'value' => $theme->variables->stickybar_item_color ?? '--secondary'])
            <label style="background: var(--stickybar-item-color);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">stickybar item color hover</label>
            @relativeInclude('select-color', ['name' => 'stickybar_item_color_hover', 'value' => $theme->variables->stickybar_item_color_hover ??
            '--secondary'])
            <label style="background: var(--stickybar-item-color-hover);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">stickybar item bg hover</label>
            @relativeInclude('select-color', ['name' => 'stickybar_item_bg_hover', 'value' => $theme->variables->stickybar_item_bg_hover ?? '--primary-30'])
            <label style="background: var(--stickybar-item-bg-hover);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar background</label>
            @relativeInclude('select-color', ['name' => 'sidebar_bg', 'value' => $theme->variables->sidebar_bg ?? '--primary-7'])
            <label style="background: var(--sidebar-bg);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar accordion label color</label>
            @relativeInclude('select-color', ['name' => 'sidebar_accordion_label_color', 'value' => $theme->variables->sidebar_accordion_label_color ??
            '--secondary-50'])
            <label style="background: var(--sidebar-accordion-label-color);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar accordion label color hover</label>
            @relativeInclude('select-color', ['name' => 'sidebar_accordion_label_color_hover', 'value' => $theme->variables->sidebar_accordion_label_color_hover
            ?? '--secondary'])
            <label style="background: var(--sidebar-accordion-label-color-hover);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar accordion links color</label>
            @relativeInclude('select-color', ['name' => 'sidebar_accordion_link_color', 'value' => $theme->variables->sidebar_accordion_link_color ??
            '--secondary'])
            <label style="background: var(--sidebar-accordion-links-color);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar accordion links bg hover</label>
            @relativeInclude('select-color', ['name' => 'sidebar_accordion_links_bg_hover', 'value' => $theme->variables->sidebar_accordion_links_bg_hover ??
            'white'])
            <label style="background: var(--sidebar-accordion-links-bg-hover);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar accordion links hover icon color</label>
            @relativeInclude('select-color', ['name' => 'sidebar_accordion_links_hover_icon_color', 'value' =>
            $theme->variables->sidebar_accordion_links_hover_icon_color ?? '--primary'])
            <label style="background: var(--sidebar-accordion-links-hover-icon-color);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">section background</label>
            @relativeInclude('select-color', ['name' => 'section_bg', 'value' => $theme->variables->section_bg ?? 'white'])
            <label style="background: var(--section-bg);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">auth background</label>
            @relativeInclude('select-color', ['name' => 'auth_bg', 'value' => $theme->variables->auth_bg ?? '--secondary'])
            <label style="background: var(--auth-bg);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">auth background over</label>
            @relativeInclude('select-color', ['name' => 'auth_bg_over', 'value' => $theme->variables->auth_bg_over ?? '--primary'])
            <label style="background: var(--auth-bg-over);flex-grow: 1;"></label>
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">base radius & gutter</label>
            <input name="base_gutter" class="option-text" type="text" value="{{ $theme->variables->base_gutter ?? '1rem' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">btn radius</label>
            <input name="btn_radius" class="option-text" type="text" value="{{ $theme->variables->btn_radius ?? '4px' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">input radius</label>
            <input name="input_radius" class="option-text" type="text" value="{{ $theme->variables->input_radius ?? '4px' }}">
        </div>
    </div>
    <div class="col">
        <div class="input-group ltr">
            <label class="w-50 fs-15">sidebar accordion links radius</label>
            <input name="sidebar_accordion_links_radius" class="option-text" type="text"
                   value="{{ $theme->variables->sidebar_accordion_links_radius ?? '20px' }}">
        </div>
    </div>
    <div class="col">
        <button type="submit" class="btn-primary px-5 float-start mt-4">ذخیره</button>
    </div>
</form>
