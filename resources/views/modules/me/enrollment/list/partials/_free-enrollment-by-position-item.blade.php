<div class="col-xl-4 col-sm-6">
    <div class="card-enrollment h-100" style="--theme: {{ $enrollment->entity->color != "" ? $enrollment->entity->color : 'var(--primary)' }}">
        <div class="thumbnail mb-2 mb-sm-2 mb-md-0 {{ empty($enrollment->entity->banner_url) ? 'theme' : '' }}">
            <img src="{{ !empty($enrollment->entity->banner_url) ? $enrollment->entity->banner_url : asset('img/thumbnail.png') }}" alt="{{ $enrollment->entity->title }}">
            <div class="header">
                <div class="text">
                    <span class="title">{{ $enrollment->entity->title }}</span>
                    @if(!is_null($enrollment->entity->mainTeacher()?->full_name))
                        <small class="subtitle">{{$enrollment->entity->mainTeacher()?->full_name }}</small>
                    @endif
                </div>
            </div>
        </div>
        <form class="footer" data-jsc="ajax-form" method="POST" data-after-success="refresh" action="{{ route('me.enrollment.enroll-freely', $product->id) }}">
            @csrf
            <input type="hidden" name="backUrl" >
            <button class="btn-primary w-100">
                <i class="si-gift-r"></i>
                ثبت نام رایگان و مشاهده دوره
            </button>
        </form>
    </div>
</div>
