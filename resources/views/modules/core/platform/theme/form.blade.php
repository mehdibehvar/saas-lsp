@extends('layouts.base')
@php($title = isset($theme) ? 'ویرایش تم' : 'افزودن تم')
@section('title', $title)
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('platform.theme.list') => 'تم‌‌های سیستم', $title])
    @endcomponent
@endsection
@section('content')
    <style>
        :root {
            /*colors*/
            --primary: #2978a0;
            --primary-85: #498cae;
            --primary-70: #69a1bd;
            --primary-60: #7faec6;
            --primary-50: #94bcd0;
            --primary-40: #a9c9d9;
            --primary-30: #bfd7e3;
            --primary-20: #d4e4ec;
            --primary-15: #dfebf1;
            --primary-10: #eaf2f6;
            --primary-7: #f0f6f8;
            --primary-5: #f4f8fa;
            --primary-3: #f9fbfc;
            --primary-2: #fbfcfd;
            --primary-1: #fdfefe;
            --secondary: #253031;
            --secondary-85: #464f50;
            --secondary-70: #666e6f;
            --secondary-60: #7c8383;
            --secondary-50: #929898;
            --secondary-40: #a8acad;
            --secondary-30: #bec1c1;
            --secondary-20: #d3d6d6;
            --secondary-15: #dee0e0;
            --secondary-10: #e9eaea;
            --secondary-7: #f0f1f1;
            --secondary-5: #f4f5f5;
            --secondary-3: #f8f9f9;
            --secondary-2: #fbfbfb;
            --secondary-1: #fdfdfd;
            --success: #315659;
            --success-85: #506f72;
            --success-70: #6f898b;
            --success-60: #839a9b;
            --success-50: #98abac;
            --success-40: #adbbbd;
            --success-30: #c1cccd;
            --success-20: #d6ddde;
            --success-15: #e0e6e6;
            --success-10: #eaeeee;
            --success-7: #f1f3f3;
            --success-5: #f5f7f7;
            --success-3: #f9fafa;
            --success-2: #fbfcfc;
            --success-1: #fdfdfd;
            --warning: #BCAB79;
            --warning-85: #c6b88d;
            --warning-70: #d0c4a1;
            --warning-60: #d7cdaf;
            --warning-50: #ded5bc;
            --warning-40: #e4ddc9;
            --warning-30: #ebe6d7;
            --warning-20: #f2eee4;
            --warning-15: #f5f2eb;
            --warning-10: #f8f7f2;
            --warning-7: #faf9f6;
            --warning-5: #fcfbf8;
            --warning-3: #fdfcfb;
            --warning-2: #fefdfc;
            --warning-1: #fefefe;
            --danger: #bc7979;
            --danger-85: #c68d8d;
            --danger-70: #d0a1a1;
            --danger-60: #d7afaf;
            --danger-50: #debcbc;
            --danger-40: #e4c9c9;
            --danger-30: #ebd7d7;
            --danger-20: #f2e4e4;
            --danger-15: #f5ebeb;
            --danger-10: #f8f2f2;
            --danger-7: #faf6f6;
            --danger-5: #fcf8f8;
            --danger-3: #fdfbfb;
            --danger-2: #fefcfc;
            --danger-1: #fefefe;

            /*base*/
            --base-color: var({{ $theme->variables->base_color ?? '--secondary' }});
            --base-bg: var({{ $theme->variables->base_bg ?? '--primary-7' }});
            --base-gutter: {{ $theme->variables->base_gutter ?? '1rem' }};
            --stickybar-bg: var({{ $theme->variables->stickybar_bg ?? '--primary-15' }});
            --stickybar-item-color: var({{ $theme->variables->stickybar_item_color ?? '--base-color' }});
            --stickybar-item-color-hover: var({{ $theme->variables->stickybar_item_color_hover ?? '--base-color' }});
            --stickybar-item-bg-hover: var({{ $theme->variables->stickybar_item_bg_hover ?? '--primary-30' }});
            --sidebar-bg: var({{ $theme->variables->sidebar_bg ?? '--primary-7' }});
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
              action="{{ isset($theme) ? route('platform.theme.update', $theme->id) : route('platform.theme.store') }}">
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
    <script>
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
