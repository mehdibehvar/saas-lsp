@php($row = $record->row_order ?? 1)
<tr class="record">
    <td class="pe-0">
        <span class="text-row-id fa-number">{{ $row }}</span>
        <input type="hidden" class="row_id" name="records[{{ $row }}][row_order]" value="{{ $row }}">
    </td>
    <td class="pe-0">
        <select name="records[{{ $row }}][account_id]" id="account_id{{ $row }}" class="sm account_id" data-ajax_url="{{ safe_route('accounting.account.getForSelect') }}">
            @isset($record)
                <option value="{{ $record->account_id }}" class="fa-number">{{ $record->account->code }}:
                    {{ $record->account->parent->title }} > {{ $record->account->title }}</option>
            @endisset
        </select>
    </td>
    <td class="pe-0">
    <select name="records[{{ $row }}][related_entity]" {{ !isset($record) ? 'disabled' : '' }}
            data-account="{{ $record->account_id ?? '' }}" id="related_id{{ $row }}"
            class="sm related_entity" data-ajax_url="{{ safe_route('accounting.document.getRelatedEntities') }}">
            @if (isset($record) && $record->entity_type && $record->entity_id)
                <option value="{{ $record->entity_type }},{{ $record->entity_id }}">
                    {{ $record->entity->display_name ?? ($record->entity->title ?? ($record->entity->name_fa ?? '')) }}
                </option>
            @endisset
       </select>
    <input type="hidden" class="entity_type" name="records[{{ $row }}][entity_type]"
        value="{{ $record->entity_type ?? '' }}">
    <input type="hidden" class="entity_id" name="records[{{ $row }}][entity_id]"
        value="{{ $record->entity_id ?? '' }}">
</td>
<td class="pe-0">
    <input type="text" name="records[{{ $row }}][description]" id="description{{ $row }}"
        class="description sm" value="{{ $record->description ?? null }}">
</td>
<td class="pe-0">
    <input type="text" name="records[{{ $row }}][debtor_amount]" id="debtor_amount{{ $row }}"
        class="ltr debtor_amount bg-danger-5 text-danger sm number-format"
        value="{{ $record->debtor_amount ?? 0 }}" style="border-color: var(--danger-20)">
</td>
<td class="pe-0">
    <input type="text" name="records[{{ $row }}][creditor_amount]"
        id="creditor_amount{{ $row }}"
        class="ltr creditor_amount bg-success-5 text-success sm number-format"
        value="{{ $record->creditor_amount ?? 0 }}" style="border-color: var(--success-20)">
</td>
<td class="ltr pe-0">
    <a href="#" data-id="{{ $row }}"
        class="delete-record btn-circle btn-light-secondary xs si-cross-r m-0"></a>
</td>
</tr>
