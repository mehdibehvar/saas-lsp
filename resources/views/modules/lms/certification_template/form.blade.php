<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ویرایشگر تمپلیت مدرک</title>
    <style>
        *,
        *:before,
        *:after {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font: inherit;
        }

        :root {
            --input-radius: 8px;
        }

        body {
            background-color: #fbf9fa;
            padding: 100px 0 40px;
        }

        .fw-700 {
            font-weight: 700;
        }

        .ltr {
            direction: ltr;
            text-align: left;
        }

        .overfolow-scroll {
            overflow: scroll;
        }

        .container {
            max-width: 1600px;
            margin-left: auto;
            margin-right: auto;
            padding-right: 20px;
            padding-left: 20px;
        }

        /* استایل header */
        #header {
            background: #fff;
            padding: 15px 0;
            box-shadow: 0 0 20px rgba(0, 0, 0, .05), 0 0 5px rgba(0, 0, 0, .1);
            margin-bottom: 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 100;
        }

        #header>.content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 5px;
        }

        #header .left-controls,
        #header .right-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .separator {
            display: flex;
            width: 2px;
            height: 30px;
            background: #f6f3f4;
            margin: 0 2px;
        }

        .dropdown {
            position: relative;
        }

        .dropdown.show .menu {
            display: flex;
        }

        .dropdown .menu {
            width: 300px;
            display: none;
            flex-direction: column;
            align-items: stretch;
            position: absolute;
            z-index: 10;
            top: calc(100% + 4px);
            right: 0;
            background: white;
            border-radius: var(--input-radius);
            box-shadow: 0 0 20px rgba(0, 0, 0, .05), 0 0 5px rgba(0, 0, 0, .1);
            padding: 4px 0;
        }

        .dropdown .menu>* {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 15px;
            color: #000;
            transition: all ease-in-out .1s;
        }

        .dropdown .menu>* span,
        .dropdown .menu>* small {
            font-size: 15px;
            line-height: 26px;
        }

        .dropdown .menu>* span {
            font-weight: 500;
        }

        .dropdown .menu>* small {
            font-weight: 400;
        }

        .dropdown .menu>* small {
            color: #99a1af;
        }

        .dropdown .menu>.heading {
            flex-direction: column;
            padding-top: 20px;
            padding-bottom: 20px;
            text-align: center;
            justify-content: center;
        }

        .dropdown .menu>.heading span {
            font-weight: 600;
            font-size: 20px;
        }

        .dropdown .menu> :not(:last-child) {
            border-bottom: solid 1px #f6f3f4;
        }

        .dropdown .menu>*:not(.heading):hover {
            background: #f6f3f4;
        }

        .notif {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background-color: #00bc7d;
            color: white;
            padding: 15px 20px;
            border-radius: var(--input-radius);
            z-index: 1000;
            transition: opacity 0.5s ease;
            font-size: 16px;
        }

        input:not(.draggable):focus {
            outline: none;
            border-color: #6a7282;
        }

        button,
        input {
            padding: 5px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 16px;
            font-weight: 450;
            border-radius: var(--input-radius);
            height: 46px;
            border: solid 1px #d1d5dc;
            transition: background-color ease-in-out .1s, border ease-in-out .1s;
        }

        button {
            background: #364153;
            border-color: #364153;
            color: white;
            cursor: pointer;
        }

        button:hover,
        button.show {
            background: #6a7282;
            border-color: #6a7282;
        }

        button.square,
        input.square {
            width: 46px;
            padding: 5px;
        }

        button svg {
            width: 19px;
            height: 19px;
            fill: white;
        }

        button.success {
            background: #00bc7d;
            border-color: #00bc7d;
        }

        button.success:hover,
        button.success.show {
            background: #009966;
            border-color: #009966;
        }

        button.outline {
            background: white;
            border-color: #d1d5dc;
        }

        button.outline svg {
            fill: #6a7282;
        }

        button.outline:hover,
        button.outline.show {
            background: #6a7282;
            border-color: #6a7282;
        }

        button.outline:hover svg,
        button.outline.show svg {
            fill: white;
        }

        button.border-transparent {
            border-color: transparent;
        }

        button.icon-lg svg {
            width: 22px;
            height: 22px;
        }

        .main-content {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        #templateName {
            min-width: 300px;
        }

        /* کنترل تغییر اندازه فونت برای المان انتخاب‌شده */
        #fontControls {
            display: block;
            padding: 15px 20px;
            background-color: white;
            border-radius: var(--input-radius);
            font-size: 16px;
        }

        #fontControls>* {
            display: inline;
        }

        #fontControls>input {
            margin: 0 5px;
            height: inherit;
            padding-top: 7px;
        }

        #fontSizeInput {
            width: 60px;
            padding: 3px;
            font-size: 14px;
            text-align: center;
        }

        /* container مدرک با ابعاد ۱۲۸۰ در ۷۲۰ */
        #certificate {
            width: 1600px;
            height: 900px;
            position: relative;
            margin: 0 auto;
            border: 1px solid #ccc;
            background-image: url('https://slidemodel.com/wp-content/uploads/FF0417-01-free-certificate-template-16x9-1.jpg');
            background-size: cover;
            background-position: center;
        }

        /* استایل برای المان‌های قابل جابجایی */
        .draggable {
            position: absolute;
            padding: 15px;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid #364153;
            cursor: move;
            user-select: none;
            border-radius: var(--input-radius);
            transition: outline ease-in-out .15s;
            outline: 0 solid transparent;
        }

        .draggable:hover {
            border-color: #fb2c36;
            outline: 1px solid #fb2c36;
        }

        /* حالت انتخاب شده برای المان‌ها */
        .active {
            border: 1px dashed #fb2c36;
        }

        /* موقعیت‌های پیش‌فرض */
        #topLeft {
            top: 10px;
            left: 10px;
        }

        #centerText {
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        #bottomRight {
            bottom: 10px;
            right: 10px;
        }

        @media(max-width: 900px) {
            #uploadBtn .text {
                display: none;
            }
        }

        @media(max-width: 700px) {
            #saveBtn .text {
                display: none;
            }
        }

        @media(max-width: 700px) {
            #templateName {
                min-width: inherit;
            }
        }

        @media(max-width: 550px) {

            :root {
                --input-radius: 6px;
            }

            .container {
                padding-right: 10px;
                padding-left: 10px;
            }

            #header .separator {
                display: none;
            }

            #header .left-controls,
            #header .right-controls {
                gap: 5px;
            }

            button,
            input {
                padding: 5px 10px;
                font-size: 15px;
                height: 38px;
            }

            button.square,
            input.square {
                width: 38px;
            }
        }

        /* uploader styles */
        .uploader-container {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            position: relative;
            background: #364153;
            border-radius: var(--input-radius);
            overflow: hidden;
            height: 46px;
            transition: background-color ease-in-out .1s, border ease-in-out .1s;
            cursor: pointer;
        }

        

        .uploader-container .upload-component {
            color: white;
            justify-content: center;

        }

        .uploader-container .upload-component .choose-file {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 46px;
            padding: 5px 14px;
            gap: 12px;
            position: relative;
            z-index: 10;
        }

        

        .uploader-container .upload-component input {
            display: none;
            position: absolute;
            outline: 3px solid red;
            inset: 0;
            width: 100%;
        }

        .uploader-container .upload-component img {
            width: 18px;
            height: 18px;
        }


        .uploader-container:hover {
            background: #6a7282;
            border-color: #6a7282;
        }
        @media(max-width: 700px) {
            .uploader-container .upload-component span {
                display: none;
            }
        }
        @media screen and (max-width: 550px) {
            .uploader-container {
                height: 38px;
            }
        }
        @media screen and (max-width: 550px) {
            .uploader-container .upload-component .choose-file {
                padding: 5px 10px;
                height: 38px;
            }
        }

       

        /* toast styles */
        [class^='toast-'],
        [class*=' toast-'] {
            position: fixed;
            padding: 10px 28px;
            border-radius: 4px;
            border: none;
            background: #6c757d;
            color: white;
            z-index: 1000000000000000000;
            line-height: 36px;
            font-size: 16px;
            font-weight: 500;
            display: -webkit-flex;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow:
                0 0 44px rgba(0, 0, 0, 0.3),
                0 0 15px rgba(0, 0, 0, 0.3);
            transition: all 0.15s;
            top: -100px;
            right: 20px;
        }

        [class^='toast-'] i,
        [class*=' toast-'] i {
            font-size: 24px;
        }

        [class^='toast-'].active,
        [class*=' toast-'].active {
            top: 40px;
        }

        [class^='toast-'].success,
        [class*=' toast-'].success {
            background: #28a745;
            box-shadow: 0 0 44px rgba(40, 167, 69, 0.4);
           
        }

        [class^='toast-'].danger,
        [class*=' toast-'].danger {
            background: #dc3545;
            box-shadow: 0 0 44px rgba(220, 53, 69, 0.4);
        }

        [class^='toast-'].warning,
        [class*=' toast-'].warning {
            background: #ffc107;
            box-shadow: 0 0 44px rgba(255, 193, 7, 0.4);
        }

        [class^='toast-'].lg,
        [class*=' toast-'].lg {
            padding: 14px 32px;
            line-height: 40px;
            font-size: 18px;
            font-weight: 600;
        }

        [class^='toast-'].lg i,
        [class*=' toast-'].lg i {
            font-size: 30px;
        }

        .toast-top-right {
            right: 20px;
            top: -100px;
            margin-left: 20px;
        }

        .toast-top-left {
            left: 20px;
            top: -100px;
        }

        .toast-top {
            top: -100px;
            left: 50%;
            transform: translateX(-50%);
        }

        .toast-bottom-right {
            right: 20px;
            bottom: -100px;
        }

        .toast-bottom-left {
            left: 20px;
            bottom: -100px;
        }

        .toast-bottom {
            bottom: -100px;
            left: 50%;
            transform: translateX(-50%);
        }


        /* upload progress styles */
        .upload-progress {
            position: absolute;
            inset: 0;
            background-color: rgb(153, 220, 131);
            opacity: 0.9;
        }

        .upload-progress .progress-percent {
            position: absolute;
            inset: 0;
            z-index: 9;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
        }

        .upload-progress .progress {
            position: absolute;
            inset: 0;
            border-radius: 0;
            height: 100%;
        }

        .upload-progress .progress>* {
            border-radius: 0;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.planet.bz/font/iranyekan/font.css" />
    @vite(['resources/assets/js/jquery.js', 'resources/assets/js/app.js', 'resources/assets/js/app/vuejs/themes/default.js'])
</head>
@routes

<body id="app">
    @php
        $unique_id = create_unique_id();
    @endphp
    <!-- Header با دکمه برگشت، آپلود پس‌زمینه و نام قالب -->
    <div id="header">
        <div class="container content">
            <div class="left-controls">
                <input type="text" id="templateName" placeholder="نام قالب مدرک ...">
                <button class="square outline dropdown">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                        <path
                            d="M216.6 105.4c9.6-9.2 9.9-24.3 .8-33.9s-24.3-9.9-33.9-.8l-176 168C2.7 243.2 0 249.4 0 256s2.7 12.8 7.4 17.4l176 168c9.6 9.2 24.8 8.8 33.9-.8s8.8-24.8-.8-33.9L58.8 256 216.6 105.4zm142.9 0L517.2 256 359.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9z" />
                    </svg>
                    <ul class="menu">
                        <li class="heading">
                            <span>لیست متغیرها</span>
                            <small>برای کپی کردن کلیک کنید</small>
                        </li>
                        <li class="copy-item" data-copy="[fullname]">
                            <span>نام و نام خانوادگی</span>
                            <small class="ltr">[fullname]</small>
                        </li>
                        <li class="copy-item" data-copy="[username]">
                            <span>نام کاربری</span>
                            <small class="ltr">[username]</small>
                        </li>
                        <li class="copy-item" data-copy="[certification_level]">
                            <span>سطح مدرک</span>
                            <small class="ltr">[certification_level]</small>
                        </li>
                        <li class="copy-item" data-copy="[certification_grade]">
                            <span>درجه مدرک</span>
                            <small class="ltr">[certification_grade]</small>
                        </li>
                    </ul>
                </button>
            </div>
            <div class="right-controls">
                <div class="uploader-container">
                    <v-uploader icon-path="{{ Vite::asset('resources/assets/img/icons/svg/upload-image.svg') }}"
                        :simple-uploader="true" unique-id="{{ $unique_id }}" uploader-text="آپلود تصویر پس‌زمینه"
                        collection-name="image">
                    </v-uploader>
                    <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                </div>


                <button class="success" id="saveBtn">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 448 512"><!--! Font Awesome Pro 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2024 Fonticons, Inc. -->
                        <path
                            d="M48 96l0 320c0 8.8 7.2 16 16 16l320 0c8.8 0 16-7.2 16-16l0-245.5c0-4.2-1.7-8.3-4.7-11.3l33.9-33.9c12 12 18.7 28.3 18.7 45.3L448 416c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96C0 60.7 28.7 32 64 32l245.5 0c17 0 33.3 6.7 45.3 18.7l74.5 74.5-33.9 33.9L320.8 84.7c-.3-.3-.5-.5-.8-.8L320 184c0 13.3-10.7 24-24 24l-192 0c-13.3 0-24-10.7-24-24L80 80 64 80c-8.8 0-16 7.2-16 16zm80-16l0 80 144 0 0-80L128 80zm32 240a64 64 0 1 1 128 0 64 64 0 1 1 -128 0z" />
                    </svg>
                    <div class="text">ذخیره مدرک</div>
                </button>
                <div class="separator"></div>
                <button class="square outline border-transparent icon-lg" id="backBtn" onclick="history.back();">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 448 512"><!--! Font Awesome Pro 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2024 Fonticons, Inc. -->
                        <path
                            d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="container main-content">
        <!-- کنترل تغییر اندازه فونت -->
        <div id="fontControls">
            <label class="fw-700" for="fontSizeInput">اندازه فونت (px): </label>
            <input type="number" id="fontSizeInput" value="16">
            <span>برای المان انتخاب‌شده (با کلیک روی آن) اعمال می‌شود.</span>
        </div>

        <!-- container مدرک -->
        <div class="overfolow-scroll">
            <div id="certificate">
                <!-- بالا سمت چپ: تاریخ صدور و شماره گواهینامه (این المان editable است) -->
                <div id="topLeft" class="draggable" contenteditable="true" style="font-size:16px;">
                    تاریخ صدور: ۱۳۹۹/۰۱/۰۱<br>
                    شماره مدرک: ۱۲۳۴۵۶
                </div>
                <!-- وسط: متن گواهینامه (این المان editable است) -->
                <div id="centerText" class="draggable" contenteditable="true" style="font-size:16px;">
                    این مدرک به دانشجوی محترم<br>
                    [نام دانشجو]<br>
                    به عنوان فارغ‌التحصیل دوره [نام دوره] با سطح [سطح] اعطا می‌شود.
                </div>
                <!-- پایین سمت راست: کیو آر کد (غیر editable) -->
                <!-- <div id="bottomRight" class="draggable">
          <img src="qrcode.png" alt="QR Code" style="width:100px;height:100px;">
        </div> -->
            </div>
        </div>
    </div>
    <!-- dropdown -->
    <script>
        // ابتدا عنصر dropdown را انتخاب می‌کنیم
        const dropdown = document.querySelector('.dropdown');

        // تابعی برای افزودن یا حذف کلاس show
        function toggleDropdown() {
            dropdown.classList.toggle('show');
        }

        // تابعی برای حذف کلاس show زمانی که کاربر در خارج از dropdown کلیک می‌کند
        function closeDropdown(event) {
            if (!dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        }

        // به رویداد کلیک برای dropdown گوش می‌دهیم
        dropdown.addEventListener('click', toggleDropdown);

        // به رویداد کلیک برای کل سند گوش می‌دهیم
        document.addEventListener('click', closeDropdown);
    </script>
    <!-- copy to clipboard -->
    <script>
        // انتخاب تمام آیتم‌های با کلاس copy-item
        const copyItems = document.querySelectorAll('.copy-item');

        // تابع برای کپی کردن متن به کلیپبورد
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                console.log('کپی شد: ', text);
            }).catch(err => {
                console.error('خطا در کپی: ', err);
            });
        }

        // تابع برای نمایش نوتیفیکیشن
        function showNotification(message) {
            // ایجاد عنصر div برای نوتیفیکیشن
            const notification = document.createElement('div');
            notification.className = 'notif';
            notification.innerHTML = `<span class="title">${message}</span>`;

            // اضافه کردن نوتیفیکیشن به body
            document.body.appendChild(notification);

            // حذف نوتیفیکیشن بعد از 3 ثانیه
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // افزودن رویداد کلیک به هر آیتم
        copyItems.forEach(item => {
            item.addEventListener('click', function() {
                const textToCopy = this.getAttribute('data-copy'); // دریافت مقدار data-copy
                copyToClipboard(textToCopy); // کپی کردن مقدار به کلیپبورد

                // نمایش نوتیفیکیشن
                showNotification('با موفقیت کپی شد');
            });
        });
    </script>
    <!-- اضافه کردن کتابخانه Interact.js از CDN -->
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
    <script>
        let activeElement = null; // المان فعال جهت تغییر فونت

        // انتخاب المان draggable برای تغییر active شدن
        document.querySelectorAll('.draggable').forEach(el => {
            el.addEventListener('click', function(e) {
                // حذف کلاس active از سایر المان‌ها
                document.querySelectorAll('.draggable').forEach(el2 => el2.classList.remove('active'));
                activeElement = this;
                this.classList.add('active');
                // قرار دادن اندازه فونت فعلی در کنترل
                let currentSize = window.getComputedStyle(this).fontSize;
                document.getElementById('fontSizeInput').value = parseInt(currentSize);
                // جلوگیری از تداخل با قابلیت درگ
                e.stopPropagation();
            });
        });

        // تغییر اندازه فونت المان فعال با تغییر ورودی
        document.getElementById('fontSizeInput').addEventListener('input', function() {
            if (activeElement) {
                activeElement.style.fontSize = this.value + "px";
            }
        });

        // فعال‌سازی قابلیت draggable برای تمامی المان‌های دارای کلاس .draggable
        interact('.draggable').draggable({
            modifiers: [
                // محدود کردن حرکت در داخل container مدرک
                interact.modifiers.restrictRect({
                    restriction: 'parent',
                    endOnly: true
                })
            ],
            inertia: true,
            autoScroll: true,
            listeners: {
                move: dragMoveListener,
            }
        });

        // تابع برای به‌روزرسانی موقعیت المان در هنگام کشیدن (استفاده از transform)
        function dragMoveListener(event) {
            var target = event.target;
            var x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
            var y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;

            target.style.transform = 'translate(' + x + 'px, ' + y + 'px)';

            target.setAttribute('data-x', x);
            target.setAttribute('data-y', y);
        }

        window.addEventListener('uploaded', function(event) {
            // console.log('Uploaded event received!');
            // console.log('Form Data:', event.detail.formData);
            // console.log('Media:', event.detail.media.url);
            document.getElementById('certificate').style.backgroundImage = 'url(' + event.detail.media.url + ')';
        });
        // آپلود پس‌زمینه: وقتی کاربر دکمه آپلود را کلیک کند
        document.getElementById('uploadBtn').addEventListener('click', function() {
            document.getElementById('bgInput').click();
        });

        // وقتی فایل انتخاب شد، پس‌زمینه مدرک به‌روزرسانی می‌شود
        document.getElementById('bgInput').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('certificate').style.backgroundImage = 'url(' + e.target.result +
                        ')';
                };
                reader.readAsDataURL(file);
            }
        });

        // دکمه ذخیره: تولید و دانلود فایل HTML جدید با موقعیت‌های مطلق نهایی
        document.getElementById('saveBtn').addEventListener('click', function() {
            // ابتدا یک کپی از مدرک گرفته می‌شود
            const certificate = document.getElementById('certificate');
            const clone = certificate.cloneNode(true);

            // در کپی، برای هر المان draggable، موقعیت نهایی را محاسبه کرده و به صورت left/top اعمال می‌کنیم.
            const draggableOriginals = certificate.querySelectorAll('.draggable');
            draggableOriginals.forEach(origEl => {
                // دریافت موقعیت نهایی المان نسبت به container اصلی
                const origRect = origEl.getBoundingClientRect();
                const containerRect = certificate.getBoundingClientRect();
                const effectiveLeft = origRect.left - containerRect.left;
                const effectiveTop = origRect.top - containerRect.top;

                // در کپی، المان با همان id را پیدا می‌کنیم
                if (origEl.id) {
                    const cloneEl = clone.querySelector('#' + origEl.id);
                    // حذف transform و attributes مربوط به درگ
                    cloneEl.style.transform = '';
                    cloneEl.removeAttribute('data-x');
                    cloneEl.removeAttribute('data-y');
                    // تعیین موقعیت جدید به صورت مطلق
                    cloneEl.style.left = effectiveLeft + 'px';
                    cloneEl.style.top = effectiveTop + 'px';
                }
            });

            // به نام قالب وارد شده نیز توجه می‌کنیم (در صورت وارد بودن)
            const templateName = document.getElementById('templateName').value || 'certificate_template';

            // تولید قالب HTML کامل با استایل‌های داخلی
            const fullHTML = `
<!DOCTYPE html>
<html lang="fa">
<head>
  <meta charset="UTF-8">
  <title>مدرک ذخیره شده</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'رم تا اوما', Tahoma, sans-serif;
      direction: rtl;
      background-color: #f0f0f0;
    }
    #certificate {
      width: 1600px;
      height: 900px;
      position: relative;
      margin: 20px auto;
      border: 1px solid #ccc;
      background-image: ${document.getElementById('certificate').style.backgroundImage || "url('https://slidemodel.com/wp-content/uploads/FF0417-01-free-certificate-template-16x9-1.jpg')"};
      background-size: cover;
      background-position: center;
    }
    .draggable {
      position: absolute;
      padding: 10px;
      background: rgba(255, 255, 255, 0.7);
      border: 1px solid #333;
      user-select: none;
    }
  </style>
</head>
<body>
${clone.outerHTML}
</body>
</html>
      `;


            // console.log(templateName, fullHTML)
            // دانلود فایل HTML نهایی با نام قالب وارد شده
            // var blob = new Blob([fullHTML], { type: "text/html" });
            // var link = document.createElement("a");
            // link.href = URL.createObjectURL(blob);
            // link.download = templateName + ".html";
            // link.click();
        });

        // در کلیک روی صفحه (بدون انتخاب المان) حالت active پاک شود
        document.body.addEventListener('click', function(e) {
            if (e.target.closest('.draggable') === null) {
                document.querySelectorAll('.draggable').forEach(el => el.classList.remove('active'));
                activeElement = null;
            }
        });
    </script>
</body>

</html>
