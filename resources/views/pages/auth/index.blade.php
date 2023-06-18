@extends('layouts.base-simple')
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
                                    <span class="title">ثبت نام</span>
                                </div>
                            </a>
                        </div>

                        <div class="content tab-content active">
                            <div class="card-wizard">
                                @relativeInclude('partials._auth-form')
                                @relativeInclude('partials._login-form')
                                @relativeInclude('partials._verification-form')
                            </div>
                        </div>

                        @relativeInclude('partials._register-form')
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('footer')
    <style>
        .card-wizard > * {
            display: flex;
        }
        .card-wizard > :not(.active) {
            display: none;
        }
    </style>
    <script>
        $(document).on('click', '.item.right', function () {
            $('.section-auth').addClass('bg-right').removeClass('bg-left');
        });
        $(document).on('click', '.item.left', function () {
            $('.section-auth').addClass('bg-left').removeClass('bg-right');
        });

        $(document).on('click', '.wizard-cta', function () {
            $(this).closest('.wizard-item').hide().fadeOut();
            var wizard = $(this).attr("data-wizard");
            $(wizard).hide().fadeIn().css('display', '-webkit-flex').css('display', 'flex');
        });

        $(document).ready(function () {
            updateInputs($('.card-auth input[name=input]').val());
        });
        $(document).on('keyup', '.card-auth input[name=input]', function () {
            updateInputs($(this).val());
        });
        $(document).on('change', '.card-auth input[name=input]', function () {
            updateInputs($(this).val());
        });

        function updateInputs(input)
        {
            $('.card-verification input[name=input]').val(input)
            $('.card-login input[name=input]').val(input)
        }

        function addInputValue(data)
        {
            let _this = data.tag,
                dataTag = JSON.parse(_this.attr('data-ajax')),
                input = $('input[name=input]').val();

            dataTag.input = input;
            _this.attr('data-ajax', JSON.stringify(dataTag));
        }
    </script>
@endsection
