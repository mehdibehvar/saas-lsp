<div class="px-4">
    <div class="card border-0">
        <div class="card-body p-2">
            <div class="dd" id="nestable">
                <ol class="dd-list">
                    @if($accounts->count() > 0)
                        @foreach($accounts->where('parent_code', null) as $account)
                            @relativeInclude('nestable-item', ['account' => $account])
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </ol>
            </div>
        </div>
    </div>
</div>
