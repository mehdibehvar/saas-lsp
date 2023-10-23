<?php

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Authentication\AuthService\Exceptions\AuthExceptions;
use App\Core\Authentication\Entities\TemporaryCode;
use App\Core\Authentication\Utilities\Verification;
use App\Core\Comment\Entities\Comment;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\Authentication\Strategies\Authenticator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Filters\UsersFilter;
use App\Core\User\Services\Avatar\Avatar;
use App\Core\User\Services\UserRichCollector;
use App\Core\User\Services\UserSlugService;
use App\Core\User\Validators\API\UpdateMobileNumberValidator;
use App\Core\User\Validators\API\UpdateUserValidator;
use App\Core\User\Validators\API\UploadProfileImageValidator;
use App\Core\User\Validators\API\UploadResumeValidator;
use App\Core\User\Validators\API\VerifyCodeForUpdatingMobileNumberValidator;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\Support\Entities\Topic;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use InvalidArgumentException;

class UserController extends Controller
{
    private UserRichCollector $userRichCollector;
    private UserSlugService $userSlugService;

    public function __construct()
    {
        $this->userRichCollector = new UserRichCollector();
        $this->userSlugService = new UserSlugService();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->userRichCollector->fromRequest($request)->result());
    }

    /**
     * @OA\Get(
     *     path="/api/v1/users",
     *     summary="List of users",
     *     tags={"User"},
     *          *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="s",
     *                     type=""
     *                 ),
     *                 example={"s": "1"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {"id", 1, "real_name", "amir", "email": "amir@gmail.com", "mobile": "09121112222"}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);

        $users = $apiDTO->filterInstance(new UsersFilter());

        if ($request->has('order_by')) {
            $users = $users->orderBy('id', $request->get('order_by'));
        }

        $users = $users->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDTO->getColumns());

        return JsonResponse::success('', ($users?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $with = json_decode($request->get('with') ?? '', true) ?? [];
        $usersFilter = new UsersFilter();
        $user = $usersFilter
            ->with($with)
            ->cloneQuery()
            ->where(function ($query) use ($id) {
                $query
                    ->orWhere('slug', $id)
                    ->orWhere('username', $id)
                    ->orWhere('id', $id);
            })
            ->first();

        return JsonResponse::success('', ($user?->toArray() ?? []));
    }

    public function me(Request $request, Avatar $avatar)
    {
        $user = $request->user();
        $user->avatar_url = $avatar->getOrSetAfterResponse($user);
        $user->cart_items_count = CartItem::query()
            ->whereHas('cart', function (Builder $query) use ($user) {
                $query->whereIn('status', [CartStatus::PENDING, CartStatus::DRAFT, CartStatus::FAILED])
                    ->where('user_id', '=', $user->id);
            })->count();

        return JsonResponse::success('', $user->toArray());
    }

    public function update(Request $request)
    {
        $updateUserValidator = UpdateUserValidator::fromRequest($request->all());
        if ($updateUserValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity($updateUserValidator->errorsForApi()[0]);
        }

        try {
            $user = UserService::user();
            $currentDisplayName = $user->display_name;
            $updatedUser = $user->update([
                'real_name' => $updateUserValidator->get('real_name'),
                'display_name' => $updateUserValidator->get('display_name'),
                'username' => $updateUserValidator->get('username'),
                'gender' => $updateUserValidator->get('gender'),
                'birth_date' => $updateUserValidator->get('birth_date'),
            ]);

            if(!$user->email && ($user->display_name != $currentDisplayName)){
                $user->update([
                    'slug' => $this->userSlugService->makeSlug($user),
                ]);
            }

            $user->updateDescription($updateUserValidator->get('description'))->save();

            if (!$updatedUser) {
                throw new InvalidArgumentException('لطفا دوباره تلاش کنید');
            }
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }


        return JsonResponse::success('اطلاعات کابر بروزرسانی شد');
    }

    public function getStats(Request $request)
    {
        $stats = [
            'courses_count' => Enrollment::query()->where('user_id', $request->user()->id)->count(),
            'questions_count' => Topic::query()->where('creator_id', $request->user()->id)->count(),
            'comments_count' => Comment::query()->where('author_id', $request->user()->id)->count(),
            'days_with_7learn' => Carbon::parse($request->user()->created_at)->diffInDays(Carbon::now()),
        ];

        return JsonResponse::success('', $stats);
    }

    public function uploadResumeBanner(Request $request)
    {
        $uploadResumeValidator = UploadResumeValidator::validateOrFail($request->all());

        try {

            if ($uploadResumeValidator->get('attachment_id')) {
                $attachment = Attachment::query()->find($uploadResumeValidator->get('attachment_id'));
                $fileData = json_decode($uploadResumeValidator->get('file'), true);
                $attachment = Attachment::createOrUpdate($fileData, $uploadResumeValidator->get('title'), $attachment);
            } else {
                $fileData = json_decode($uploadResumeValidator->get('file'), true);
                $attachment = Attachment::createOrUpdate($fileData, $uploadResumeValidator->get('title'));
                $request->user()->attachments()->save($attachment);
            }

            $request->user()->addResumeBanner($attachment)->save();

        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ذخیره شد');
    }

    public function uploadProfileImage(Request $request)
    {
        $uploadProfileImageValidator = UploadProfileImageValidator::validateOrFail($request->all());
        try {

            if ($uploadProfileImageValidator->get('attachment_id')) {
                $attachment = Attachment::query()->find($uploadProfileImageValidator->get('attachment_id'));
                $fileData = json_decode($uploadProfileImageValidator->get('file'), true);
                $attachment = Attachment::createOrUpdate($fileData, $uploadProfileImageValidator->get('title'), $attachment);
            } else {
                $fileData = json_decode($uploadProfileImageValidator->get('file'), true);
                $attachment = Attachment::createOrUpdate($fileData, $uploadProfileImageValidator->get('title'));
                $request->user()->attachments()->save($attachment);
            }

            $request->user()->addProfileImage($attachment)->save();

        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('ذخیره شد');
    }

    public function sendOtpForMobileNumber(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile'))
            ]);
        }
        $updateMobileNumberValidator = UpdateMobileNumberValidator::fromRequest($request->all());
        if ($updateMobileNumberValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity($updateMobileNumberValidator->errorsForApi()[0]);
        }

        try {
            $authenticator = Authenticator::data($updateMobileNumberValidator->all());
            $authenticator->setUser($request->user());
            $authenticator->sendOtpNotification($authenticator->setOtpForUser());
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('کد احراز هویت برای شما ارسال گردید');
    }

    public function verifyCodeForUpdatingMobileNumber(Request $request)
    {
        $validator = VerifyCodeForUpdatingMobileNumberValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            /* @var User $user */
            $user = UserService::user();
            $data = $validator->only(['input', 'otp']);
            try {
                TemporaryCode::verify($data);
                Verification::verifyUserInput($user, $data['input']);
                $user->update([
                    'mobile' => $data['input'],
                ]);

            } catch (AuthExceptions $e) {
                return JsonResponse::unprocessableEntity($e->getMessage());
            }

            return JsonResponse::success('تایید شد.');
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }
}
