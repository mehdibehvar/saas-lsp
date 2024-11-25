<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($form === 'redirect')
            انتقال به درگاه بانک
        @else
            انتقال به سایت مرجع
        @endif
    </title>
    <style>
        @font-face {
            font-family: iransans;
            src: url(https://cdn.jsdelivr.net/npm/iransans@1.0.0/woff/IRANSansWeb.woff);
        }
        body *{
            font-family: iransans,tahoma;
            text-align: center;
        }
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            direction: rtl;
            color: #ffffff;
            background: #272727 url(https://up.7learn.com/1/bg/bgt-70.png) !important;
            background-repeat: repeat-x !important;
        }

        #loader {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #4CAF50;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 10px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .gobtn:hover {
            background-color: #499F50;
        }
        .gobtn {
            background-color: #333;
            color: white;
            padding: 10px 32px;
            margin: 30px auto;
            text-align: center;
            display: block;
            font-size: 20px;
            cursor: pointer;
            border-radius: 8px;
            border: none;
        }

        .red {
            color: #c01919;
        }

        .green {
            color: #4CAF50;
        }
    </style>
</head>
<body>
<div>
    @php($webDevice = \App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice::WEB->value)
    @if($form === 'callback')
        <h3 style="font-size: 25px;" class="{{$status === 1 ? 'green' : 'red'}}">{{$message}}</h3>
        <p>در صورت منتقل نشدن به {{$device === $webDevice ? 'سایت' : 'اپلیکیشن'}} روی دکمه زیر کلیک کنید ...</p>
        @if($device === $webDevice)
            <button class="gobtn" onclick="submitForm()">بازگشت به سایت</button>
        @else
            <a href="{{$action}}" class="my-button">بازگشت به اپلیکیشن</a>
        @endif
    @endif
    @if($form === 'redirect')
        <h3 style="font-size: 25px;">در حال انتقال به درگاه بانک ...</h3>
        <p>در صورت منتقل نشدن به بانک روی دکمه زیر کلیک کنید ...</p>
        <button class="gobtn" onclick="submitForm()">کلیک کنید</button>
    @endif
    <div id="loader"></div>
</div>

<form method="{{ $method }}" action="{{ $action }}" id="redirect-form">
    @foreach($inputs as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
</form>

@if(($form === 'callback' && $device === $webDevice) || $form === 'redirect')
    <script>
        function submitForm() {
            document.getElementById('redirect-form').submit()
        }

        window.setTimeout("submitForm()", 2000);
    </script>
@endif
</body>
</html>
