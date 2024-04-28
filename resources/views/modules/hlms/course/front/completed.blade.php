@extends('layouts.base')
@section('title', 'مشاهده دوره '.$course->name_fa)
@section('content')
    <div class="dash-content flex-column p-stable">
        <section class="transparent">
            @relativeInclude('partials.menu')
            <section>
                <div class="screen-alert">
                    <i class="si-check-circle text-success icon"></i>
                    <h1 class="mb-3">{{ auth()->user()->display_name.' عزیز' }}</h1>
                    <p class="text">
                        شما با موفقیت دوره <span class="text-success">{{ $course->name_fa }}</span> را تکمیل کردید.
                    </p>
                    @php($firstLesson = $course->firstModule()?->firstLesson())
                    @if($firstLesson)
                        <a class="btn-primary mt-4"
                           href="{{ safe_route('hlms.show', ['course' => $course->slug, 'lesson' => $firstLesson->id]) }}">
                            <i class="si-refresh-ccw-r"></i>
                            <span>مرور دوره</span>
                        </a>
                    @endif
                </div>
            </section>
        </section>
    </div>
@endsection

