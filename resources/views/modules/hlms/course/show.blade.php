@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content p-stable">
        @relativeInclude('show-partials.accordion')
        <section class="transparent" id="lesson_sections">
            <section class="transparent">
                <div class="header p-0 bg-transparent">
                    <span class="t-title lg">{{ $lesson->name_fa }}</span>
                    @php($mark = $lesson->bookmarks()->where('user_id', '=', auth()->id())->first())
                    @if($mark)
                        <button type="button" data-jsc="modal#action-modal"
                                data-modal='{"action":"{{ route('core.bookmark.unmark', ['bookmark' => $mark->id]) }}","header":"حذف بوکمارک","message":"آیا می خواهید این درس را از لیست بوکمارک حذف کنید؟","btn":"حذف"}'
                                class="btn-circle me-auto si-bookmark-plus"></button>
                    @else
                        <button type="button" data-jsc="modal#bookmark"
                                class="btn-circle me-auto si-bookmark-plus-r"></button>
                    @endif
                </div>
            </section>
            @foreach($sections as $section)
                @relativeInclude('show-partials.section-content')
            @endforeach

        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    <form method="POST" class="modal md" id="bookmark" action="{{ route('core.bookmark.mark') }}"
          data-jsc="ajax-form" data-after-success="refresh" style="display: none;">
        @csrf
        <input type="hidden" name="entity_type" value="{{ base64_encode(\App\Modules\HLMS\Entities\Lesson::class) }}">
        <input type="hidden" name="entity_id" value="{{ $lesson->id }}">

        <div class="card mb-0">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن این درس به لیست بوکمارک</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                <label for="note">یادداشت</label>
                <textarea rows="2" id="note" name="note"></textarea>
            </div>
            <div class="footer">
                <button class="btn-primary">ذخیره</button>
            </div>
        </div>

    </form>
    <form method="POST" class="modal sm" id="next_section"
          action="{{ route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id]) }}"
          data-jsc="ajax-form" data-after-success="append" style="display: none;">
        @csrf
        <input type="hidden" name="backurl" value="">

        <div class="card mb-0">
            <div class="header">
                <div class="content-header">تکمیل جلسه</div>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <p class="content">آیا اطمینان دارید؟</p>
            </div>
            <div class="footer ms-auto">
                <button class="btn btn-outline-danger">حذف</button>
            </div>
        </div>
    </form>
@endsection

@section('footer')
    @include('Script::apexcharts')
    <script>

        $(document).ready(function () {
            let grid_items_gap = 16;
            let grid_item_min_width = 160;
            let grid_items = document.querySelector('.card-grid-info');
            let grid_items_class = $('.card-grid-info');

            check_grid_items()

            window.addEventListener('resize', function(event){
                check_grid_items()
            });
            document.addEventListener('click', function(event){
                setTimeout(function() {
                    if (event.target.classList.contains('card-grid-info') || $(event.target).parents(".card-grid-info").length) {

                    } else {
                        check_grid_items()
                    }
                }, 1000);

            });

            function check_grid_items(){
                $(grid_items_class).find(".content").remove()
                let width = grid_items.offsetWidth;
                let number = Math.floor((width+grid_items_gap)/(grid_item_min_width+grid_items_gap));
                grid_items_class.attr('data-row-items',number);
                let counter = 1 ;
                let row = 1;
                $(grid_items.children).each(function () {
                    $(this).removeAttr('class');
                    $(this).attr('data-row', row);
                    $(this).attr('data-item', counter);
                    if(counter === number ){
                        counter = 1;
                        row = row+1;
                    }else{
                        counter++;
                    }
                });
            }

            $(grid_items).on("click", "div", function (event) {
                $(grid_items_class).find("*").removeClass('active').removeClass('last')
                $(grid_items_class).find(".content").remove()
                $(this).addClass('active')
                let row_items = $(grid_items_class).find("[data-row='"+$(this).attr('data-row')+"']")
                row_items.last().addClass('last')
                let last_item = $(grid_items).find('.last')
                let item_width = last_item.outerWidth(true)
                let triangle = (item_width * ($(this).attr('data-item') - .5)) + (grid_items_gap * ($(this).attr('data-item') - 1)) - 10
                $("<div class='content'>" +
                    "<span class='paragraph'>" +
                    $(this).attr('data-content') +
                    "</span>" +
                    "<span class='info'>" +
                    "<span class='subtitle'><i class='si-star'></i>"+$(this).attr('data-star')+"</span>" +
                    "<span class='subtitle'><i class='si-comment-2'></i>"+$(this).attr('data-comment')+"</span>" +
                    "</span>" +
                    "<span class='triangle' style='right:"+triangle+"px'></span>" +
                    "</div>").insertAfter($(last_item));
            });
        });

        let pie_chart_options = {
            color:["#269ffb","#26e7a5","#FEB019","#FF4560"],
            series: [44, 55, 13, 43],
            chart: {
                width: 500,
                type: 'pie',
                fontFamily: 'iransansx-fanum',
            },
            labels: [' صد در صد', 'هنوز تصمیم نگرفتم', 'متوجه نشدم', ' نخواندم هنوز'],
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
        let pie_chart = new ApexCharts(document.querySelector("#pie-chart"), pie_chart_options);
        pie_chart.render();

        let bar_chart_options = {
            series: [{
                name: '',
                color: '#008ffb',
                data: ['44','5','14','89','136','54','3','52','72','13',]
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
                categories: [
                    'گزینه ۱','گزینه ۲','گزینه ۳','گزینه ۴','گزینه ۵','گزینه ۶','گزینه ۷','گزینه ۸','گزینه ۹','گزینه ۱۰'
                ],
            },
            tooltip: {
                y:{
                    formatter: function (val) {
                        return "انتخاب: "+ val + " نفر"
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
        let bar_chart = new ApexCharts(document.querySelector("#bar-chart"), bar_chart_options);
        bar_chart.render();

    </script>
@endsection
