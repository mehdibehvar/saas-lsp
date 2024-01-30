<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{route('core.custom-status.save')}}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.custom-status.list',['type' => request('et')]) }}">
    @isset($customStatus)
        <input type="hidden" name="custom_status_id" value="{{$customStatus->id}}">
    @endisset
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>نام فارسی</label>
            <input type="text" name="name_fa" value="{{ $customStatus->name_fa ?? '' }}">
        </div>
    </div>
    <div class="col-lg-6 col-12">
        <div class="input-group">
            <input type="text" class="ltr" name="name_en" value="{{ $customStatus->name_en ?? '' }}">
            <label class="ltr">نام انگلیسی</label>
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>ترتیب</label>
            <input type="number" name="sort_order" value="{{ $customStatus->sort_order ?? '' }}">
        </div>
    </div>
    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label>رنگ</label>
            <input type="color" name="color" style="height:unset" value="{{ $customStatus->color ?? '' }}">
        </div>
    </div>
    @if(request()->filled('et'))
        <input type="hidden" name="entity_type" value="{{request('et')}}">
    @else
        <div class="col-lg-4 col-12">
            <div class="input-group">
                <label for="parent">موجودیت</label>
                <select name="entity_type" id="parent" class="select2">
                    @foreach($entities as $name => $persianName)
                        <option
                            value="{{ $name }}" {{ $customStatus?->entity_type == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="col-lg-4 col-12">
        <div class="input-group">
            <label for="parent">موقعیت</label>
            <select name="position" id="parent" class="select2">
                @foreach($positions as $name => $persianName)
                    <option
                        value="{{ $name }}" {{ $customStatus?->position == $name ? 'selected' : '' }}>{{ $persianName }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-12 col-sm-4 me-auto d-flex">
        <button type="submit" class="btn-primary px-5 me-auto">ذخیره
            <i class="si-arrow-left-r"></i>
        </button>
    </div>
</form>
