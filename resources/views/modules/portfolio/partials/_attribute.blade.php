<section class="collapse">
    <div class="header">
        <span class="title">ویژگی ها:</span>
        <span
            class="btn-circle sm si-chevron-up-r me-auto collapse-btn transparent"
            onclick="toggleClass(this, 'closest.collapse', 'collapsed')"
        ></span>
    </div>
    <div class="content collapse-content padding-x padding-bottom">
        <div class="row"
             id="attributes_list"
             data-preselected-ids="{{ isset($selectedIds) ? json_encode($selectedIds) : '[]' }}">
            <!-- Attribute dropdowns will be inserted here by JavaScript -->
        </div>
    </div>
</section>
