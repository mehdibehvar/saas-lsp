@extends('app.default.layout.base')
@section('title', 'سطح دسترسی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-3 ltr me-auto">
                    <a href="" class="btn-circle sm si-shield-check" title="نمایش همه نقش ها"></a>
                </div>
                <div class="col-lg-3 col-md-5 col-sm-7 col-9">
                    <select name="" id="" class="select-js-filter">
                        @foreach($roles as $role)
                            <option value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="content table-responsive">
                <table class="item-padding">
                    <thead>
                    <tr>
                        <th>نقش کاربری</th>
                        <th class="px-5" style="white-space: inherit;">دسترسی ها</th>
                        <th>عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($roles as $role)
                        @relativeInclude('partials._role-item')
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'انتخاب نقش کاربری...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
