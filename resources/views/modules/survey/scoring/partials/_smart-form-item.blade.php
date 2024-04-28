<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <span class="title lg"><span
                        class="ps-1">{{ $loop->iteration . " )" }}</span>{{ $item->title }}</span>
            </div>
        </div>
        <span class="row-icon btn-circle sm si-chevron-down-r" data-jsc="footer.footedit"></span>
    </div>
    <div class="footer footedit" style="display: none;">
        <form method="post" action="{{safe_route('survey.scoring.update',$survey->id)}}" novalidate
              data-jsc="ajax-form" data-after-success="reset"
              class="card-inline table-responsive-all pt-0">
            @csrf
            <table class="bordered hoverless hover-focuss header-nowrap-fix text-center bg-white">
                <caption class="mt-neg-10 bg-white pt-3 pb-2">
                    <i class="si-star position-relative top-pos-7 fs-24 ps-1 text-secondary-50"></i>
                    در این بخش شما می‌توانید اهمیت و امتیاز انتخاب هر گزینه را برای کاندیدای پرسشنامه (بین ۰ تا ۱۰)
                    تعیین نمایید.
                </caption>
                <thead>
                <tr>
                    <td class="py-3 px-4 text-end">کاندیدا</td>
                    @if($survey->candidates()->count()>0)
                        @forelse($survey->candidates()->get() as $candidate)
                            <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                                title="{{$candidate->title}}">{{ Str::limit($candidate->title, 40) }}</td>
                        @empty
                        @endforelse
                    @endif
                </tr>
                </thead>
                <tbody>
                @if($item->options()->count()>0)
                    @forelse($item->options()->get() as $option)
                        <tr>
                            <th class="px-4 text-end">{{$option->title}}</th>
                            @if(!is_null($option->candidates_values) && count($option->candidates_values)>0)
                                @forelse($option->candidates_values as $value)
                                    <td class="p-1">
                                        <div class="input-range
                                        @if($value['value']>=0 && $value['value']<=3)
                                        low
                                        @elseif($value['value']>=4 && $value['value']<=7)
                                        medium
                                        @else
                                        high
                                        @endif
                                        ">

                                            <span class="arrow si-chevron-right-r plus"></span>
                                            <span class="value">{{$value['value']}}</span>
                                            <span class="arrow si-chevron-left-r minus"></span>
                                            <input type="hidden" name="options[{{$option->id}}][{{$value['id']}}][id]"
                                                   value="{{$value['id']}}">
                                            <input type="number"
                                                   name="options[{{$option->id}}][{{$value['id']}}][value]" min="1"
                                                   max="10"
                                                   value="{{$value['value']}}" step="1">
                                        </div>
                                    </td>
                                @empty
                                @endforelse
                            @else
                                @forelse($survey->candidates()->get() as $candidate)
                                    <td class="p-1">
                                        <div class="input-range low">
                                            <span class="arrow si-chevron-right-r plus"></span>
                                            <span class="value">0</span>
                                            <span class="arrow si-chevron-left-r minus"></span>
                                            <input type="hidden" name="options[{{$option->id}}][{{$candidate->id}}][id]"
                                                   value="{{$candidate->id}}">
                                            <input type="number"
                                                   name="options[{{$option->id}}][{{$candidate->id}}][value]"
                                                   min="1" max="10"
                                                   value="0"
                                                   step="1">
                                        </div>
                                    </td>
                                @empty
                                @endforelse
                            @endif
                        </tr>
                    @empty
                    @endforelse
                @endif
                </tbody>
            </table>

            <button class="btn-primary px-5 me-auto" type="submit">ذخیره</button>
        </form>
    </div>
</div>
@section('footer')

    <script type="module">
        $(function () {
            $('.plus').click(function () {
                let inputSpan = $(this).parent().find('span.value:first');
                let inputRange = $(this).parent().find('input[type=number]').first();
                let score = parseInt(inputSpan.text());
                if (score < 10) {
                    let newScore = score + 1;
                    inputSpan.text(newScore.toString());
                    inputRange.val(newScore);
                    addRangeClass($(this),newScore);
                }
            });
            $('.minus').click(function () {
                let inputSpan = $(this).parent().find('span.value:first');
                let inputRange = $(this).parent().find('input[type=number]').first();
                let score = parseInt(inputSpan.text());

                if (score > 0) {
                    let newScore = score - 1;
                    inputSpan.text(newScore.toString());
                    inputRange.val(newScore);
                    addRangeClass($(this),newScore);
                }
            });
            function addRangeClass(element,val){
                let parent = element.parent();
                if (val >=0 && val <=3){
                    parent.removeClass('medium');
                    parent.removeClass('high');
                    parent.addClass('low');
                }
                else if (val >=4 && val <=7){
                    parent.removeClass('low');
                    parent.removeClass('high');
                    parent.addClass('medium');
                }
                else {
                    parent.removeClass('medium');
                    parent.removeClass('low');
                    parent.addClass('high');
                }
            }
        });
    </script>
@endsection
