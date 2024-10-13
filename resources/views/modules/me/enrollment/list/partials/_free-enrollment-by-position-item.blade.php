<div class="col-xl-4 col-sm-6">
    <div class="card-enrollment h-100" style="--theme: {{ $product->color }}">
        <div class="thumbnail mb-2 mb-sm-2 mb-md-0 {{ $product->banner_class }}">
            <img src="{{ get_media_url($product->banner, get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::BANNER)) }}" alt="{{ $product->title }}">
            <div class="header">
                <div class="text">
                    <span class="title">{{ $product->title }}</span>
                    @if(!is_null($product->main_teacher))
                        <small class="subtitle">{{ $product->main_teacher->full_name }}</small>
                    @endif
                </div>
            </div>
        </div>
        <form class="footer" data-jsc="ajax-form" method="POST" data-after-success="refresh"
              action="{{ safe_route('me.enrollment.enroll-freely', $product->id) }}">
            @csrf
            <input type="hidden" name="backUrl">
            <button class="btn-primary w-100">
                <i class="si-gift-r"></i>
                ثبت نام رایگان و مشاهده دوره
            </button>
        </form>
    </div>
</div>
