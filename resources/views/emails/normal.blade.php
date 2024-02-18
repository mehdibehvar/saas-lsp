<!DOCTYPE HTML
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" dir="rtl"
      lang="{{ config('app.locale') }}"
      xmlns:o="urn:schemas-microsoft-com:office:office">

<head>

    <!--[if gte mso 9]>
    <xml>
        <o:OfficeDocumentSettings>
            <o:AllowPNG/>
            <o:PixelsPerInch>96</o:PixelsPerInch>
        </o:OfficeDocumentSettings>
    </xml>
    <![endif]-->

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <!--[if !mso]><!-->
    <meta http-equiv="X-UA-Compatible" content="IE=edge"><!--<![endif]-->

    <!-- Your title goes here -->
    <title>Newsletter</title>
    <!-- End title -->

    <!-- Start stylesheet -->
    <style type="text/css">
        @font-face {
            font-family: Vazir;
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir.eot');
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir.eot?#iefix') format('embedded-opentype'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir.woff2') format('woff2'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir.woff') format('woff'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir.ttf') format('truetype');
            font-weight: normal;
        }

        @font-face {
            font-family: Vazir;
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Bold.eot');
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Bold.eot?#iefix') format('embedded-opentype'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Bold.woff2') format('woff2'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Bold.woff') format('woff'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Bold.ttf') format('truetype');
            font-weight: bold;
        }

        @font-face {
            font-family: Vazir;
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Thin.eot');
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Thin.eot?#iefix') format('embedded-opentype'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Thin.woff2') format('woff2'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Thin.woff') format('woff'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Thin.ttf') format('truetype');
            font-weight: 100;
        }

        @font-face {
            font-family: Vazir;
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Light.eot');
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Light.eot?#iefix') format('embedded-opentype'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Light.woff2') format('woff2'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Light.woff') format('woff'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Light.ttf') format('truetype');
            font-weight: 300;
        }

        @font-face {
            font-family: Vazir;
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Medium.eot');
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Medium.eot?#iefix') format('embedded-opentype'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Medium.woff2') format('woff2'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Medium.woff') format('woff'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Medium.ttf') format('truetype');
            font-weight: 500;
        }

        @font-face {
            font-family: Vazir;
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Black.eot');
            src: url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Black.eot?#iefix') format('embedded-opentype'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Black.woff2') format('woff2'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Black.woff') format('woff'),
            url('https://cdn.rawgit.com/rastikerdar/vazir-font/v21.2.0/dist/Vazir-Black.ttf') format('truetype');
            font-weight: 900;
        }

        * {
            font-family: Vazir !important;
            direction: rtl;
            text-align: right;
        }

        p {
            font-family: Vazir;
            text-align: right;
        }

        .content p {
            text-align: right !important;
        }

        article,
        article * {
            font-family: Vazir;
            text-align: right;
        }

        span,
        span * {
            font-family: Vazir !important;
            text-align: right;
        }

        tspan,
        tspan * {
            font-family: Vazir;
        }

        a,
        a[href],
        a:hover,
        a:link,
        a:visited {
            /* This is the link colour */
            text-decoration: none !important;
            color: #0000EE;
            text-align: right;
        }

        .link {
            text-decoration: underline !important;
        }

        p,
        p:visited {
            /* Fallback paragraph style */
            font-size: 15px;
            line-height: 24px;
            font-family: Vazir, 'Helvetica', Arial, sans-serif;
            font-weight: 300;
            text-decoration: none;
            color: #000000;
        }

        h1 {
            /* Fallback heading style */
            font-size: 22px;
            line-height: 24px;
            font-family: Vazir, 'Helvetica', Arial, sans-serif;
            font-weight: normal;
            text-decoration: none;
            color: #000000;
        }

        .ExternalClass p,
        .ExternalClass span,
        .ExternalClass font,
        .ExternalClass td {
            line-height: 100%;
        }

        .ExternalClass {
            width: 100%;
        }
    </style>
    <!-- End stylesheet -->

</head>

<!-- You can change background colour here -->

<body
    style="text-align: center; margin: 0; padding-top: 10px; padding-bottom: 10px; padding-left: 0; padding-right: 0; -webkit-text-size-adjust: 100%;background-color: #f2f4f6; color: #000000"
    align="center">

