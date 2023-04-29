<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <span class="title lg"><span class="ps-1">{{$loop->iteration . ") "}} </span>{{ $item->title }}</span>
            </div>
        </div>
        <div class="list-col ms">
            <div class="input-group primary bg-white">
                <span class="max-w-fit badge-primary-light">{{(int)$item->score}}</span>
                <input name="items[{{$item->id}}]" class="item-score" type="range" min="0" max="10" step="1"
                       value="{{$item->score}}">
            </div>
        </div>
        <span class="row-icon btn-circle sm si-chevron-down-r" data-jsc="footer.footedit"></span>
    </div>
    <div class="footer footedit" style="display: none;">
        <div class="card-inline white">
            @if($item->options()->count()>0)
                <span>گزینه ها</span>
                <ul class="ml-2">
                    @forelse($item->options()->get() as $option)
                        <li>{{$option->title}} @if($option->is_correct)
                                <span style="color:green">صحیح</span>
                            @endif</li>
                    @empty
                    @endforelse
                </ul>
            @endif
        </div>
    </div>
</div>
