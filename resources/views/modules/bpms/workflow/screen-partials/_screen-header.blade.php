<div class="col-lg-2 col-md-4 col-sm-5">
    <form action="{{ route('bpms.workflow.toScreen') }}" data-jsc="submit-onChange">
        <select name="type" class="sm border-0">
            <option value="">انتخاب نوع</option>
            @foreach(\App\Core\BPMS\Enums\WorkflowType::cases() as $type)
                <option {{ $workflow->type == $type ? 'selected' : '' }} value="{{ $type->value }}">{{ $type->toPersian() }}</option>
            @endforeach
        </select>
    </form>
</div>
<form class="col-lg-3 col-md-4 col-sm-5 sm" action="" method="get">
    <div class="input-group sm border-0">
        <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="{{ old('s') ?? request('s') }}">
        <button class="sm si-search-r"></button>
    </div>
</form>
<div class="col-lg-7 col-md-4 col-sm-2 align-items-center d-flex justify-content-end gap-5">
    <div class="t-title text-secondary-50 d-none d-lg-flex">
        <span>امروز،</span>
        <span class="fa-number">{{ verta()->format('%d %B Y') }}</span>
        <span>(</span>
        <span class="text-secondary fa-number">{{ $workflow->tasks->count() }}</span>
        <span class="text-secondary">تسک</span>
        <span>)</span>
    </div>
    <button class="sm btn-primary left w-100 w-sm-fit mb-2 mt-3 m-sm-0" data-jsc="modal#create_task">
        <i class="si-plus-r"></i><span>ایجاد تسک {{ $workflow->name_fa }}</span>
    </button>
</div>
