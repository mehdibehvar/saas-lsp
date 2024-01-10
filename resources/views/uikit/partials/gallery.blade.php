<div class="row">
    <div class="col-lg-8 col-12">
        <section class="no-header mb-5" data-jsc="gallery">
            <div class="content padding-x">
                <div class="media-gallery">
                    <div class="screen spinner-center">
                        <div class="control">
                            <i class="si-arrow-right-r next"></i>
                            <i class="si-arrow-left-r prev"></i>
                        </div>
                        <img id="lazyImage"  src="https://s.7learn.com/uploads/2022/10/iran-income01.jpg"
                             alt="">
                    </div>
                    <div class="thumbnails row" style="max-height: 100px;">
                        <div class="item active col">
                            <img src="{{  Vite::image('demo/article/1.png') }}"
                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income01.jpg"
                                 alt="Image 1">
                        </div>
                        <div class="item col">
                            <img src="{{  Vite::image('demo/article/2.png') }}"
                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income02.jpg"
                                 alt="Image 2">
                        </div>
                        <div class="item col">
                            <img src="{{  Vite::image('demo/article/3.png') }}"
                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income03.jpg"
                                 alt="Image 3">
                        </div>
                        <div class="item col">
                            <img src="{{  Vite::image('demo/article/4.png') }}"
                                 data-img="https://s.7learn.com/uploads/2022/10/iran-income05.jpg"
                                 alt="Image 4">
                        </div>
                        <div class="item col">
                            <img src="{{  Vite::image('demo/article/5.png') }}"
                                 data-img="https://s.7learn.com/uploads/2022/09/is-edu-necessary01.jpg"
                                 alt="Image 5">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <div class="col-lg-4 col-12">
        <section class="no-header">
            <div class="content padding-x flex-row">
                <button class="btn-outline-primary w-100 ms-2" data-jsc="modal#modal2">یه مدال خوشگلو
                    باز
                    کن
                </button>
                <form method="POST" action="/" class="modal stable md" id="modal2">
                    <input type="hidden" name="_token"
                           value="VCaDAa5DzDsECmTjTBP1hLGuwPdX7BY5Szg1sUMP">
                    <div class="card">
                        <div class="header">
                            <i class="icon si-plus-square"></i>
                            افزودن کاربر جدید
                            <i class="close si-cross-r"></i>
                        </div>
                        <div>
                            <div class="input">
                                <input type="text" name="real_name">
                                <label>نام کاربر</label>
                            </div>
                            <div class="input">
                                <input type="text" name="mobile" class="ltr">
                                <label>شماره موبایل</label>
                            </div>
                            <div class="input">
                                <input type="text" name="email" class="ltr">
                                <label>ایمیل کاربر</label>
                            </div>
                            <label class="mt-3">
                                <input type="checkbox" name="got_acceptance_to_create_user's_account"
                                       value="">
                                با ایشان برای ساخت اکانت کاربری هماهنگ کردم
                            </label>
                            <label>
                                <input type="checkbox" name="mobile_verified" value="">
                                شماره موبایل تایید شده هست
                            </label>
                            <label class="mb-2">
                                <input type="checkbox" name="send_login_info" value="">
                                نام کاربری و رمز برایشان پیامک شود؟
                            </label>
                        </div>
                        <div class="footer">
                            <button class="btn-primary w-100 spinner-left">ایجاد کاربر جدید</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>
