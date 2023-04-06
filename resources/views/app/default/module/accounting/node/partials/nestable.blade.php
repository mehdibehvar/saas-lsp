<div class="px-4">
    <div class="card border-0">
        <div class="card-body p-2">
            <div class="dd" id="nestable">
                <ol class="dd-list">
                    @if($nodes->count() > 0)
                        @foreach($nodes->where('parent_code', null) as $node)
                            @relativeInclude('nestable-item', ['node' => $node])
                        @endforeach
                    @else
                        آیتمی یافت نشد!
                    @endif
                </ol>
            </div>
        </div>
    </div>
</div>
