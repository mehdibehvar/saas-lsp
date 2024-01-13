@extends('layouts.base')
@section('title', 'Charts')
@section('header')
@endsection
@section('content')
    <div class="dash-content">
        <section class="transparent">
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">Scatter – Datetime</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="scatter_datetime"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">stepline</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="stepline"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">line with data labels</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="line_with_data_labels"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">spline</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="spline"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">dumbbell chart options</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="dumbbell_chart"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">stacked columns</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="stacked_columns"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">column charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="column_charts_basic"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">column with markers</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="column_with_markers"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">Stacked bars 100</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="Stacked_bars_100"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">stacked bar</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="stacked_bar"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">bar with markers</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="bar_with_markers"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">mixed charts line column</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="mixed_charts_line_column"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">heatmap charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="heatmap_charts_basic"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">heatmap charts rounded</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="heatmap_charts_rounded"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radial bar charts multiple</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radial_bar_charts_multiple"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radial bar charts custom angle circle</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radial_bar_charts_custom_angle_circle"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">pie charts simple donut</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-5">
                            <div id="pie_charts_simple_donut"></div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radar charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radar_charts_basic"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">radar multiple series</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="radar_multiple_series"></div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">polar area charts basic</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="row">
                        <div class="col-lg-7">
                            <div id="polar_area_charts_basic"></div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item w-100">
                        <div class="text">
                            <span class="title justify-content-end">line charts missing null values</span>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div id="line_charts_missing_null_values"></div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
 <script src="{{ Vite::asset('resources/assets/js/charts/chartsBlade.js')}}" type="module"></script>
@endsection
