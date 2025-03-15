<div class="modal lg" id="modal-bulk-student">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            <span>صدور دسته‌جمعی مدارک یک دانشجو</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form class="row student-bulk-form update-live-form ajax-form"
                  action="{{ safe_route('lms.product.api.admin.v3.certification.store') }}"
                  method="post" data-jsc="ajax-form" data-after-success="refresh"
                  data-action-count="{{ safe_route('lms.product.api.admin.v3.certification.count') }}">
                <input type="hidden" name="action" value="{{ App\Modules\LMS\Product\Enums\CertificationAction::Bulk->name }}">

                <div class="col-12">
                    <div class="input-group">
                        <label>نوع مدرک:</label>
                        @foreach(App\Modules\LMS\Product\Enums\CertificationType::cases() as $case)
                            <label class="btn">
                                <input type="radio" name="type" value="{{ $case->value }}" class="input-alternative" exclude="true">
                                <span>{{ $case->toPersian() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>سطح:</label>
                        @foreach(App\Modules\LMS\Product\Enums\CertificationLevel::cases() as $case)
                            <label class="btn">
                                <input type="radio" name="level" value="{{ $case->value }}" class="input-alternative" exclude="true">
                                <span>{{ $case->toPersian() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>دوره:</label>
                        <select name="product_id" class="select2-template"
                                data-template="lms-products" data-data_path="result"
                                data-searchable-fields="title"
                                data-ajax_url="{{ safe_route('lms.product.api.admin.v3.product.index', ['module' => 'product', 'permission_type' => 'read', 'per_page' => 10]) }}"
                                data-class="sm b-0" data-dropdown-class="b-0">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>طول دوره(به ساعت):</label>
                        <input type="number" name="duration_hours" placeholder="مثلا: 80" exclude="true">
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>حداقل درصد مشاهده برای صدور مدرک(بین 0 تا 100):</label>
                        <input type="number" name="progress_percent" value="0">
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>
                            <input type="checkbox" name="sure" value="true" exclude="true">
                            از صدور دسته‌جمعی مدارک برای این دوره مطمئن هستم.
                        </label>
                    </div>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary w-100">
                        صدور دسته‌جمعی مدرک
                        (
                        <span class="update-target counts-number">0</span>
                        <span>مورد</span>
                        )
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

