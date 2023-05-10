<div class="col-12">
    <textarea name="question" class="editor" placeholder="متن سوال">{!! $question->question ?? '' !!}</textarea>
</div>

<div class="col-lg-4 col-12">
    <div class="input-group">
        <label>سرویس دهنده های مجاز</label>
        <select name="payload[allowed_repos]" class="">
            <option value="github.com" {{ isset($question->payload['allowed_repos']) && in_array('github.com', $question->payload['allowed_repos']) ? 'selected' : '' }}>Github</option>
            <option value="gitlab.com" {{ isset($question->payload['allowed_repos']) && in_array('gitlab.com', $question->payload['allowed_repos']) ? 'selected' : '' }}>Gitlab</option>

            <option value="gitlab.com" {{ isset($question->payload['allowed_repos']) && in_array('gitlab.com', $question->payload['allowed_repos']) ? 'selected' : '' }}>Figma</option>
            <option value="gitlab.com" {{ isset($question->payload['allowed_repos']) && in_array('gitlab.com', $question->payload['allowed_repos']) ? 'selected' : '' }}>Dribbble</option>
        </select>
    </div>
</div>
