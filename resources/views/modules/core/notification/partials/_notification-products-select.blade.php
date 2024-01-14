<div class="row w-100">
    <div class="col-3">
        <div class="input-group">
            <select name="entity_type" class="select2 w-100"
                    disabled data-placeholder="نوع محصول">
                <option value=""></option>
                <option value="lms_products" selected>دوره های آموزشی</option>
                <option value="shop_products">محصولات فروشگاهی</option>
                <option value="hlms_courses">دوره های هاروارد</option>
            </select>
        </div>
    </div>
    <div class="col-9 wrapper">
        <div class="input-group lms_products">
            <select name="ids[]" class="select2-standard" multiple disabled
                    data-ajax_url="{{ route('lms.product.getForSelect', ['key' => 'id']) }}"
                    data-placeholder="دانشجویان دوره آموزشی">
            </select>
        </div>
        <div class="input-group shop_products d-none">
            <select name="ids[]" class="select2-standard" multiple disabled
                    data-ajax_url="{{ route('shop.product.getForSelect') }}"
                    data-placeholder="خریداران محصولات">
            </select>
        </div>
        <div class="input-group hlms_courses d-none">
            <select name="ids[]" class="select2-standard" multiple disabled
                    data-ajax_url="{{ route('hlms.course.getForSelect') }}"
                    data-placeholder="دانشجویان دوره های هاروارد">
            </select>
        </div>
    </div>
</div>
