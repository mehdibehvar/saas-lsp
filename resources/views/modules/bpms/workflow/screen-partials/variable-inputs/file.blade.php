<div class="col-lg-4 col-12">
    <label class="btn w-100 position-relative" for="file">
        <i class="si-paperclip-r"></i> {{ $variable->name_fa }}
        <input type="file" name="variable_values[{{ $variable->getNormalizeName() }}]" class="d-none">
    </label>
</div>
