<div class="list inline hoverable-list borderable d-none bg-primary-10" id="chapters">
    @foreach($chapters as $chapter)
        <a class="padding-x" href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapter->items[0]->id]) }}">
            <i class="icon si-chart-bar"></i>
            <span class="truncate">{{ $chapter->title }}</span>
            <span class="info">
                                    <span>{{ PERSIAN_NUMBER(rand(1,100)).'٪' }}</span>
                                </span>
        </a>
    @endforeach
</div>
