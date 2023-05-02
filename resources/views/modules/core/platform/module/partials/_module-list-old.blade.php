<div class="row mx-0">
    <div class="col overflow-x-scroll px-0">
        <div class="list-row head">
            <div class="content align-items-center">
                <div class="list-col">
                    <span class="title">نام ماژول</span>
                </div>
                <div class="list-col flex-grow-1">
                    <span class="title">توضیح</span>
                </div>
                <div class="list-col sm align-items-end ps-2 ms-0 ltr">
                    <span class="title">نوع ماژول</span>
                </div>
                <div class="list-col xs align-items-end ps-2 ms-0 ltr">
                    <span class="title">وضعیت</span>
                </div>
            </div>
        </div>
        @foreach($modules as $module)
            @relativeInclude('_module-item', ['module' => $module])
        @endforeach
    </div>
</div>
