<div class="avatar-stack {{ $class }}">
    @if($totalCount == 'right')
        <span>{{ rand(1,100000).' Likes' }}</span>
    @endif
    @for($f=0;$f<rand(1,6);$f++)
        <img class="mt-0" src="{{ Vite::image('demo/avatar/'.FAKER('avatar')) }}" alt="">
    @endfor
    @if($totalCount == 'left')
        <span>{{ rand(1,100000).' Likes' }}</span>
    @endif
</div>
