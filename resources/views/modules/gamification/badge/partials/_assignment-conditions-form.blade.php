<div class="tab-content">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11">
            @if(isset($badge) && ! $badge->is_active)
                <div class="bg-warning text-white py-2 px-4 list-row-simple mb-3 mx-0">
                    <i class="si-alert-circle fs-20" style="vertical-align: middle"></i>
                    <span>توجه داشته باشید نشان {{ $badge->name_fa }} در حال حاضر غیرفعال می باشد.</span>
                </div>
            @endif
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p class="d-flex align-items-center">
                            <span class="ms-3">برای دریافت نشان <span class="text-primary">{{ $badge->name_fa ?? '' }}</span> چه تعداد از هر امتیاز باید کسب شود؟</span>
                            <label class="btn btn-outline-secondary sm me-auto">
                                <input type="checkbox" data-jsc="checked-all" data-name="valid_units">
                                <span class="fs-14">انتخاب همه</span>
                            </label>
                        </p>
                        @foreach($unites as $unit)
                            <div class="col-6 col-lg-3 col-sm-4">
                                <div class="card-checked px-3">
                                    <p class="text">
                                        <img src="{{ storage_url($unit['icon_image']) }}" alt="{{ $unit['name_fa'] }}">
                                        <span class="me-2">{{ $unit['name_fa'] }}</span>
                                    </p>
                                    <input class="hide valid_units"
                                           {{ isset($badge->assignment_conditions['required_units'][$unit['id']]) ? 'checked' : '' }}
                                           type="checkbox" name="units" value="{{ $unit['id'] }}">
                                </div>
                                <input type="number" name="assignment_conditions[required_units][{{ $unit['id'] }}]" {{ ! isset($badge->assignment_conditions['required_units'][$unit['id']]) ? 'disabled' : '' }}
                                    class="equivalent_unit" placeholder="تعداد {{ $unit['name_fa'] }} مورد نیاز" value="{{ $badge->assignment_conditions['required_units'][$unit['id']] ?? '' }}">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-12">
                    <div class="input-group">
                        <label>در دسترس چه کاربرانی باشد؟</label>
                        <select name="assignment_conditions[positions][]" multiple multiple class="assignment_conditions">
                            @isset($badge)
                                @foreach($badge->getAssignmentConditionsPositions() as $position)
                                    <option value="{{ $position['name_en'] }}" selected="selected">{{ $position['name_fa'] }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>
{{--                <x-section-role-selector :selectedRoles="$badge->assignment_conditions ?? []" :inputName="'assignment_conditions'"></x-section-role-selector>--}}
                <div class="col-12 col-sm-4 col-md-3 col-lg-2">
                    <button type="submit" class="btn-primary w-100">ذخیره
                        <i class="si-arrow-left-r"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@section('footer')
    <script>
        $(document).on('change', '.valid_units', function () {
            let _this = $(this);

           if(this.checked == true) {
               _this.parent().next('.equivalent_unit').attr('disabled', false)
           } else {
               _this.parent().next('.equivalent_unit').attr('disabled', true)
           }
        });

        $(document).ready(function () {
            $('.assignment_conditions').select2({
                ajax: {
                    url: '{{ route('hr.position.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.name_en,
                                text: item.name_fa,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });
    </script>
@endsection
