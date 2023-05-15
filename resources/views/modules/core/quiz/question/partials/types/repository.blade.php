<div class="col-12">
    <textarea name="question" class="mini-editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>سرویس دهنده های مجاز</label>
        <select name="payload[allowed_repos]" class="">
            @foreach(['github.com' => 'Github', 'gitlab.com' => 'Gitlab', 'figma.com' => 'Figma', 'dribbble.com' => 'Dribbble'] as $key => $value)
                <option value="{{ $key }}" {{ isset($question->payload['allowed_repos']) && in_array($key, $question->payload['allowed_repos']) ? 'selected' : '' }}>{{ $value }}</option>
            @endforeach
        </select>
    </div>
</div>
