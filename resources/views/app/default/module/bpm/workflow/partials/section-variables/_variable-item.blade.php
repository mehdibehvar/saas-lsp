<div class="list-row type-text hover-action">
    <div class="content">
        <i class="separator si-check-circle"></i>
        <div class="list-col">
            <span class="title sm fw-600">{{ $var['type'] }}</span>
            <div class="options ha-show">
                <a href="#">ویرایش</a>
                <a class="text-danger-dark" href="#">زباله‌دان</a>
            </div>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $var['name_fa'] }}</span>
        </div>
        <div class="list-col">
            <span class="subtitle">{{ $var['name_en'] }}</span>
        </div>
        <div class="list-col">
            <a href="#" class="subtitle text-primary-dark">
                {{ $var['validation'] }}
            </a>
        </div>
        <div class="list-col flex-grow-1">
            <span class="subtitle">{{ $var['description'] }}</span>
        </div>
    </div>
</div>
