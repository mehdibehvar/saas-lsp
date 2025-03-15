<div class="modal lg" id="modal-student">
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            <span>صدور مدرک دانشجو</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content">
            <form class="row" action="{{ safe_route('lms.product.api.admin.v3.certification.store') }}"
                  method="post" data-jsc="ajax-form" data-after-success="refresh">
                <input type="hidden" name="action" value="{{ App\Modules\LMS\Product\Enums\CertificationAction::Single->name }}">

                <div class="col-12">
                    <div class="input-group">
                        <label>نوع مدرک:</label>
                        @foreach(App\Modules\LMS\Product\Enums\CertificationType::cases() as $case)
                            <label class="btn">
                                <input type="radio" name="type" value="{{ $case->value }}" class="input-alternative">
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
                                <input type="radio" name="level" value="{{ $case->value }}" class="input-alternative">
                                <span>{{ $case->toPersian() }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>دانشجو:</label>
                        <select name="enrollment_id" class="select2-template"
                                data-template="enrollment" data-data_path="result"
                                data-searchable-fields="user.mobile,user.email,user.display_name,user.real_name"
                                data-ajax_url="{{ safe_route('lms.enrollment.api.admin.v3.enrollment.index', ['module' => 'enrollment', 'permission_type' => 'read', 'includes' => 'user.media,entity', 'per_page' => 10]) }}"
                                data-class="sm b-0" data-dropdown-class="b-0">
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="input-group">
                        <label>طول دوره(به ساعت):</label>
                        <input type="number" name="duration_hours" placeholder="مثلا: 80">
                    </div>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary w-100">
                        صدور نهایی مدرک
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

