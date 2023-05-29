@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content">
        <section>
            <div class="content text-center mt-5">
                <i class="si-clipboard-check text-success mb-4" style="font-size: 65px"></i>
                <p><span class="">{{ auth()->user()->display_name }}</span> عزیز شما با موفقیت دوره <span class="text-primary">{{ $course->name_fa }}</span> را تکمیل کردید.</p>
            </div>
        </section>
    </div>
@endsection

