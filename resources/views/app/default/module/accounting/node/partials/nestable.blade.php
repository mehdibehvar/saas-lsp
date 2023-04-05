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
            <form action="{{ route('accounting.node.ordering') }}" method="POST" data-jsc="ajax-form">
                @csrf
                <input type="hidden" id="nestable-output" name="output" value="">
            </form>
        </div>
    </div>
</div>
