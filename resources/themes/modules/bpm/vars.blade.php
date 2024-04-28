<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

@if(!empty($workflow->vars))

    <form action="{{ safe_route('bpms.workflow.tasks.vars.save', $workflow->id) }}" method="post">
        @method('post')
        @csrf
        @foreach($workflow->vars as $var)
            <div>
                <label for="{{$var['name']}}">{{ $var['name_fa'] }}</label>
                <input type="{{ \BPM\Shared\Enums\VarType::from($var['type'])->toHtmlInputType()  }}"
                       name="{{ $var['name'] }}"
                       id="{{$var['name']}}">
            </div>
            <br>
        @endforeach

        <button>ثبت</button>
    </form>
@endif

</body>
</html>
