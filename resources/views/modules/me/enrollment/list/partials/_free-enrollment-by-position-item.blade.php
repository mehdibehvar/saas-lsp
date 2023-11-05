<div class="col-xl-4 col-sm-6">
    <div class="card-enrollment" style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
        <div class="header">
            <div class="icon">
                @if($product->icon_single_color != '')
                    <img src="{{ $product->icon_single_color }}" alt="{{ $product->title }}">
                @else
                    <i class="si-play-circle"></i>
                @endif
            </div>
            <div class="text">
                <span class="title">{{ $product->title }}</span>
                <small class="subtitle">{{$product->mainTeacher()?->full_name }}</small>
            </div>
        </div>
        <form class="footer" data-jsc="ajax-form" method="POST" data-after-success="refresh" action="{{ route('me.enrollment.enroll-freely', $product->id) }}">
            @csrf
            <input type="hidden" name="backUrl" >
            <button class="btn-success w-100">
                <i class="si-gift-r"></i>
                ثبت نام رایگان و مشاهده دوره
            </button>
        </form>
    </div>
</div>
