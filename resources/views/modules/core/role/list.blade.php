@extends('layouts.base')
@section('title', 'سطح دسترسی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row"></div>
            <div class="content table-responsive">
                <table class="item-padding">
                    <thead>
                    <tr>
                        <th>نقش کاربری</th>
                        <th class="px-5" style="white-space: inherit;">دسترسی ها</th>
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
    @include('Script::magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'انتخاب نقش کاربری...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
