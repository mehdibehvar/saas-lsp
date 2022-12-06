<div class="col-lg-3">
    <div class="workflow-states vertical tabs">
        <?php for ($ii = 1; $ii <= rand(3,9); $ii++): ?>
        <div<?=$ii == 1 ? ' class="active"' : '' ?> style="--theme: <?=COLOR_MAKER_LIGHT() ?>">
        <i class="si-arrows-move-2-r"></i>
            <?=FAKER('process')?>
    </div>
    <?php endfor; ?>
    <div class="add">
        <i class="si-plus-r"></i>
        افزودن مرحله
    </div>
</div>
</div>
