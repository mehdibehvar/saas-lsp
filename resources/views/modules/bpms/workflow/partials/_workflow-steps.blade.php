<div class="tab-content {{ $tab == 'states' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($workflow)
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات فرایند را وارد کنید.</div>
        @endif
    </div>
</div>
