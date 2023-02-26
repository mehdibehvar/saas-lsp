@extends('app.default.layout.base-simple')
@section('title', 'ورود به سایت')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxxl-4 col-xl-5 col-lg-6 col-md-9">
                    <div class="card" data-jsc="tabs">
                        <div class="card-info flex-row justify-content-center">
                            <a class="item right active">
                                <div class="text d-flex">
                                    <span class="title">ورود به سایت</span>
                                </div>
                            </a>
                            <a class="item left">
                                <div class="text d-flex">
                                    <span class="title">عضویت در سایت</span>
                                </div>
                            </a>
                        </div>
                        <div class="content tab-content active">
                            <i class="icon si-tablet-r"></i>
                            <h3 class="title"> ورود با شماره موبایل </h3>
                            <span class="subtitle"> برای ادامه شماره موبایل خود را وارد کنید. </span>
                            <div class="inputs">
                                <div class="input lg">
                                    <input type="text" class="ltr">
                                    <label>شماره موبایل</label>
                                </div>
                            </div>
                            <button class="btn-primary w-100">
                                تایید و دریافت کد
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                        <div class="content tab-content">
                            <i class="icon si-comment-text-r"></i>
                            <h3 class="title">کد تایید را وارد کنید</h3>
                            <span class="subtitle mb-0">کد ۵ رقمی به شماره {{ PERSIAN_NUMBER(FAKER('mobile')) }} ارسال شد.</span>
                            <a href="#" class="badge-primary-light hoverable mx-auto mb-4">اصلاح شماره موبایل</a>
                            <div class="inputs number">
                                <div class="input lg">
                                    <input type="text">
                                </div>
                                <div class="input lg">
                                    <input type="text">
                                </div>
                                <div class="input lg">
                                    <input type="text">
                                </div>
                                <div class="input lg">
                                    <input type="text">
                                </div>
                                <div class="input lg">
                                    <input type="text">
                                </div>
                            </div>
                            <button class="btn-primary w-100">
                                تایید و ادامه
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    <script>
        $( ".item.right" ).click(function() {
            $('.section-auth').addClass('bg-right').removeClass('bg-left');
        });
        $( ".item.left" ).click(function() {
            $('.section-auth').addClass('bg-left').removeClass('bg-right');
        });
    </script>
@endsection
