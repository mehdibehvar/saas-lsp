@extends('app.default.layout.base')
@section('title', 'مدرسین')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('AppComponent::search-box', ['parent_class' => 'col-lg-3 col-sm-5 col-12','input_class' => ''])
            </div>
            <div class="content">
                @foreach($teachers as $teacher)
                    @relativeInclude('partials._teacher-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
