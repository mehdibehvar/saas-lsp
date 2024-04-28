<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <small class="subtitle">{{$candidate->created_at_in_persian}}</small>
                <span class="title">{{$candidate->title}}</span>
            </div>
        </div>
        <a target="_blank" href="{{ safe_route('survey.candidate.edit', $candidate->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
