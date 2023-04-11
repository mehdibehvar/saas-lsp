@php($row = $record->row_order ?? 1)
<div class="record row px-0 {{ $row != 1 ? 'mt-1' : '' }}">

    <div class="col-1">
        <div class="input-group">
            <input type="number" class="row_id" name="records[{{ $row }}][row_order]" value="{{ $row }}">
        </div>
    </div>
    <div class="col-2">
        <div class="input-group">
            <select name="records[{{ $row }}][account_id]" id="account_id{{ $row }}" class="sm select2 account_id">
                <option value="">نامشخص</option>
                @foreach($accounts as $code => $title)
                    <option value="{{ $code }}" {{ $record && $record->account_id == $code ? 'selected' : '' }}>{{ $code }} - {{ $title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-4">
        <input type="text" name="records[{{ $row }}][description]" id="description{{ $row }}"
               class="description" value="{{ $record->description ?? null }}">
    </div>

    <div class="col-2">
        <div class="input-group">
            <input type="number" name="records[{{ $row }}][debtor_amount]" id="debtor_amount{{ $row }}"
                   class="debtor_amount bg-danger-15 text-danger" value="{{ $record->debtor_amount ?? 0 }}">
        </div>
    </div>

    <div class="col-2">
        <div class="input-group">
            <input type="number" name="records[{{ $row }}][creditor_amount]" id="creditor_amount{{ $row }}"
                   class="creditor_amount bg-success-15 text-success" value="{{ $record->creditor_amount ?? 0 }}">
        </div>
    </div>

    <div class="col-1 d-flex align-items-center justify-content-center">
        <a href="#" data-id="{{ $row }}" class="delete-record si-trash"></a>
    </div>
</div>
