<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <x-user-info :user="$certification->enrollment->user"></x-user-info>
                <i class="separator"></i>
                <div class="list-col">
                    <span class="title">{{ $certification->level->to_persian . ' ('.$certification->type->to_grade.')' }}</span>
                    <span class="subtitle">{{ $certification->enrollment->entity->title }}</span>
                </div>
                <i class="separator"></i>
                <div class="list-col">
                    <span class="title text-success">صادر شده</span>
                    <span class="subtitle">{{ $certification->created_at->jalali->human }}</span>
                </div>
                <div class="me-auto d-flex">
                    <a href="#"
                       class="row-icon btn-circle sm si-external-link-r d-none d-md-flex" data-tooltip="نمایش مدرک"></a>

                    <a href="{{ safe_route('lms.product.certification.edit', $certification->id) }}"
                       class="row-icon btn-circle sm si-edit-3"></a>
                </div>
            </div>
        </div>
    </div>
</div>
