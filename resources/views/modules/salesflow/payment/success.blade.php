@extends('layouts.base')
@section('title', 'پرداخت موفق')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('salesflow.payment.list')=>'پرداخت ها','پرداخت موفق'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section class="transparent d-flex align-items-center">
            <h1 class="page-title text-center mt-5">پرداخت موفق</h1>
            <div class="col-6">
                <div class="card padding-md align-items-center text-center py-5">
                    <div class="content">
                        <i class="card-icon si-check-circle-r text-success fs-39"></i>
                        <h3 class="card-heading">پرداخت با موفقیت انجام شد</h3>
                    </div>
                    <div class="footer d-flex justify-content-center">
                        <a href="{{ $backUrl }}" class="btn-success">بازگشت</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
