<div class="w-100 pt-3 px-4">
    @if(session()->has('message'))
        <div class="alert bg-success">
            <span>{!! session()->get('message') !!}</span>
            <i class="close si-cross-r cursor-pointer fs-20 me-auto"></i>
        </div>
    @endif
    @if(session()->has('error'))
        <div class="alert bg-danger">
            <span>{!! session()->get('error') !!}</span>
            <i class="close si-cross-r cursor-pointer fs-20 me-auto"></i>
        </div>
    @endif
</div>
