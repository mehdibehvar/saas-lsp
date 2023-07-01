@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content">
        <section>
            <div class="screen-alert">
                <i class="si-check-circle text-success icon"></i>
                <h1 class="mb-3">{{ auth()->user()->display_name.' عزیز' }}</h1>
                <p class="text">
                    شما با موفقیت دوره <span class="text-success">{{ $course->name_fa }}</span> را تکمیل کردید.
                </p>
            </div>
        </section>
    </div>
@endsection

