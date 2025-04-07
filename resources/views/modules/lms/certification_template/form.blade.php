<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ویرایشگر قالب مدرک</title>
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

        body {
            padding-top: 95px !important;
            background: #fffbf9fa !important;
        }

        .fw-700 {
            font-weight: 700;
        }

        .ltr {
            direction: ltr;
            text-align: left;
        }

        .overfolow-scroll {
            overflow-x: scroll;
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
            align-items: flex-start;
            gap: 5px;
        }

        #header .left-controls,
        #header .right-controls {
            display: flex;
            /* align-items: center; */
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
            width: 46px !important;
            padding: 5px 14px;
        }

        .dropdown:hover i {
            color: white !important;
        }

        .dropdown:hover {
            background: #6a7282 !important;
        }

        .dropdown:focus-visible {
            outline: black 2px solid !important;
        }

        .dropdown.show {
            background: #6a7282 !important;
        }

        .dropdown.show:focus-visible i {
            color: white !important;
        }

        @media (max-width: 550px) {
            .dropdown {
                width: 38px !important;
                padding: 5px 10px;
            }
        }

        .dropdown.show .dropdown-menu {
            display: flex;
        }

        .dropdown .dropdown-menu {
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

        @media (max-width: 550px) {
            .dropdown .dropdown-menu {
                right: -320%;
                width: 270px;
            }
        }

        .dropdown .dropdown-menu>* {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 15px;
            color: #000;
            transition: all ease-in-out .1s;
        }

        .dropdown .dropdown-menu>* span,
        .dropdown .dropdown-menu>* small {
            font-size: 15px;
            line-height: 26px;
        }

        .dropdown .dropdown-menu>* span {
            font-weight: 500;
        }

        .dropdown .dropdown-menu>* small {
            font-weight: 400;
        }

        .dropdown .dropdown-menu>* small {
            color: #99a1af;
        }

        .dropdown .dropdown-menu>.heading {
            flex-direction: column;
            padding-top: 20px;
            padding-bottom: 20px;
            text-align: center;
            justify-content: center;
        }

        .dropdown .dropdown-menu>.heading span {
            font-weight: 600;
            font-size: 20px;
        }

        .dropdown .dropdown-menu> :not(:last-child) {
            border-bottom: solid 1px #f6f3f4;
        }

        .dropdown .dropdown-menu>*:not(.heading):hover {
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
            transition: all ease-in-out .15s !important;
        }

        button:hover,
        button.show {
            background: #6a7282;
            border-color: #6a7282;
        }

        button.square,
        input.square {
            width: 46px;
            padding: 5px 14px;

        }

        @media (min-width: 700px) {

            button.square,
            input.square {
                width: auto;
                padding: 5px 10px;
            }
        }

        button.square svg {
            flex-shrink: 0 !important;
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
            /* margin: 0 5px; */
            max-height: 30px;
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
            display: flex;
            align-items: center;
            justify-content: center;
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
            transform: translate(0, 0);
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
            /* transform: translate(100%, 10px); */
            left: 10px;
            top: 10px;
        }

        #centerText {
            text-align: center;
            transform: translate(-50%, -50%);
            left: 50%;
            top: 60%;
        }

        #bottomRight {
            transform: translate(-50px, -50px);
            right: 0;
            bottom: 0;
            padding: 5px;
        }

        #bottomRight img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }


        @media (max-width: 900px) {
            #uploadBtn .text {
                display: none;
            }
        }

        @media (max-width: 700px) {
            #saveBtn .text {
                display: none;
            }
        }

        #saveBtn {
            background: var(--success) !important;
        }

        #saveBtn:hover,
        #saveBtn:focus {
            background: var(--success-70) !important;
            border-color: var(--success-70) !important;
            color: white !important;
        }

        #backBtn {
            border: none !important;
        }

        #backBtn {
            width: 46px;
            height: 46px;
        }

        #backBtn:hover {
            background: #6a7282 !important;
        }

        #backBtn:hover i {
            color: white !important
        }

        #backBtn i {
            color: #6a7282;
        }

        .btn-success.spinner-left:before {
            border-color: white !important;
            border-right-color: transparent !important;
        }

        @media (max-width: 700px) {
            #templateName {
                min-width: inherit;
            }
        }

        @media (max-width: 550px) {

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

            #backBtn {
                width: 38px;
                height: 38px;
            }
        }

        #templateName:focus {
            border-color: #364153 !important;
        }

        /* uploader styles */
        .uploader-container {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: center;
            position: relative;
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

        .uploader-container .upload-component .input-group {
            margin-top: 0 !important;
            border: none !important;


        }

        .uploader-container .upload-component .choose-file {
            display: flex;
            background: #364153 !important;
            color: white !important;
            border-color: #364153 !important;
            align-items: center;
            justify-content: center;
            height: 46px;
            padding: 5px 14px;
            gap: 12px;
            position: relative;
            z-index: 10;
            transition: all ease-in-out .15s !important;
        }

        .uploader-container .upload-component .choose-file:hover {
            background: #6a7282 !important;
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

        @media (max-width: 768px) {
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

        [class^='toast-'],
        [class*=' toast-'] {
            border: none !important;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.planet.bz/font/iranyekan/font.css" />
    @vite(['resources/assets/css/app.scss', 'resources/assets/js/jquery.js', 'resources/assets/js/app.js', 'resources/assets/js/app/vuejs/themes/default.js'])
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
</head>
@routes

<body id="app">
    @php
        $ct = $data['CertificationTemplateShowData']?->result ?? null;
        $unique_id = create_unique_id();
    @endphp
    <!-- Header با دکمه برگشت، آپلود پس‌زمینه و نام قالب -->
    <form id="header" class="fn-certification-template"
        action="{{ $ct ? safe_route('lms.product.api.admin.v3.certification-template.update', [$ct->id]) : safe_route('lms.product.api.admin.v3.certification-template.store') }}"
        method="{{ $ct ? 'put' : 'post' }}" data-jsc="ajax-form" data-after-success="redirect"
        data-redirect-route-name="lms.product.certification_template.list">
        <div class="container content ">
            <div class="left-controls">
                <div>
                    <div>
                        <input name="title" type="text" id="templateName" placeholder="نام قالب مدرک ..."
                            value="{{ $ct?->title }}">
                    </div>
                </div>
                <button type="button" class="outline dropdown">
                    <i class="icon si-code-r fs-19"></i>
                    <ul class="dropdown-menu">
                        <li class="heading">
                            <span>لیست متغیرها</span>
                            <small>برای کپی کردن کلیک کنید</small>
                        </li>
                        <li class="copy-item" data-jsc='copy' data-value="[fullname]">
                            <span>نام و نام خانوادگی</span>
                            <small class="ltr">[fullname]</small>
                        </li>
                        <li class="copy-item" data-jsc='copy' data-value="[username]">
                            <span>نام کاربری</span>
                            <small class="ltr">[username]</small>
                        </li>
                        <li class="copy-item" data-jsc='copy' data-value="[certification_level]">
                            <span>سطح مدرک</span>
                            <small class="ltr">[certification_level]</small>
                        </li>
                        <li class="copy-item" data-jsc='copy' data-value="[certification_grade]">
                            <span>درجه مدرک</span>
                            <small class="ltr">[certification_grade]</small>
                        </li>
                    </ul>
                </button>
            </div>
            <div class="right-controls">
                <div class="flex-column">
                    <div class="uploader-container">
                        @if ($ct)
                            <v-uploader image-target-element=".certificate-img" icon-path="{{ Vite::asset('resources/assets/img/icons/svg/upload-image.svg') }}"
                                :simple-uploader="true" entity-id="{{ $ct->id }}"
                                entity-type="lms_certification_templates" uploader-text="آپلود تصویر پس‌زمینه"
                                success-message="آپلود تصویر پس‌زمینه با موفقیت انجام شد" collection-name="image"
                                media-custom-rule="{{ 'lms_certification_templates,'.$ct->id }}" clear-media="1"></v-uploader>
                        @else
                            <v-uploader image-target-element=".certificate-img" icon-path="{{ Vite::asset('resources/assets/img/icons/svg/upload-image.svg') }}"
                                :simple-uploader="true" unique-id="{{ $unique_id }}"
                                uploader-text="آپلود تصویر پس‌زمینه"
                                media-custom-rule="lms_certification_templates"
                                success-message="آپلود تصویر پس‌زمینه با موفقیت انجام شد"
                                collection-name="image">
                            </v-uploader>
                        @endif

                    </div>
                    <div>
                        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                    </div>
                </div>
                <button class="btn-success flex-shrink-0 square" id="saveBtn">
                    <i class="icon si-diskette-r fs-21"></i>
                    <div class="text">ذخیره مدرک</div>
                </button>
                <div class="separator"></div>
                <button type="button" class="square outline border-transparent icon-lg" id="backBtn"
                    onclick="history.back();">
                    <i class="icon si-arrow-left-r fs-30"></i>
                </button>
            </div>
        </div>
        <input type="hidden" name="content" value="">
    </form>

    <div class="container main-content">
        <div id="fontControls">
            <label class="fw-700" for="fontSizeInput">اندازه فونت (px): </label>
            <input type="number" id="fontSizeInput" value="16">
            <span>برای المان انتخاب‌شده (با کلیک روی آن) اعمال می‌شود.</span>
        </div>
        <div class="overfolow-scroll">
            @if ($ct)
                {!! $ct->content->full !!}
            @else
                <div id="certificate" class="certificate-img xxxl gray">
                    <div id="topLeft" class="draggable" contenteditable="true" style="font-size:16px;">
                        تاریخ صدور: ۱۳۹۹/۰۱/۰۱<br>
                        شماره مدرک: ۱۲۳۴۵۶
                    </div>
                    <div id="centerText" class="draggable" contenteditable="true" style="font-size:16px;">
                        این مدرک به دانشجوی محترم<br>
                        [نام دانشجو]<br>
                        به عنوان فارغ‌التحصیل دوره [نام دوره] با سطح [سطح] اعطا می‌شود.
                    </div>
                    <div id="bottomRight" class="draggable">
                        <img src="{{ Vite::asset('resources/assets/img/lms/qrcode.png') }}" alt="QR Code" />
                    </div>
                </div>
            @endif
        </div>
    </div>

</body>

</html>
