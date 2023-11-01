<section class="card-info border-end  d-flex justify-content-center h-100 p-2">
    <div
        class="d-flex flex-column justify-content-between flex-stretch h-100 border border-2 border-danger">
        <div class="d-flex flex-column gap-2">
            <a href="#">
                <div class="btn w-100">
                    <label>
                        <span>تاپیک های باز</span>
                    </label>
                    <div class="border-end pe-2 ps-0">
                        <span>{{to_persian(rand(1,400))}}</span>
                    </div>
                </div>
            </a>
            <a href="#">
                <div class="btn w-100">
                    <label>
                        <span>منتظر پاسخ شما</span>
                    </label>
                    <div class="border-end pe-2 ps-0">
                        <span>{{to_persian(rand(1,100))}}</span>
                    </div>
                </div>
            </a>
        </div>
        <a href="#">
            <div class="btn w-100">
                <span>همه تاپیک ها</span>
            </div>
        </a>
    </div>
</section>
