<div class="nestable padding-x">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <x-user-info :user="$answersheet->user"></x-user-info>

                <div class="separator"></div>

                <div class="list-col lg">
                    <span class="title">{{ $answersheet->entity_title }}</span>
                    <small class="subtitle">{{ $answersheet->entity_subtitle }}</small>
                </div>

                <div class="separator"></div>

                <div class="list-col md">
                    <span class="md badge-{{ str($answersheet->status_class)->between('-', '-') }}-light">{{ $answersheet->status_in_persian }}</span>
                    <small class="d-flex justify-content-center">
                        <span class="sm badge-primary-light ltr">
                            <i class="si-star-r"></i>
                            <span class="fa-number">{{ $answersheet->point }}</span>
                        </span>
                        <span class="sm badge-primary-light me-2 ltr">
                            <i class="si-clock-r"></i>
                            <span class="fa-number">{{ $answersheet->duration }}</span>
                        </span>
                    </small>
                </div>
            </div>

            <a target="_blank" href="{{ route('core.quiz.answersheet.show', $answersheet->id) }}"
               class="row-icon btn-circle sm si-info" title="نمایش فرم"></a>
        </div>
    </div>
</div>
