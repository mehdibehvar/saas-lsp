<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <span class="title lg"><span
                        class="ps-1">{{ $loop->iteration . " )" }}</span>{{ $survey->title }}</span>
            </div>
        </div>
        <span class="row-icon btn-circle sm si-chevron-down-r" data-jsc="footer.footedit"></span>
    </div>
    <div class="footer footedit" style="display: none;">
        <form method="" action="" class="card-inline table-responsive-all pt-0">
            <table class="bordered hoverless hover-focuss header-nowrap-fix text-center bg-white">
                <caption class="mt-neg-10 bg-white pt-3 pb-2">
                    <i class="si-star position-relative top-pos-7 fs-24 ps-1 text-secondary-50"></i>
                    در این بخش شما می‌توانید اهمیت و امتیاز انتخاب هر گزینه را برای کاندیدای پرسشنامه (بین ۰ تا ۱۰)
                    تعیین نمایید.
                </caption>
                <thead>
                <tr>
                    <td class="py-3 px-4 text-end">کاندیدا</td>
                    <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                        title="عنوان گزینه بصورت کامل">{{ Str::limit('برنامه نویس فول‌استک و توسعه‌دهنده بک‌اند با php', 40) }}</td>
                    <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                        title="عنوان گزینه بصورت کامل">{{ Str::limit('برنامه نویس نیستم', 40) }}</td>
                    <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                        title="عنوان گزینه بصورت کامل">{{ Str::limit('مخالفم', 40) }}</td>
                    <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                        title="عنوان گزینه بصورت کامل">{{ Str::limit('بله، درست است', 40) }}</td>
                    <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                        title="عنوان گزینه بصورت کامل">{{ Str::limit('خیر، صحیح نیست', 40) }}</td>
                    <td class="py-3 px-4" style="min-width:160px;width:160px;max-width:160px"
                        title="عنوان گزینه بصورت کامل">{{ Str::limit('خیر، صحیح نیست', 40) }}</td>
                </tr>
                </thead>
                <tbody>
                @for($i=1;$i<=8;$i++)
                    @relativeInclude('_smart-form-item-footer')
                @endfor
                </tbody>
            </table>

            <button class="btn-primary px-5 me-auto">ذخیره</button>
        </form>
    </div>
</div>
