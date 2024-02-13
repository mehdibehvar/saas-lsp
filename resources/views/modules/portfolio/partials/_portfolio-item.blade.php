<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $portfolio->name }}</span>
            </div>
        </div>
        <a href="{{ route('portfolio.edit', $portfolio->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-method="DELETE"
           data-modal='{"action":"{{ route('portfolio.portfolio.delete', $portfolio->id) }}","header":"حذف پروژه","message":"آیا قصد دارید این پروژه را حذف کنید؟","btn":"حذف"}'></a>
    </div>
</div>
