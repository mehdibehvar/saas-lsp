@if(!isset($isUserParticipated) || !$isUserParticipated || !$question->do_shared)
    @isset($question->payload['options'])
        @foreach($question->payload['options'] as $key => $option)
            @php($uniqueID = rand(100, 999))
            <div class="col-12 option">
                <input type="checkbox" id="option_{{ $uniqueID }}" {{ isset($isUserParticipated) && $isUserParticipated ? 'disabled' : '' }}
                {{ isset($userAnswer) && in_array(($option['text'] ?? ''), (array)$userAnswer->answer) ? 'checked' : '' }}
                name="answers[{{ $question->id }}][]" value="{{ $option['text'] ?? '' }}">
                <label style="vertical-align: 3px"
                       for="option_{{ $uniqueID }}">{{ $option['text'] ?? '' }}</label>
            </div>
        @endforeach
    @endisset
@else
    <div class="">
        <div id="pie-chart-{{ $question->id }}"></div>
    </div> 
    @push('scripts')
        <script type="module">
            $(document).ready(function () {
                let pie_chart_options = {
                    color: ["#269ffb", "#26e7a5", "#FEB019", "#FF4560"],
                    series: {!! json_encode(array_values($question->getMultiChoiceDataChart()), JSON_UNESCAPED_UNICODE) !!},
                    chart: {
                        width: 500,
                        type: 'pie',
                        fontFamily: 'iransansx-fanum',
                    },
                    labels: {!! json_encode(array_keys($question->getMultiChoiceDataChart()), JSON_UNESCAPED_UNICODE) !!},
                    legend: {
                        show: true,
                        position: 'right',
                        horizontalAlign: 'center',
                        fontSize: '14px',
                        width: 200,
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
                            vertical: 6
                        },
                        onItemClick: {
                            toggleDataSeries: true
                        },
                        onItemHover: {
                            highlightDataSeries: true
                        },
                    }
                };
                let pie_chart = new ApexCharts(document.querySelector("#pie-chart-{{ $question->id }}"), pie_chart_options);
                pie_chart.render();
            });
        </script>
    @endpush
@endif

