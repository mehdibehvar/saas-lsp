@if(!isset($isUserParticipated) || !$isUserParticipated || !$question->do_shared)
    <div class="ratingbar" id="max_range_ratingbar_content">
        @php($maxRang = $question->payload['max_range'] ?? 10)
        @php($i = $maxRang)
        @while($i >= 1)
            <input type="radio" name="answers[{{ $question->id }}]" {{ isset($isUserParticipated) && $isUserParticipated ? 'disabled' : '' }}
                   {{ isset($userAnswer) && $userAnswer->answer == $i ? 'checked="checked"' : '' }}
                   value="{{ $i }}" {{ $i == $maxRang ? 'data-content='.($question->payload['right_tag'] ?? 'بیشترین') : '' }}
                {{ $i == 1 ? 'data-content='.($question->payload['left_tag'] ?? 'کمترین') : '' }}>
            @php(--$i)
        @endwhile
    </div>
@else
    <div class="">
        <div id="bar-chart-{{ $question->id }}"></div>
    </div>
    @push('scripts')
        <script type="module">
            $(document).ready(function () {
                let bar_chart_options = {
                    series: [{
                        name: '',
                        color: '#008ffb',
                        data: {!! json_encode(array_values($question->getLikertDataChart()), JSON_UNESCAPED_UNICODE) !!}
                    }],
                    chart: {
                        locales: [fa_local],
                        defaultLocale: 'fa',
                        fontFamily: 'iransansx-fanum',
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            dataLabels: {
                                total: {
                                    enabled: true,
                                    offsetX: 0,
                                    offsetY: -10,
                                    style: {
                                        fontSize: '13px',
                                        fontWeight: 900,
                                        marginBottom: '20px',
                                    }
                                }
                            }
                        },
                    },
                    xaxis: {
                        categories: {!! json_encode(array_keys($question->getLikertDataChart()), JSON_UNESCAPED_UNICODE) !!},
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return "انتخاب: " + val + " نفر"
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    legend: {
                        show: true,
                        position: 'bottom',
                        horizontalAlign: 'center',
                        fontSize: '14px',
                        markers: {
                            width: 12,
                            height: 12,
                            strokeWidth: 0,
                            strokeColor: '#fff',
                            fillColors: undefined,
                            radius: 12,
                            offsetX: 8,
                            offsetY: 0
                        },
                        itemMargin: {
                            horizontal: 16,
                            vertical: 14
                        },
                        onItemClick: {
                            toggleDataSeries: true
                        },
                        onItemHover: {
                            highlightDataSeries: true
                        },
                    },
                };
                let bar_chart = new ApexCharts(document.querySelector("#bar-chart-{{ $question->id }}"), bar_chart_options);
                bar_chart.render();
            });
        </script>
    @endpush
@endif
