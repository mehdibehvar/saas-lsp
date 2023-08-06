@php($row = $record->row_order ?? 1)
<tr class="record">
    <td class="pe-0">
        <span class="text-row-id">{{ $row }}</span>
        <input type="hidden" class="row_id" name="records[{{ $row }}][row_order]" value="{{ $row }}">
    </td>
    <td class="pe-0">
        <select name="records[{{ $row }}][account_id]" id="account_id{{ $row }}"
                class="sm account_id"></select>
    </td>
    <td class="pe-0">
        <select name="records[{{ $row }}][related_entity]" disabled data-account=""
                id="related_id{{ $row }}" class="sm related_entity"></select>
        <input type="hidden" class="entity_type" name="records[{{ $row }}][entity_type]" value="">
        <input type="hidden" class="entity_id" name="records[{{ $row }}][entity_id]" value="">
    </td>
    <td class="pe-0">
        <input type="text" name="records[{{ $row }}][description]" id="description{{ $row }}"
               class="description sm" value="{{ $record->description ?? null }}">
    </td>
    <td class="pe-0">
        <input type="number" name="records[{{ $row }}][debtor_amount]" id="debtor_amount{{ $row }}"
               class="ltr debtor_amount bg-danger-5 text-danger sm" value="{{ $record->debtor_amount ?? 0 }}" style="border-color: var(--danger-20)">
    </td>
    <td class="pe-0">
        <input type="number" name="records[{{ $row }}][creditor_amount]" id="creditor_amount{{ $row }}"
               class="ltr creditor_amount bg-success-5 text-success sm" value="{{ $record->creditor_amount ?? 0 }}" style="border-color: var(--success-20)">
    </td>
    <td class="ltr pe-0">
        <a href="#" data-id="{{ $row }}" class="delete-record btn-circle btn-light-secondary xs si-cross-r m-0"></a>
    </td>
</tr>
