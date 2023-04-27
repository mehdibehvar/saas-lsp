@php($row = $record->row_order ?? 1)
<tr class="record">
    <td>
        <span class="text-row-id">{{ $row }}</span>
        <input type="hidden" class="row_id" name="records[{{ $row }}][row_order]" value="{{ $row }}">
    </td>
    <td>
        <select name="records[{{ $row }}][account_id]" id="account_id{{ $row }}"
                data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#related_id{{ $row }}"
                data-ajax='{"route":"{{ route('accounting.document.getRelatedEntities') }}","_token":"{{ csrf_token() }}"}'
                class="sm account_id">
            <option value="">نامشخص</option>
            @foreach($accounts as $code => $title)
                <option value="{{ $code }}" {{ $record && $record->account_id == $code ? 'selected' : '' }}>{{ $code }} - {{ $title }}</option>
            @endforeach
        </select>
    </td>
    <td>
        <select name="records[{{ $row }}][related_id]" id="related_id{{ $row }}"
                class="sm related_id">
            <option value="">نامشخص</option>
            @isset($record)
                @foreach($record->account->account_related_entity->getEntities() as $id => $column)
                    <option {{ $record->related_id == $id ? 'selected' : '' }} value="{{ $id }}">{{ $column }}</option>
                @endforeach
            @endisset
        </select>
    </td>
    <td>
        <input type="text" name="records[{{ $row }}][description]" id="description{{ $row }}"
               class="description sm" value="{{ $record->description ?? null }}">
    </td>
    <td>
        <input type="number" name="records[{{ $row }}][debtor_amount]" id="debtor_amount{{ $row }}"
               class="ltr debtor_amount bg-danger-5 text-danger sm" value="{{ $record->debtor_amount ?? 0 }}" style="border-color: var(--danger-20)">
    </td>
    <td>
        <input type="number" name="records[{{ $row }}][creditor_amount]" id="creditor_amount{{ $row }}"
               class="ltr creditor_amount bg-success-5 text-success sm" value="{{ $record->creditor_amount ?? 0 }}" style="border-color: var(--success-20)">
    </td>
    <td class="ltr">
        <a href="#" data-id="{{ $row }}" class="delete-record btn-circle btn-light-secondary xs si-cross-r m-0"></a>
    </td>
</tr>
