<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col full">
                <span class="title lg"><span class="ps-1">{{ PERSIAN_NUMBER($i).") " }}</span>{{ FAKER('survey_question') }}</span>
            </div>
        </div>
        <span class="row-icon btn-circle sm si-chevron-down-r" data-jsc="footer.footedit"></span>
    </div>
    <div class="footer footedit" style="display: none;">
        <form method="" action="" class="card-inline table-responsive-all">
            <table class="bordered hoverless header-nowrap-fix text-center bg-white">
                <thead>
                <tr>
                    <th class="py-3 px-4 text-end">گزینه ها</th>
                    <th class="py-3 px-4" style="width: 150px;max-width: 150px">موافقم</th>
                    <th class="py-3 px-4" style="width: 150px;max-width: 150px">مخالفم</th>
                    <th class="py-3 px-4" style="width: 150px;max-width: 150px">بله، درست است</th>
                    <th class="py-3 px-4" style="width: 150px;max-width: 150px">خیر، صحیح نیست</th>
                    <th class="py-3 px-4" style="width: 150px;max-width: 150px">همه موارد</th>
                </tr>
                </thead>
                <tbody>
                @for($i=1;$i<=8;$i++)
                    @relativeInclude('_form-editor-footer-item')
                @endfor
                </tbody>
            </table>

            <button class="btn-primary px-5 me-auto">ذخیره</button>
        </form>
    </div>
</div>
