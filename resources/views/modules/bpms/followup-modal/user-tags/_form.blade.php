@php($selectedIds = explode(',', request()->get('selectedIds')))
<form action="{{ route('core.user.api.admin.v3.user.storeTags', ['mobile' => request()->get('mobile')]) }}"
      class="p-0 gap-1" data-jsc="ajax-form" data-after-success="closure"
      data-fn="updateTags" method="post">
    @csrf
    @if(count($data['TermIndexData']->result) > 0)
        @foreach($data['TermIndexData']->result as $tag)
            <label
                class="d-flex align-items-center justify-content-between w-100 px-2 py-1 {{ in_array($tag->id, $selectedIds) ? 'checked' : '' }}"
            >
                <span>{{ $tag->name_fa }}</span>
                <input type="checkbox" class="user-tags" {{ in_array($tag->id, $selectedIds) ? 'checked' : '' }}
                       name="user_tags[]" value="{{ $tag->id }}">
            </label>
        @endforeach
    @endif
</form>
