<div class="col-12">
    <p>{{ $variable->name_fa }}</p>
    <textarea name="variable_values[{{ $variable->getNormalizeName() }}]" rows="2" style="height: auto"
              class="{{ $variable->payload['direction'] ?? '' }}">{!! $task->variable_values[$variable->getNormalizeName()] ?? '' !!}</textarea>
</div>
