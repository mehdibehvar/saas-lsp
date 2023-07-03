@extends('layouts.base')
@section('title', 'مشاهده دوره '.$course->name_fa)
@section('content')
    <div class="dash-content">
        <section>
            <div class="screen-alert">
                <i class="si-alert-circle text-warning icon"></i>
                <h1 class="mb-3">{{ auth()->user()->display_name.' عزیز' }}</h1>
                <p class="text text-danger">
                    این درس درحال حاضر منتشر نشده است.
                </p>
            </div>
        </section>
    </div>
@endsection

