<div class="row gap-2">
    @foreach($transformer['hook-landing-fields'] as $name => $field)
        <div class="col-12">
            <label class="w-100 cursor-pointer">
                <i class="{{ $field['icon'] }}"></i>
                <span class="ms-2 fw-700">{{ $field['label'] }}</span>
                <input type="hidden" class="switch" name="" value="false">
                <input type="checkbox" class="switch me-auto" name="{{ $name }}-field"
                       value="{{$field['default_value']}}"
                       {{
                            isset($transformer['hook']->fields['inputs'])
                            ?  ($transformer['hook']->fields['inputs'][$name]['active']) ? 'checked' : ''
                            : 'checked'
                        }}
                >
            </label>
        </div>
    @endforeach
</div>
