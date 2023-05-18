@extends('layouts.base')
@section('title', 'تنظیمات')
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header row">
                <form class="col-3 search-box-parent sm" action="http://lsp.mg/platform/theme/list" method="get">
                    <div class="input-group sm search-box ">
                        <button class="close-btn btn sm si-cross-r"></button>
                        <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="">
                        <button class="search-btn sm si-search-r"></button>
                    </div>
                </form>
                <div class="col-xxl-3 col-lg-4 col-5 me-auto">
                    <a href="http://lsp.mg/platform/theme/add" class="btn-success sm w-100 float-start">
                        بروزرسانی آیکن‌ها
                    </a>
                </div>
            </div>
            <div class="content">
                <div class="card-grid-icons padding">
                    @for($i=0;$i<1000;$i++)
                        <div class="{{ rand(1,1000) % 2 == 0 ? 'active' : '' }}" data-jsc="copy" data-value="si-user">
                            <i class="si-user"></i>
                            <span>si-user</span>
                            <span class="unicode">eaf6</span>
                        </div>
                    @endfor
                </div>
            </div>
        </section>
    </div>
@endsection
