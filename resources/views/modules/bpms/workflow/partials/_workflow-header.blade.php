<div class="header p-0 card-info sticky-header">
    @php($tab = request('tab'))
    <div class="item cursor-pointer {{ !$tab || $tab == 'info' ? 'active' : '' }}">
        <i class="icon si-info-r"></i>
        <span class="title">اطلاعات فرایند</span>
    </div>
    <div class="item cursor-pointer {{ $tab == 'variables' ? 'active' : '' }}">
        <i class="icon si-file-invoice-r"></i>
        <span class="title">متغییر های فرایند</span>
    </div>
    <div class="item cursor-pointer {{ $tab == 'states' ? 'active' : '' }}">
        <i class="icon si-list-ordered-2-r"></i>
        <span class="title">مراحل فرایند</span>
    </div>
    <div class="item cursor-pointer {{ $tab == 'distribution' ? 'active' : '' }}">
        <i class="icon si-calendar-note-r"></i>
        <span class="title">برنامه توزیع</span>
    </div>
    <div class="item cursor-pointer {{ $tab == 'failureReason' ? 'active' : '' }}">
        <i class="icon si-list-unordered-5-r"></i>
        <span class="title">دلایل شکست</span>
    </div>
    <div class="item cursor-pointer {{ $tab == 'banner' ? 'active' : '' }}">
        <i class="icon si-image-3"></i>
        <span class="title">بنر</span>
    </div>
</div>
