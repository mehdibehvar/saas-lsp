@extends('layouts.base')
@section('title', 'پرداخت ناموفق')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('salesflow.payment.list')=>'پرداخت ها','پرداخت ناموفق'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section class="transparent d-flex align-items-center">
            <h1 class="page-title text-center mt-5">پرداخت ناموفق</h1>
            @isset($message)
                <p class="alert bg-danger">{{ $message }}</p>
            @endisset
            <div class="col-6">
                <div class="card padding-md align-items-center text-center py-5">
                    <div class="content">
                        <i class="card-icon si-cross-circle-r text-danger fs-39"></i>
                        <h3 class="card-heading">فرایند‍ پرداخت ناموفق بود</h3>
                        <p class="card-subtitle">در صورتی که مبلغی از حساب شما کسر شده, می توانید با پشتیبانی تماس
                            بگیرید</p>
                    </div>
                    <div class="footer d-flex justify-content-start">
                        <div class="text-center">
                            <a href="#" class="btn icon lg transparent">
                                <i class="si-phone fs-30"></i>
                            </a>
                            <a href="#" class="btn icon lg transparent">
                                <i class="si-telegram fs-30"></i>
                            </a>
                        </div>
                        <form action="{{ safe_route('payment.qPay', ['gateway' => $defaultGateway]) }}" method="post">
                            @csrf
                            <input type="hidden" name="entity_type" value="{{ $entityType }}">
                            <input type="hidden" name="entity_id" value="{{ $entityId }}">
                            <input type="hidden" name="backUrl" value="{{ $backUrl }}">
                            <button class="btn-success me-2 me-md-5">پرداخت مجدد</button>
                        </form>
                        <a href="{{ $backUrl }}" class="btn-success">بازگشت</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
