<div class="padding-x">
    @if($accounts->count() > 0)
        @foreach($accounts as $account)
            @relativeInclude('nestable-item', ['account' => $account])
        @endforeach
    @else
        آیتمی یافت نشد!
    @endif
</div>
