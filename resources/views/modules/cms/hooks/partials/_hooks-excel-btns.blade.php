<a href="{{ safe_route('cms.hook.excel', $hook->id)}}" class="btn sm copy-toast">
    <span class="truncate w-75">دانلود اکسل اطلاعات کامل</span>
    <i class="left icon si-file-download-r"></i>
</a>
<a href="{{ safe_route('cms.hook.excel', $hook->id)}}?columns=name,mobile" class="btn sm copy-toast">
    <span class="truncate w-75">دانلود اکسل (نام و موبایل)</span>
    <i class="icon si-file-download-r"></i>
</a>
<a href="{{ safe_route('cms.hook.excel', $hook->id)}}?columns=name,email" class="btn sm copy-toast">
    <span class="truncate w-75">دانلود اکسل (نام و ایمیل)</span>
    <i class="icon si-file-download-r"></i>
</a>
