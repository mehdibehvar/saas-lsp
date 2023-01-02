@php
    $route = $entity instanceof \Modules\Support\Entities\Topic
        ? route('support.topic.vote', $entity->id)
        : route('support.topic.reply.vote', ['topic' => $topic->id, 'reply' => $entity->id])
@endphp
<div class="like-btn {{ in_array(auth()->id(), $entity->vote_users->allIds()) ? 'active' : '' }}" data-jsc="ajax-request" data-ajax='{"route":"{{ $route }}","_token":"{{ csrf_token() }}","action":"replace","selector":".vote-box"}'>
    <i class="icon si-heart"></i>
    <span class="count" data-count="{{ $entity->votes_sum }}">{{ $entity->votes_sum }}</span>
    <span class="message">ثبت شد</span>
    <span class="bubble"></span>
</div>
<div class="avatar-stack me-3">
    @foreach($entity->vote_users->getUsers() as $displayName)
        <img class="mt-0" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ $displayName }}">
    @endforeach
</div>
