<div class="col-lg-6 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <input type="text" class="datepicker {{ $variable->payload['direction'] ?? '' }}" name="variable_values[{{ $variable->getNormalizeName() }}]"
               value="{{ $task->variable_values[$variable->getNormalizeName()] ?? '' }}">
    </div>
</div>
