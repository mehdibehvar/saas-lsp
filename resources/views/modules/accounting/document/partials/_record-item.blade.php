<div class="list-row">
    <div class="content">
        <div class="list-col md">
            <span class="title">{{ $record->account->code }}: {{ $record->account->title }}</span>
        </div>
        <div class="list-col flex-grow-1">
            <span class="title">{!! $record->description !!}</span>
        </div>
        <div class="list-col sm">
            <span class="title">{{ $record->debtor_amount }}</span>
        </div>
        <div class="list-col sm">
            <span class="title">{{ $record->creditor_amount }}</span>
        </div>
    </div>
</div>
