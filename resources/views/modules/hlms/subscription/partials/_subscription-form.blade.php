<form class="content row" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($subscription) ? route('hlms.subscription.update', $subscription->id) : route('hlms.subscription.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('hlms.subscription.list') }}">

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>مشترک</label>
            <select name="user_id">
                @isset($subscription)
                    <option value="{{ $subscription->user_id }}" selected>{{ $subscription->user->display_name }} _ {{ $subscription->user->email }}</option>
                @endisset
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>دوره</label>
            <select name="course_id">
                @isset($subscription)
                    <option value="{{ $subscription->course_id }}" selected>{{ $subscription->entity->name_fa }}</option>
                @endisset
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>مبلغ پرداخت شده</label>
            <input type="number" name="pay_amount" value="{{ $subscription->pay_amount ?? '' }}">
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label for="expires_at">تاریخ انقضا</label>
            <input type="text" name="expiration_date" id="expires_at" class="datepicker-end"
                   value="{{ isset($subscription->expiration_date) ? $subscription->expiration_date->format('Y-m-d') : '' }}">
        </div>
    </div>

    <div class="col-12 mt-5">
        <div class="row d-flex align-items-center">
            <div class="col-sm-8">
                <label>
                    <input class="switch" type="checkbox"
                           name="is_active" {{ !isset($subscription) || $subscription->is_active ? 'checked' : '' }}>
                    وضعیت فعال
                </label>
            </div>
            <div class="col-4 d-flex">
                <button type="submit" class="btn-primary px-5 me-auto">ذخیره
                    <i class="si-arrow-left-r"></i>
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
    <script type="module">
        $(document).ready(function () {
            $('select[name=user_id]').select2({
                ajax: {
                    url: '/api/v1/users',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
                                text: item.display_name,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });

            $('select[name=course_id]').select2({
                ajax: {
                    url: '{{ route('hlms.course.getForSelect') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            return {
                                id: item.id,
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
@endpush
