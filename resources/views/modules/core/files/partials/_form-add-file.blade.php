
<div class="row">
    <div class="col-12">
        <div id="app" class="list-row-simple">
            @php
                $unique_id = create_unique_id();
            @endphp
            <v-uploader  :has-upload-btn="true" :has-drop-zone="false" :refresh-after-upload="true" clear-media="0"
                :unique-id="'{{ $unique_id }}'">
            </v-uploader>
        </div>
    </div>
</div>
@push('footer')
    @include('Script::vue-template')
@endpush
