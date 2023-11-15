@isset($entity)
    <div class="like-btn {{ in_array(auth()->id(), $entity->likes_log->allIds()) ? 'active' : '' }}"
         data-jsc="ajax-request"
         data-after-success="like" data-target=".vote-box"
         data-ajax='{"route":"{{ $route }}"}'
         data-backurl="" data-method="post">
        <i class="icon si-heart"></i>
        <span class="count" data-count="{{ $entity->likes }}">{{ $entity->likes }}</span>
        <span class="message">ثبت شد</span>
        <span class="bubble"></span>
    </div>
    <div class="avatar-stack me-1">
        {{--TODO: replaced user avatar. --}}
        @foreach($entity->likes_log->getUsers() as $displayName)
            <img class="mt-0" src="{{ Vite::asset('resources/assets/img/demo/avatar'.'/'.FAKER('avatar')) }}"
                 alt="{{ $displayName }}">
        @endforeach
    </div>
@else
    <div class="like-btn">
        <i class="icon si-heart"></i>
        <span class="count" data-count="2">2</span>
        <span class="message">ثبت شد</span>
        <span class="bubble"></span>
    </div>
@endisset
