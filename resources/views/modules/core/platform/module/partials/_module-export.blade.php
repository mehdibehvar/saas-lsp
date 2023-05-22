<div class="header row padding-x">
    <form action="{{ route('platform.module.management') }}" method="get" class="row">
        <div class="col-lg-2">
            <select name="type">
                <option value="">همه ({{ $platformCounts->sum() }} عدد)</option>
                @foreach($platformTypes as $type)
                    <option value="{{$type->value}}"
                            @if(request()->get('type') == $type->value) selected="selected" @endif>{{ $type->toPersian() . " (" . ($platformCounts[$type->value] ?? 0) . " عدد)"}}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-outline-danger sm" type="submit">صافی</button>
    </form>

</div>
@relativeInclude('_module-data')
