<?php

namespace App\Modules\LMS\Http\Controllers\API\V1;

use App\Modules\LMS\Entities\UserItem\UserItem;
use App\Modules\LMS\Entities\Enrollment\ChapterEnrollment;
use App\Modules\LMS\Entities\Product\ProductItem;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use Illuminate\Http\Request;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Entities\Product\Product;
use App\Modules\LMS\Validators\Enrollment\EnrollFreelyValidator;

class EnrollmentController extends Controller
{
    public function updateActivation(Request $request, Enrollment $enrollment)
    {
        $description = $request->get('description');
        $shouldEnrollmentBecomeActive = (bool)$request->get('is_active');

        if ($shouldEnrollmentBecomeActive) {
            $enrollment->activate()->save();
        } else {
            $enrollment->deactivate($description)->save();
        }

        return JsonResponse::success('با موفقیت انجام شد');
    }

    public function enrollFreely(Request $request)
    {
        $enrollFreelyValidator = EnrollFreelyValidator::validateOrFail($request->all());

        $product = Product::find($enrollFreelyValidator->get('product_id'));
        $user = User::find($enrollFreelyValidator->get('user_id'));

        $enrollment = Enrollment::free($product, $user, true);
        $enrollment->description = "ثبت نام رایگان توسط " . UserService::user()->display_name . "<br>" . $enrollFreelyValidator->get('description');
        $enrollment->save();

        return JsonResponse::success('با موفقیت انجام شد');
    }

    public function enroll_gifts(Request $request): Response
    {
        authorize(['marketing_agent']);
        [$src_product_id, $dst_product_id, $check] = [$_POST['src_product_id'], $_POST['dst_product_id'], $_POST['check']];
        $target_product = Product::find($dst_product_id);

        if (!isset($_POST['src_product_id'], $_POST['dst_product_id']))
            return ResponseFactory::ajax("دوره مبدا و مقصد باید انتخاب شوند.", 403);

        if (!isset($_POST['check']))
            return ResponseFactory::ajax("تیک تایید ثبت نام هدیه را بزنید.", 403);

        $enrollments = Enrollment::where('product_id', $src_product_id)->whereNull('refunded_at')->get();

        $count = 0;
        foreach ($enrollments as $e) {
            if (Enrollment::exists($e->user_id, $target_product->id))
                continue;
            $gift = Enrollment::gift($target_product, $e->user, $e);
            $gift->save();
            $count++;
        }
        return ResponseFactory::ajax("دوره $target_product->title_short به $count نفر اهدا شد");
    }

    public function enroll_chapter_freely(Request $request): Response
    {
        authorize(['marketing_agent']);
        [$user_id, $chapter_ids] = [$_POST['user_id'][0], $_POST['chapter_ids']];

        if (!isset($user_id) || empty($chapter_ids ?? []))
            return ResponseFactory::ajax("کاربر و یا سرفصل های وارد شده معتبر نیست", 403);

        if (!isset($_POST['check']))
            return ResponseFactory::ajax("تیک تایید ثبت نام رایگان را بزنید.", 403);

        $i = 0;
        foreach ($chapter_ids as $chapter_id) {
            $chapter = ProductItem::find($chapter_id);
            if (is_null($chapter) || ChapterEnrollment::exists($user_id, $chapter_id))
                continue;
            $ce = ChapterEnrollment::free($user_id, $chapter_id);
            $ce->save();
            $i++;
        }

        return ResponseFactory::ajax("ثبت نام در $i سرفصل انجام شد.");
    }

    public function transferToAnotherUser(Request $request): Response
    {
        authorize(['marketing_agent']);
        $enrollment_id = $request->get('enrollment_id');
        $enrollment = Enrollment::where('id', $enrollment_id)->whereNull('refunded_at')->first();
        $email = $request->get('email');
        $check = $request->get('check');

        if (!$check)
            return ResponseFactory::ajax('تیک اطمینان انجام عملیات را نزده اید', 400);

        if (!$enrollment)
            return ResponseFactory::ajax('ثبت نامی معتبر و یا فعال نیست', 400);

        if (!Validation::is_valid_email($email))
            return ResponseFactory::ajax('ایمیل وارد شده نامعتبر است', 400);

        $newUser = User::where('user_email', $email)->whereRaw('LENGTH(user_email) > 5')->first();
        if (!$newUser)
            return ResponseFactory::ajax('کاربری با این ایمیل در سایت ثبت نام نکرده است', 400);

        if (Enrollment::exists($newUser->ID, $enrollment->product_id))
            return ResponseFactory::ajax("{$newUser->display_name} قبلا در دوره {$enrollment->product->title_short} ثبت نام شده است.", 400);

        #update user id in enrollments table
        $countE = Enrollment::where('id', $enrollment_id)->update(['user_id' => $newUser->ID]);

        #update user id in user_items table
        $countUI = UserItem::where('enrollment_id', $enrollment_id)->update(['user_id' => $newUser->ID]);

        #update user id in invoices table
        $countI = Invoice::where('enrollment_id', $enrollment_id)->update(['user_id' => $newUser->ID]);

        return ResponseFactory::ajax("$countE ثبت نامی، $countUI لاگ مشاهده جلسات و $countI فاکتور به $newUser->display_name انتقال یافت.");
    }

    public function addCertificate(Request $request): Response
    {
        authorize(['marketing_agent']);
        [$user_id, $fullname, $product_id, $grade, $exported_at] = [$_POST['user_id'][0], $_POST['fullname'], $_POST['product_id'][0], $_POST['grade'], $_POST['exported_at'] ?? ''];
        if (!isset($user_id) || mb_strlen($fullname) < 5)
            return ResponseFactory::ajax("کاربر و یا نام شناسنامه ای او وارد نشده است", 403);

        if (!isset($_POST['check']))
            return ResponseFactory::ajax("تیک تایید ثبت نام رایگان را بزنید.", 403);

        if (empty($exported_at) or !Validation::is_valid_date($exported_at)) {
            return ResponseFactory::ajax('تاریخ صدور اجباری میباشد', 403);
        }

        $hash = generateRandomString(10);
        $course_name = Product::find($product_id)->title_short;
        global $wpdb;
        $wpdb->insert("{$wpdb->prefix}certifications", [
            'user_id' => $user_id,
            'username' => $fullname,
            'course_name' => $course_name,
            'grade' => $grade ?? 'B',
            'hash' => $hash,
            'exported_at' => $exported_at,
            'description' => ''
        ]);
        $link = "https://7Learn.com/crt?h=$hash";

        $user = AuthService::user($user_id);
        MailService::queue($user->user_email, "گواهی نامه دوره $course_name", 'certification.issued',
            ['firstname' => $user->firstname, 'link' => $link, 'course_name' => $course_name]
        );

        return ResponseFactory::ajax("آدرس گواهی صادر شده:<br>$link");
    }
}
