<div class="nestable padding-x">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <x-user-info :user="$answersheet->user"></x-user-info>

                <div class="separator"></div>

                <div class="list-col">
                    <span class="title">{{ $answersheet->entity_title }}</span>
                    <small class="subtitle">{{ $answersheet->entity_subtitle }}</small>
                </div>

                <div class="separator"></div>

                <div class="list-col xs">
                    <span class="badge-secondary-light sm">{{ $answersheet->quiz_type_in_persian }}</span>
                </div>

                <div class="separator"></div>

                <div class="list-col">
                    <span class="badge-{{ str($answersheet->status_class)->between('-', '-') }}-light">{{ $answersheet->status_in_persian }}</span>
                    <small class="d-flex justify-content-around">
                        <span class="badge-primary-light ltr">
                            <i class="si-star-r"></i>
                            <span class="fa-number">{{ $answersheet->point }}</span>
                        </span>
                        <span class="badge-primary-light ltr">
                            <i class="si-clock-r"></i>
                            <span class="fa-number">{{ $answersheet->duration }}</span>
                        </span>
                    </small>
                </div>
            </div>

            <a target="_blank" href="{{ safe_route('core.quiz.answersheet.show', $answersheet->id) }}"
               class="row-icon btn-circle sm si-list-unordered-4-r" data-tooltip="بررسی پاسخنامه"></a>
        </div>
    </div>
</div>
