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
        body {
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            direction: rtl;
        }

        #loader {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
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

        .my-button {
            background-color: #4CAF50; /* Green */
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: block;
            font-size: 16px;
            margin: 10px auto;
            cursor: pointer;
            border-radius: 8px;
            width: 200px;
        }

        .red {
            color: #c01919;
        }

        .green {
            color: #4CAF50;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
<div>
    @php($webDevice = \App\Modules\SalesFlow\Payment\Enums\PaymentSourceDevice::WEB->value)
    @if($form === 'callback')
        <h3 class="text-center {{$status === 1 ? 'green' : 'red'}}">{{$message}}</h3>
        <p class="text-center">در صورت منتقل نشدن به {{$device === $webDevice ? 'سایت' : 'اپلیکیشن'}}روی دکمه زیر کلیک کنید ...</p>
        @if($device === $webDevice)
            <button class="my-button" onclick="submitForm()" href="{{$action}}">بازگشت به سایت</button>
        @else
            <a href="{{$action}}" class="my-button">بازگشت به اپلیکیشن</a>
        @endif
    @endif
    @if($form === 'redirect')
        <h3 class="text-center">در حال انتقال به درگاه بانک ...</h3>
        <p class="text-center">در صورت منتقل نشدن به بانک روی دکمه زیر کلیک کنید ...</p>
        <button class="my-button" onclick="submitForm()">کلیک کنید</button>
    @endif
    <div id="loader"></div>
</div>

<form method="{{ $method }}" action="{{ $action }}" id="redirect-form">
    @foreach($inputs as $name => $value)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
</form>

@if(($form === 'callback' && $device === $webDevice) || $form === 'redirect')
    @include('Script::jquery')
    <script>
        function submitForm() {
            document.getElementById('redirect-form').submit()
        }

        window.setTimeout("submitForm()", 2000);
    </script>
@endif
</body>
</html>
