<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <small class="subtitle">{{ FAKER('date') }}</small>
                <span class="title">{{ FAKER('candidate') }}</span>
            </div>
        </div>
        <a target="_blank" href="{{ route('survey-candidate-edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
