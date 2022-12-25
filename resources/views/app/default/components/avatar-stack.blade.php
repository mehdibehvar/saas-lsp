<div class="avatar-stack me-3">
    @if($count == 'left')
        <span>{{ rand(1,100000).' Likes' }}</span>
    @endif
    @for($f=0;$f<rand(1,6);$f++)
        <img class="mt-0" src="{{ app_asset_url('img/demo/avatar/'.FAKER('avatar')) }}" alt="">
    @endfor
        @if($count == 'right')
            <span>{{ rand(1,100000).' Likes' }}</span>
        @endif
</div>
