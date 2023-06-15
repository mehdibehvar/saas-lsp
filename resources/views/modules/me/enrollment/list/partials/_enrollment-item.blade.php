<div class="col-xxl-4 col-sm-6">
    <?php
        $route = '';
        if(!is_null($enrollment->last_visited_chapter) && !is_null($enrollment->last_visited_item)){
            $route = route('me.enrollment.screen', [$enrollment->product->id,$enrollment->last_visited_chapter?->id ?? 0,$enrollment->last_visited_item?->id ?? 0]);
        }
        else{
            $route = route('me.enrollment.home', $enrollment->product->slug);
        }
        ?>
    <a href="{{ $route }}" class="card-course" style="--theme: {{ $enrollment->product->color != '' ? $enrollment->product->color : 'var(--primary)' }}">
                            <span class="text">
                                <span class="title lg">{{ $enrollment->product->title }}</span>
                            <small class="subtitle">{{ 'مدرس: ' . $enrollment->product->mainTeacher()?->real_name }}</small>
                            </span>
        @if($enrollment->product->icon_single_color != '')
            <img class="icon" src="{{ $enrollment->product->icon_multi_color }}">
            @endif
        <span class="progress bg-white">
                                    <span style="width: {{ $enrollment->progress_percent.'%' }}"></span>
                                </span>
        <span class="side-badge">{{ $enrollment->progress_percent_in_persian.'٪' }}</span>
    </a>
</div>
