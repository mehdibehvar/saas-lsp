@extends('app.default.layout.base-simple')
@section('title', 'ورود به سایت')
@section('content')
    <div class="section-auth">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="card" data-jsc="tabs">
                        <div class="card-info flex-row justify-content-center">
                            <a class="item right active">
                                <div class="text">
                                    <span class="title">ورود به سایت</span>
                                </div>
                            </a>
                            <a class="item left">
                                <div class="text">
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
                            <button class="sm transparent w-100">ورود با کلمه عبور</button>
                        </div>
                        <div class="content tab-content">
                            <i class="icon si-comment-text-r"></i>
                            <h3 class="title"> عضویت با شماره موبایل </h3>
                            <span class="subtitle"> برای ادامه شماره موبایل خود را وارد کنید. </span>
                            <div class="inputs">
                                <div class="input lg">
                                    <input type="text" class="text-center ltr">
                                </div>
                                <div class="input lg">
                                    <input type="text" class="text-center ltr">
                                </div>
                                <div class="input lg">
                                    <input type="text" class="text-center ltr">
                                </div>
                                <div class="input lg">
                                    <input type="text" class="text-center ltr">
                                </div>
                                <div class="input lg">
                                    <input type="text" class="text-center ltr">
                                </div>
                            </div>
                            <button class="btn-primary w-100">
                                تایید و دریافت کد
                                <i class="si-arrow-left-r"></i>
                            </button>
                            <button class="sm transparent w-100">ورود با کلمه عبور</button>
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
