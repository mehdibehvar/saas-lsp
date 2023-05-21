@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content p-stable">
        <section class="md">
            <div class="header">
                <span class="title text-secondary-50">لیست جلسات</span>
            </div>
            <div class="content">
                <div class="accordions">
                        @for($i=0;$i<=10;$i++)
                            <div class="accordion">
                                <div class="label ps-4 py-4">
                                    <i class="icon si-chart-bar-r"></i>
                                    <span class="text">{{ FAKER('lesson') }}</span>
                                </div>
                                @for($ii=0;$ii<=6;$ii++)
                                    <a href="http://lsp.mg/core/user/list" class="px-4">
                                        <i class="icon si-play-circle"></i>
                                        <span class="text">{{ FAKER('lesson') }}</span>
                                    </a>
                                @endfor
                            </div>
                        @endfor
                </div>
            </div>
        </section>
        <section class="padding">
            <div class="header padding-bottom">
                <span class="t-title lg">{{ FAKER('lesson') }}</span>
                <button class="btn-circle me-auto si-bookmark-plus-r"></button>
            </div>
            <div class="content padding-x">
                <video style="border-radius: var(--base-radius)"
                    class="video-js mb-5"
                    poster="https://s.7learn.com/themes/slt/assets//common/img/demo/land-video-box.jpg"
                    controls>
                    <source src="https://up.7learn.com/expertvid/php-intro.mp4" type="video/mp4"></source>
                </video>
                <p class="t-text lh-lg text-secondary-70 padding-bottom">
                    درآمد برنامه نویسی در ایران چقدر است؟ این پرسش یکی از سوالات متداولی که بسیاری از اطرافیان ما – اعم از دوست و آشنا – از ما می‌پرسند. امروزه با پیشرفت فناوری و توسعه کسب و کارهای اینترنتی، برنامه نویسی به یکی از پرمخاطب‌ترین حوزه‌ها برای تحصیل و کار تبدیل شده است. اما واقعا چه میزان تقاضا برای کار در این حوزه وجود دارد و آیا به اندازه نیروی جویای کار، عنوان شغلی می‌باشد؟ آیا زیرساخت‌ها و شرایط اشتغال ایران به گونه‌ای است که بتوان به راحتی استخدام شد یا به قول برخی از اطرافیان، کار در حوزه برنامه نویسی اشباع شده است؟
                </p>
                <span class="t-title lg padding-y">{{ FAKER('lesson') }}</span>
                <p class="t-text lh-lg text-secondary-70 padding-bottom">
                    حقیقت این است که تقریبا اغلب کسب و کارهای امروزی برای شروع نیاز به نیروی کار مسلط بر برنامه نویسی دارند. هر فروشگاهی که یک سایت دارد و یا به صورت اپلیکیشن در درسترس است با زبانهای برنامه نویسی محصول خود را ارائه کردند، و حتی بسیاری که همچنان به شیوه سنتی کار می‌کنند از تحلیلگران داده و ماشین لرنینگ برای پیش بینی رفتار و نیازهای مشتریان کمک می‌گیرند. پس اگر پشتکار لازم را داشته باشید همواره برایتان کار پیدا می‌شود و در رقابت با سایر برنامه نویسان، هرچه مهارت بالاتری داشته باشید شانس استخدام و کسب درآمد و میزان حقوق برنامه نویسی بیشتر می‌شود.
                </p>



                <div class="list-row-simple mx-0 mt-4 mb-5 bg-primary-7">
                    <div class="row">
                        <div class="col-12">
                            <span class="t-title md">
                                <i class="si-question"></i> سوال زیر را پاسخ دهید
                            </span>
                        </div>
                        <div class="col-12">
                            <p class="t-text lh-lg">
                                حقیقت این است که تقریبا اغلب کسب و کارهای امروزی برای شروع نیاز به نیروی کار مسلط بر برنامه نویسی دارند.
                            </p>
                        </div>
                        <div class="col-12 pt-4">
                            <textarea class="border-0" name="" rows="2" placeholder="پاسخ خود را اینجا بنویسید..."></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn-primary sm float-start">ارسال پاسخ</button>
                        </div>
                    </div>
                </div>

                <p class="t-text lh-lg text-secondary-70 padding-bottom">
                    حقیقت این است که تقریبا اغلب کسب و کارهای امروزی برای شروع نیاز به نیروی کار مسلط بر برنامه نویسی دارند. هر فروشگاهی که یک سایت دارد و یا به صورت اپلیکیشن در درسترس است با زبانهای برنامه نویسی محصول خود را ارائه کردند، و حتی بسیاری که همچنان به شیوه سنتی کار می‌کنند از تحلیلگران داده و ماشین لرنینگ برای پیش بینی رفتار و نیازهای مشتریان کمک می‌گیرند. پس اگر پشتکار لازم را داشته باشید همواره برایتان کار پیدا می‌شود و در رقابت با سایر برنامه نویسان، هرچه مهارت بالاتری داشته باشید شانس استخدام و کسب درآمد و میزان حقوق برنامه نویسی بیشتر می‌شود.
                </p>

                <p class="t-text lh-lg text-secondary-70 padding-bottom">
                    درآمد برنامه نویسی در ایران چقدر است؟ این پرسش یکی از سوالات متداولی که بسیاری از اطرافیان ما – اعم از دوست و آشنا – از ما می‌پرسند. امروزه با پیشرفت فناوری و توسعه کسب و کارهای اینترنتی، برنامه نویسی به یکی از پرمخاطب‌ترین حوزه‌ها برای تحصیل و کار تبدیل شده است. اما واقعا چه میزان تقاضا برای کار در این حوزه وجود دارد و آیا به اندازه نیروی جویای کار، عنوان شغلی می‌باشد؟ آیا زیرساخت‌ها و شرایط اشتغال ایران به گونه‌ای است که بتوان به راحتی استخدام شد یا به قول برخی از اطرافیان، کار در حوزه برنامه نویسی اشباع شده است؟
                </p>

                <div class="list-row-simple mx-0 mt-4">
                    <div class="row justify-content-between">
                        <div class="col-lg-4">
                            <button class="transparent float-end">
                                <i class="si-arrow-right-r"></i>
                                رفتن به جلسه بعدی
                            </button>
                        </div>
                        <div class="col-lg-4">
                            <button class="transparent float-start">
                                رفتن به جلسه قبلی
                                <i class="si-arrow-left-r"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::player-videojs')
@endsection
