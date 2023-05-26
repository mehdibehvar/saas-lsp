@foreach($questions as $question)
    <div class="col-12 mb-2">
        <div class="d-flex mb-2">
            <span class="ms-2">{{ $loop->iteration }}- </span>
            <div>{!! $question->question !!}</div>
        </div>
        <div class="">
            @relativeInclude('types.'.$question->type->value)
        </div>
    </div>
@endforeach
