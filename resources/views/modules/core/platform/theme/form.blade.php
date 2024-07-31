@extends('layouts.base')
@php($title = isset($theme) ? 'ویرایش تم' : 'افزودن تم')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('platform.theme.list') => 'تنظیمات ظاهری', $title])
    @endcomponent
@endsection
@section('content')
    <style>
        :root {
            /*colors*/
            --primary: #1273EB;
            --primary-90: #2a81ed;
            --primary-85: #3688ee;
            --primary-70: #599df1;
            --primary-60: #71abf3;
            --primary-50: #89b9f5;
            --primary-40: #a0c7f7;
            --primary-30: #b8d5f9;
            --primary-20: #d0e3fb;
            --primary-15: #dbeafc;
            --primary-13: #e0edfc;
            --primary-10: #e7f1fd;
            --primary-7: #eef5fe;
            --primary-5: #f3f8fe;
            --primary-3: #f8fbfe;
            --primary-2: #fafcff;
            --primary-1: #fdfeff;
            --secondary: #08192B;
            --secondary-90: #213040;
            --secondary-85: #2d3c4b;
            --secondary-70: #525e6b;
            --secondary-60: #6b7580;
            --secondary-50: #848c95;
            --secondary-40: #9ca3aa;
            --secondary-30: #b5babf;
            --secondary-20: #ced1d5;
            --secondary-15: #dadddf;
            --secondary-13: #dfe1e3;
            --secondary-10: #e6e8ea;
            --secondary-7: #eeeff0;
            --secondary-5: #f3f4f4;
            --secondary-3: #f8f8f9;
            --secondary-2: #fafafb;
            --secondary-1: #fdfdfd;
            --success: #2bc48a;
            --success-90: #40ca96;
            --success-85: #4bcd9c;
            --success-70: #6bd6ad;
            --success-60: #80dcb9;
            --success-50: #95e2c5;
            --success-40: #aae7d0;
            --success-30: #bfeddc;
            --success-20: #d5f3e8;
            --success-15: #dff6ed;
            --success-13: #e3f7f0;
            --success-10: #eaf9f3;
            --success-7: #f0fbf7;
            --success-5: #f4fcf9;
            --success-3: #f9fdfb;
            --success-2: #fbfefd;
            --success-1: #fdfefe;
            --warning: #FCA120;
            --warning-90: #fcaa36;
            --warning-85: #fcaf41;
            --warning-70: #fdbd63;
            --warning-60: #fdc779;
            --warning-50: #fed090;
            --warning-40: #fed9a6;
            --warning-30: #fee3bc;
            --warning-20: #feecd2;
            --warning-15: #fff1de;
            --warning-13: #fff3e2;
            --warning-10: #fff6e9;
            --warning-7: #fff8ef;
            --warning-5: #fffaf4;
            --warning-3: #fffcf8;
            --warning-2: #fffdfb;
            --warning-1: #fffefd;
            --danger: #FB5252;
            --danger-90: #fb6363;
            --danger-85: #fc6c6c;
            --danger-70: #fc8686;
            --danger-60: #fd9797;
            --danger-50: #fda9a9;
            --danger-40: #fdbaba;
            --danger-30: #fecbcb;
            --danger-20: #fedcdc;
            --danger-15: #fee5e5;
            --danger-13: #fee9e9;
            --danger-10: #ffeeee;
            --danger-7: #fff3f3;
            --danger-5: #fff6f6;
            --danger-3: snow;
            --danger-2: #fffcfc;
            --danger-1: #fffdfd;

            /*base*/
            --base-color: var({{ $theme->variables->base_color ?? '--secondary' }});
            --base-bg: var({{ $theme->variables->base_bg ?? '--primary-7' }});
            --base-gutter: {{ $theme->variables->base_gutter ?? '1rem' }};
            --stickybar-bg: var({{ $theme->variables->stickybar_bg ?? '--primary-15' }});
            --stickybar-item-color: var({{ $theme->variables->stickybar_item_color ?? '--base-color' }});
            --stickybar-item-color-hover: var({{ $theme->variables->stickybar_item_color_hover ?? '--base-color' }});
            --stickybar-item-bg-hover: var({{ $theme->variables->stickybar_item_bg_hover ?? '--primary-30' }});
            --sidebar-accordion-label-color: var({{ $theme->variables->sidebar_accordion_label_color ?? '--secondary-50' }});
            --sidebar-accordion-label-color-hover: var({{ $theme->variables->sidebar_accordion_label_color_hover ?? '--secondary' }});
            --sidebar-accordion-links-color: var({{ $theme->variables->sidebar_accordion_links_color ?? '--secondary' }});
            --sidebar-accordion-links-radius: {{ $theme->variables->sidebar_accordion_links_radius ?? '20px' }};
            --sidebar-accordion-links-bg-hover: {{ $theme->variables->sidebar_accordion_links_bg_hover ?? 'white' }};
            --sidebar-accordion-links-hover-icon-color: var({{ $theme->variables->sidebar_accordion_links_hover_icon_color ?? '--primary' }});
            --section-bg: {{ $theme->variables->section_bg ?? 'white' }};
            --auth-bg: var({{ $theme->variables->auth_bg ?? '--secondary' }});
            --auth-bg-over: var({{ $theme->variables->auth_bg_over ?? '--primary' }});
            --btn-radius: {{ $theme->variables->btn_radius ?? '4px' }};
            --input-radius: {{ $theme->variables->input_radius ?? '4px' }};
        }
    </style>

    <div class="dash-content">
        <form class="row px-2" data-jsc="ajax-form" method="post" data-after-success="refresh"
              action="{{ isset($theme) ? safe_route('platform.theme.update', $theme->id) : safe_route('platform.theme.store') }}">
            @csrf
            <div class="col-12 ">
                <section>
                    <div class="header p-0 card-info position-relative">
                        <div class="item active">
                            <i class="icon si-brush"></i>
                            <div class="text">
                                <span class="title">اطلاعات تم</span>
                            </div>
                        </div>
                    </div>
                    <div class="content padding">
                        @relativeInclude('partials.basic-form')
                    </div>
                </section>
            </div>
            <div class="col-md-6 col-12 mb-4">
                <section>
                    <div class="header p-0 card-info position-relative">
                        <div class="item active">
                            <i class="icon si-brush"></i>
                            <div class="text">
                                <span class="title">پیشنمایش تم</span>
                            </div>
                        </div>
                    </div>
                    <div class="content padding">
                        @relativeInclude('partials.preview')
                    </div>
                </section>
            </div>
            <div class="col-md-6 col-12 mb-4">
                <section>
                    <div class="header p-0 card-info">
                        <div class="item active">
                            <i class="icon si-edit-3"></i>
                            <div class="text">
                                <span class="title">ویرایش</span>
                            </div>
                        </div>
                    </div>
                    <div class="content padding">
                        @relativeInclude('partials.style-form')
                    </div>
                </section>
            </div>
        </form>
    </div>

