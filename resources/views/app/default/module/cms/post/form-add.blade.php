@extends('app.default.layout.base')
@section('title', 'افزودن مقاله')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-chart-bar"></i>
                    <div class="text">
                        <span class="title">افزودن مقاله <span class="badge-primary sm me-2">فاز اول</span></span>
                    </div>
                </div>
            </div>
            <form class="content padding ajax-form" method="post" action="<?= site_url('/app/product/save') ?>">
                <div class="row justify-content-center pt-2 pt-sm-4 pt-lg-5">
                    <div class="col-xl-7 col-lg-9">
                        <div class="row align-items-center">
                            <div class="col-12">
                                <div class="input">
                                    <input type="text" name="title">
                                    <label>عنوان</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input ltr">
                                    <input type="text" name="slug">
                                    <label>slug</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نوع مقاله</label>
                                    <select name="type">
                                        <option value="post">مقاله</option>
                                        <option value="page">برگه</option>
                                        <option value="video">ویدیو</option>
                                        <option value="podcast">پادکست</option>
                                        <option value="qa">سوالات متداول</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>دسته‌بندی</label>
                                    <select name="type" class="select-js-category">
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                        <option value=""><?=FAKER('cat_fa') ?></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="line-separator">
                            این مقاله برای کدام پرسونا مناسب است؟
                        </div>
                        <div class="row mb-3">
                            <?php for($i=1;$i<=6;$i++): ?>
                            <div class="col-12">
                                <div class="card-checked">
                                    <div class="header">
                                        <img class="avatar lg" src="<?=app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="">
                                        <span class="title"><?=FAKER('full_name') ?></span>
                                    </div>
                                    <p class="text"><?=FAKER('article') ?></p>
                                    <input class="hide" type="checkbox" name="id" value="">
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                        <div class="row mb-3 mt-5 align-items-center">
                            <div class="col-sm-6">
                                <div class="input">
                                    <input type="text" class="datepicker" name="deadline">
                                    <label>ددلاین پروژه</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group">
                                    <label>نویسنده مقاله</label>
                                    <select name="" id="" class="select-js-author">
                                        <?php for($i=1;$i<=10;$i++): ?>
                                        <option value=""><?=FAKER('full_name')?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <div class="editor" name="note" placeholder="نکات مهم برای نویسنده مقاله"></div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-primary px-5">ایجاد مقاله
                                    <i class="si-arrow-left-r"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
@endsection
@section('footer')
    @include('app.default/scripts/magic-suggest')
    @include('app.default/scripts/date-picker')
    <script>
        $('.select-js-category').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-author').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