<!-- Fallback force center content -->
<div style="text-align: center !important;">

    <!-- Email not displaying correctly -->
    <table align="center" style="text-align: center; vertical-align: middle; width: 600px; max-width: 600px;"
           width="600">
        <tbody>
        <tr>
            <td style="width: 596px; vertical-align: middle;" width="596">

                <p
                    style="font-size: 11px; line-height: 20px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: 400; text-decoration: none; color: #000000;">
                    ایمیل رو به درستی نمیبینید؟
                    <a class="link" style="text-decoration: underline;" target="none">
                        <u>
                            اینجا کلیک کنید
                        </u>
                    </a>
                </p>

            </td>
        </tr>
        </tbody>
    </table>
    <!-- Email not displaying correctly -->

    <!-- Start container for logo -->
    @if(!empty($logo = setting('logo_url')))
        <table align="center" width="600"
               style="vertical-align: top; width: 600px; max-width: 600px; background-color: #ffffff;">
            <tbody>
            <tr>
                <td style="width: 596px;vertical-align: top;padding: 15px 0;text-align:center" width="596">

                    <!-- Your logo is here -->
                    <img style="max-width: 190px;padding:0 30px;max-height: 85px;text-align: center;color: #ffffff;"
                         alt="{{ setting('site_title') }}" src="{{ $logo }}" align="center">

                </td>
            </tr>
            </tbody>
        </table>
    @endif
    <!-- End container for logo -->

    <!-- Hero image -->
    @if(!empty($banner = setting('email_theme_banner')))
        <img style="width: 600px; max-width: 600px; max-height: 350px; text-align: center;"
             alt="Hero image" src="{{ $banner }}" align="center" width="600">
    @endif
    <!-- Hero image -->

    <!-- Start single column section -->
    <table align="center"
           style="text-align: right; vertical-align: top; width: 600px; max-width: 600px; background-color: #ffffff;"
           width="600">
        <tbody>
        <tr>
            <td style="text-align:right;width: 596px; vertical-align: top; padding-left: 30px; padding-right: 30px; padding-top: 30px; padding-bottom: 40px;"
                width="596">

                <h1
                    style="text-align:right;font-size: 20px; line-height: 24px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: 600; text-decoration: none; color: #000000;">
                    @if(isset($mainTitle))
                        {{ $mainTitle }}
                    @else
                        {{ setting('site_title') }}
                    @endif
                </h1>

                <div class="content">
                    @foreach($introLines as $line)
                        {!! $line !!}
                    @endforeach
                </div>

                @if(!empty($onlineSupportAddress = setting('online_support_address')))
                    <p
                        style="text-align:right;font-size: 15px; line-height: 24px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: 400; text-decoration: none; color: #919293;">
                        اگر مشکلی هست می‌تونید از طریق <a target="_blank"
                                                          style="text-decoration: underline; color: #000000;"
                                                          href="{{ $onlineSupportAddress }}"><u>پشتیبانی آنلاین</u>
                            با ما در ارتباط باشید</a>
                    </p>
                @endif

                {{-- Action Button --}}
                @isset($actionText)
                        <?php
                        $color = match ($level) {
                            'success', 'error' => $level,
                            default => 'primary',
                        };
                        ?>
                    <x-mail::button :url="$actionUrl" :color="$color">
                        {{ $actionText }}
                    </x-mail::button>
                @endisset

                <div class="content">
                    @foreach ($outroLines as $line)
                        {!! $line !!}
                    @endforeach
                </div>

            </td>
        </tr>
        </tbody>
    </table>
    <!-- End single column section -->

    <!-- Start footer -->
    <table align="center"
           style="text-align: center; vertical-align: top; width: 600px; max-width: 600px; background-color: {{ setting('primary_color', '#2978a0') }};"
           width="600">
        <tbody>
        <tr>
            <td style="width: 596px; vertical-align: top; padding-left: 30px; padding-right: 30px; padding-top: 30px; padding-bottom: 30px;"
                width="596">

                <!-- Your inverted logo is here -->
                {{-- <img style="max-width: 180px; max-height: 85px; text-align: center; color: #ffffff;"
                    alt="Logo" src="{{ setting('logo_icon_url') }}" align="center"> --}}

                @if(!empty($locationAddress = setting('location_address')))
                    <p
                        style="font-size: 13px; line-height: 24px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: 400; text-decoration: none; color: #ffffff;">
                        {{ $locationAddress }}
                    </p>
                @endif

                @if(!empty($clientUrl = setting('client_url')))
                    <p
                        style="text-align:center !important;margin-bottom: 0; font-size: 13px; line-height: 24px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: 400; text-decoration: none; color: #ffffff;">
                        <a target="_blank" style="text-decoration: underline; color: #ffffff;"
                           href="{{ $clientUrl }}">
                            {{ basename($clientUrl) }}
                        </a>
                    </p>
                @endif

            </td>
        </tr>
        </tbody>
    </table>
    <!-- End footer -->

    <!-- Start unsubscribe section -->
    <table align="center" style="text-align: center; vertical-align: top; width: 600px; max-width: 600px;"
           width="600">
        <tbody>
        <tr>
            <td style="width: 596px; vertical-align: top; padding: 30px;text-align:center"
                width="596">

                <p
                    style="direction: ltr !important;text-align:center;font-size: 12px; line-height: 12px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: normal; text-decoration: none; color: #000000;">
                    Not wanting to receive these emails?
                </p>

                <p
                    style="direction:ltr !important;text-align:center;font-size: 12px; line-height: 12px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: normal; text-decoration: none; color: #000000;">
                    You can <a style="text-decoration: underline; color: #000000;"
                               href="insert-unsubscribe-link-here"><u>unsubscribe here</u></a>
                </p>

                <p
                    style="text-align:center;font-size: 12px; line-height: 12px; font-family: Vazir, 'Helvetica', Arial, sans-serif; font-weight: normal; text-decoration: none; color: #919293; margin-top: 30px;">
                    ساخته شده با عشق و دانش در
                <hr/>
                <a style="text-align:center;text-decoration: none; color: #919293;"
                   href="{{ setting('client_url') }}">
                    <u>{{setting('brand_name_en')}}</u>
                    <u>{{setting('brand_name_fa')}}</u>
                </a>
                </p>
            </td>
        </tr>
        </tbody>
    </table>
    <!-- End unsubscribe section -->

</div>

</body>

</html>
