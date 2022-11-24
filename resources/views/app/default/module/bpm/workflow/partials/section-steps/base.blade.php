<div class="line-separator mt-xl">
    مراحل فرایند
    <span class="badge-secondary-light sm me-auto"><?=PERSIAN_NUMBER(rand(1,40)).' مورد'?></span>
    <a href="add.php" class="btn-success sm me-3">
        <i class="si-plus-r icon"></i>
        افزودن
    </a>
</div>
<div class="row justify-content-between pt-4">
    @include('app.default.module.bpm.workflow.partials.section-steps._steps')
    @include('app.default.module.bpm.workflow.partials.section-steps._step-tab')
</div>
