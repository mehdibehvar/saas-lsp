<div class="tab-content padding pt-0">
    @relativeInclude('partials._header')
    <div class="row g-0">
        @for($i=0;$i<=10;$i++)
                <?php
                $icons = array(
                    '<i class="si-emotion-happy fs-30 text-success-70"></i>',
                    '<i class="si-emotion-neutral fs-30 text-danger-70"></i>',
                    '<i class="si-emotion-sad fs-30 text-warning-70"></i>',
                    '<i class="si-emotion-smile fs-30 text-primary-70"></i>');
                $icon_rand = $icons[rand(0, 3)];
                ?>
            @relativeInclude('partials._review-item')
        @endfor
    </div>
</div>
