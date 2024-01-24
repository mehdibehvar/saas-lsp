<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $hook->title_fa }}</title>
</head>
<body>

@if($user)
    @include('modules.core.shortcode.hook.form', ['hook' => $hook, 'user' => $user])
@endif

@if(!$user && $hook->fields['conditions']['required_login'])
    <form action="{{ $loginUrl }}">
        <button>ورود جهت دریافت فایل</button>
    </form>
@endif

</body>
</html>
