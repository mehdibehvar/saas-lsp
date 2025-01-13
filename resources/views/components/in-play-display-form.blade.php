<div class="in-play-display-form card-enrollment p-2 secondary">
    <video controls class="border-radius-base" preload="auto"  data-start-time="{{ $question->payload['inplay_second'] ?? 0 }}">
        <source src="{{ $media['url'] ?? '' }}" type="video/mp4"/>
    </video>
    <div class="footer px-2 pb-2">
        <label>
            <input type="checkbox" class="switch" {{ isset($question->payload['inplay_second']) ? 'checked' : '' }}>
            نمایش در حین پخش
        </label>
        <span class="badge-secondary-light sm rounded ltr badge">
                <i class="si-pin"></i>
                <span class="time">{{ $question->payload['inplay_second'] ?? 0 }}</span>
            </span>
        <input type="hidden" name="payload[inplay_second]" class="second" value="{{ $question->payload['inplay_second'] ?? 0 }}">
    </div>
</div>