@endsection
@section('footer')
    @include('Script::date-picker')
    <script type="module">
        var r = document.querySelector(':root'),
            rs = getComputedStyle(r);

        var mix = function (color_1, color_2, weight) {
            function d2h(d) {
                return d.toString(16);
            }  // convert a decimal value to hex
            function h2d(h) {
                return parseInt(h, 16);
            } // convert a hex value to decimal

            weight = (typeof (weight) !== 'undefined') ? weight : 50; // set the weight to 50%, if that argument is omitted

            var color = "#";

            for (var i = 0; i <= 5; i += 2) { // loop through each of the 3 hex pairs—red, green, and blue
                var v1 = h2d(color_1.substr(i, 2)), // extract the current pairs
                    v2 = h2d(color_2.substr(i, 2)),


                    // combine the current pairs from each source color, according to the specified weight
                    val = d2h(Math.floor(v2 + (v1 - v2) * (weight / 100.0)));

                while (val.length < 2) {
                    val = '0' + val;
                } // prepend a '0' if val results in a single digit

                color += val; // concatenate val to our new color string
            }

            return color; // PROFIT!
        };

        var setColor = function (name, color) {
            let white = 'ffffff',
                code = color.replace('#', '')

            r.style.setProperty('--' + name, color);
            r.style.setProperty('--' + name + '-90', mix(code, white, 90));
            $('input[name=' + name + '_90]').val(mix(code, white, 90));
            r.style.setProperty('--' + name + '-85', mix(code, white, 85));
            $('input[name=' + name + '_85]').val(mix(code, white, 85));
            r.style.setProperty('--' + name + '-70', mix(code, white, 70));
            $('input[name=' + name + '_70]').val(mix(code, white, 70));
            r.style.setProperty('--' + name + '-60', mix(code, white, 60));
            $('input[name=' + name + '_60]').val(mix(code, white, 60));
            r.style.setProperty('--' + name + '-50', mix(code, white, 50));
            $('input[name=' + name + '_50]').val(mix(code, white, 50));
            r.style.setProperty('--' + name + '-40', mix(code, white, 40));
            $('input[name=' + name + '_40]').val(mix(code, white, 40));
            r.style.setProperty('--' + name + '-30', mix(code, white, 30));
            $('input[name=' + name + '_30]').val(mix(code, white, 30));
            r.style.setProperty('--' + name + '-20', mix(code, white, 20));
            $('input[name=' + name + '_20]').val(mix(code, white, 20));
            r.style.setProperty('--' + name + '-15', mix(code, white, 15));
            $('input[name=' + name + '_15]').val(mix(code, white, 15));
            r.style.setProperty('--' + name + '-13', mix(code, white, 13));
            $('input[name=' + name + '_13]').val(mix(code, white, 13));
            r.style.setProperty('--' + name + '-10', mix(code, white, 10));
            $('input[name=' + name + '_10]').val(mix(code, white, 10));
            r.style.setProperty('--' + name + '-7', mix(code, white, 7));
            $('input[name=' + name + '_7]').val(mix(code, white, 7));
            r.style.setProperty('--' + name + '-5', mix(code, white, 5));
            $('input[name=' + name + '_5]').val(mix(code, white, 5));
            r.style.setProperty('--' + name + '-3', mix(code, white, 3));
            $('input[name=' + name + '_3]').val(mix(code, white, 3));
            r.style.setProperty('--' + name + '-2', mix(code, white, 2));
            $('input[name=' + name + '_2]').val(mix(code, white, 2));
            r.style.setProperty('--' + name + '-1', mix(code, white, 1));
            $('input[name=' + name + '_1]').val(mix(code, white, 1));
        };

        $(document).on('change', 'input.color', function () {
            let _this = $(this),
                color = _this.val()
            _this.parent().find('input[type=text]').val(color).trigger('change');
        });

        $(document).on('change', 'input.base-color', function () {
            let _this = $(this),
                color = $(this).val();

            _this.parent().find('.min-w-fit').val(color);
            setColor(_this.attr('name'), color);
        });

        $(document).on('change', 'select.option', function () {
            let _this = $(this),
                name = _this.attr('name'),
                color = $(this).val();
            name = name.replace(new RegExp("_", 'g'), '-')
            if (color.includes('--')) {
                color = 'var(' + color + ')';
            }

            _this.parent().find('label:last-child').css('background', color);
            r.style.setProperty('--' + name, color);
        });

        $(document).on('keyup', 'input.option-text', function () {
            let _this = $(this),
                name = _this.attr('name'),
                value = $(this).val();
            name = name.replace(new RegExp("_", 'g'), '-')

            r.style.setProperty('--' + name, value);
        });

        @isset($theme)
        $(document).ready(function () {
            setColor('primary', '{{ $theme->variables->primary }}');
            setColor('secondary', '{{ $theme->variables->secondary }}');
            setColor('success', '{{ $theme->variables->success }}');
            setColor('warning', '{{ $theme->variables->warning }}');
            setColor('danger', '{{ $theme->variables->danger }}');
        });
        @endisset
    </script>
@endsection
