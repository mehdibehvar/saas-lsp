
        @foreach($galleries as $gallery)
            <div class="content">
                <img class="lg" src="{{ storage_url($gallery->url) }}"
                     alt="">
                <div class="list-col flex-grow-1">
                    <span title="(۲۰ اسفند ۱۴۰۲)">{{ $gallery->title }}</span>
                    <div class="options ha-show">
                        <a class="text-danger-dark" data-jsc="modal#action-modal"
                           data-modal='{"action":"{{ safe_route('core.file.manager.delete', $gallery->id) }}","backurl":"","header":"حذف فایل","message":"آیا قصد دارید این فایل را حذف کنید؟","btn":"حذف"}'
                           href="#">پاک کردن</a>
                        <a href="{{ storage_url($gallery->url) }}" target="_blank">نمایش</a>
                    </div>
                </div>
                <div class="list-col sm align-items-center">
                                                <span class="subtitle">
                    {{ $gallery->formatted_size }}
                </div>
            </div>
        @endforeach
 
