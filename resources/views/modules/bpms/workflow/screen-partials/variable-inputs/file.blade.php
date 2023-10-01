<div class="col-lg-6 col-12">
    <label class="btn w-100 position-relative" for="file">
        <i class="si-paperclip-r"></i> {{ $variable->name_fa }}
        <input type="file" name="variable_values[{{ $variable->notmalizedName() }}]" class="d-none">
    </label>
</div>
