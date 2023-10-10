<div class="list-row">
    <div class="content">
        <div class="list-col lg">
            <span class="title">{{ to_persian($record->account->code) }}: {{ $record->account->title }}</span>
        </div>
        <div class="list-col flex-grow-1">
            <span class="title">{!! $record->description !!}</span>
        </div>
        <div class="list-col sm">
            <span class="title">{{ to_persian(number_format($record->debtor_amount)) }}</span>
        </div>
        <div class="list-col sm">
            <span class="title">{{ to_persian(number_format($record->creditor_amount)) }}</span>
        </div>
    </div>
</div>
