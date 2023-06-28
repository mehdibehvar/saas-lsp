<form class="list-row-simple collapse collapsed m-0" method="post" action="{{ route('bpms.workflow.report.save', $workflow->id) }}">
    @csrf
    <input type="hidden" name="type" value="category">
    <div class="row align-items-center">
        <div class="col-md-3 col-sm-6">
            <select name="type" id="">
                @foreach($reportTypes as $type)
                    <option value="{{ $type->value }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input">
                <input type="text" name="field" class="ltr">
                <label>فیلد</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input">
                <input type="text" name="label" class="ltr">
                <label>بر چسب</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <select name="entity" id="">
                @foreach($chartEntities as $entity)
                    <option value="{{ $entity->value }}">{{ $entity->toPersian() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 col-sm-6">
            <select name="function" id="">
                <option value="count">شمارش</option>
                <option value="sum">جمع</option>
            </select>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input">
                <input type="text" name="group_by" class="ltr">
                <label>دسته بندی توسط</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <select name="value_grouping" id="">
                <option value="daily">روزانه</option>
                <option value="weekly">هفتگی</option>
                <option value="monthly">ماهانه</option>
                <option value="yearly">سالانه</option>
            </select>
        </div>
        <div class="col-md-3 col-5">
            <button class="w-100 btn-success" type="submit">افزودن</button>
        </div>
    </div>
</form>
