<section>
    <div class="header p-0 card-info sticky-header">
        <div class="item active">
            <span class="title">دوره‌های مدرس</span>
        </div>
    </div>
    <div class="padding-x padding-bottom">
        <div class="table-responsive">
            <table class="text-center hover-focus header-sm">
                <thead>
                <tr>
                    <th class="text-end">دوره</th>
                    <th style="width: 140px">ویرایش</th>
                    <th style="width: 140px">مشاهده</th>
                    <th style="width: 140px">لندینگ</th>
                </tr>
                </thead>
                <tbody>
                @foreach($products as $product)
                    <tr>
                        <td class="text-end">{{ $product->title }}</td>
                        <td>
                            <a href="{{ route('lms.product.editor', $product->slug) }}"
                               target="_blank" class="btn-light-primary sm">
                                <i class="si-edit-3-r"></i>
                                ویرایش جلسات
                            </a>
                        </td>
                        <td>
                            <a href="{{ $product->chapters_url }}" target="_blank" class="btn-light-primary sm">
                                <i class="si-tv-r"></i>
                                مشاهده
                            </a>
                        </td>
                        <td>
                            <a href="٫" class="btn-light-primary sm">
                                <i class="si-monitor-r"></i>
                                لندینگ دوره
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
