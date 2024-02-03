<a href="{{ route('cms.hook.excel', $hook->id)}}" class="btn sm copy-toast">
    نسخه کامل اکسل
</a>
<a href="{{ route('cms.hook.excel', $hook->id)}}?columns=name,mobile" class="btn sm copy-toast">
    اسم و موبایل
</a>
<a href="{{ route('cms.hook.excel', $hook->id)}}?columns=name,email" class="btn sm copy-toast">
    اسم و ایمیل
</a>
