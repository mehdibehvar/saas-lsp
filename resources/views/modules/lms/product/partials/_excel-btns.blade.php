<a href="{{ safe_route('lms.enrollment.export',['product_id'=>$product->id])}}" class="btn sm">
    <span class="truncate w-75">دانلود اکسل اطلاعات کامل</span>
    <i class="left icon si-file-download-r"></i>
</a>
<a href="{{ safe_route('lms.enrollment.export', ['product_id'=>$product->id,'columns'=>['real_name','mobile']])}}"
   class="btn sm">
    <span class="truncate w-75">دانلود اکسل (نام و موبایل)</span>
    <i class="icon si-file-download-r"></i>
</a>
<a href="{{ safe_route('lms.enrollment.export',['product_id'=>$product->id,'columns'=>['real_name','email']])}}"
   class="btn sm">
    <span class="truncate w-75">دانلود اکسل (نام و ایمیل)</span>
    <i class="icon si-file-download-r"></i>
</a>
<a data-id="{{$product->id}}"
   class="btn sm btn-export-modal">
    <span class="truncate w-75">خروجی شرطی</span>
    <i class="icon si-file-download-r"></i>
</a>
