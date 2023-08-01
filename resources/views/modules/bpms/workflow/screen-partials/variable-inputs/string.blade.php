<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>{{ $variable->name_fa }}</label>
        <input type="text" name="variable_values[{{ $variable->getNormalizeName() }}]"
               value="{{ $variable->variable_values[$variable->getNormalizeName()] ?? '' }}">
    </div>
</div>
