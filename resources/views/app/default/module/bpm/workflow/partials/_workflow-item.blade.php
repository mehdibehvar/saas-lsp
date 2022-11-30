<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">فرآیند فروش</span>
                <small class="subtitle">marketing process</small>
            </div>
            <div class="list-col full">
                <div class="workflow-states">
                    <?php for ($ii = 1; $ii <= rand(2,8); $ii++): ?>
                    <span style="--theme: <?=COLOR_MAKER_LIGHT() ?>">
                                                <?=FAKER('process')?>
                                                <i class="icon si-chevron-left-r"></i>
                                            </span>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="<?='ورود به اکانت '.FAKER('full_name') ?>"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card"></a>
        <a href="" class="row-icon btn-circle sm si-shield-check"></a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
