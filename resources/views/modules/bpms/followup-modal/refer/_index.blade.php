<div class="tab-content refer {{ isset($currentTab) && $currentTab == 'refer' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-arrow-swap-r"></i>
            <span class="title">ارجاع به همکار</span>
        </div>
        <div class="list-row-simple bg-white m-0">
            @relativeInclude('_refer-form')
        </div>
    </div>
</div>

@relativeInclude('_refer-scripts')
