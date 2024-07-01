<?php

namespace App\Core\User\Http\Controllers\API;

use App\Core\General\Utilities\StringUtility;
use App\Core\Notify\Enums\NotificationChannel;
use App\Core\User\Criteria\UserUniqueAuthKey;
use App\Core\User\Entities\User;
use App\Core\User\Http\Transformers\V3\Client\AuthTransformer;
use App\Core\User\Http\Transformers\V3\Client\UserTransformer;
use App\Core\User\Repositories\UserRepository;
use App\Core\User\Services\Auth\AuthService;
use App\Core\User\Services\Auth\AuthSetting;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use App\Core\User\Services\Auth\Types\AuthType;
use App\Core\User\Services\Auth\Validators\ChangePasswordRequest;
use App\Core\User\Services\Auth\Validators\CodeRequest;
use App\Core\User\Services\Auth\Validators\LoginRequest;
use App\Core\User\Services\Auth\Validators\OnboardingRequest;
use App\Core\User\Services\Auth\Validators\RegisterRequest;
use App\Core\User\Services\Auth\Validators\ResetPasswordRequest;
use App\Http\Controllers\BaseController;
use App\Modules\HR\Shared\DTOs\EmployeeDTO;
use App\Modules\HR\Shared\Entities\Employee;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Enums\EmployeeContractType;
use App\Modules\HR\Shared\Enums\EmployeeStatus;
use App\Modules\HR\Shared\Services\EmployeeService;
use ElfSundae\Laravel\Hashid\Facades\Hashid;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BaseAuthAPIController extends BaseController
{
    public function __construct()
    {
        parent::__construct(resolve(UserRepository::class), resolve(AuthTransformer::class));
    }

    public function authSetting()
    {
        $setting = AuthSetting::getInstance();

        return $this->response->success($setting->settings);
    }

    public function sendToken(CodeRequest $request)
    {
        $this->repository->pushCriteria(resolve(UserUniqueAuthKey::class, ['uniqueKey' => $request->get('unique_key')]));

        $notifType = NotificationChannel::INAPP;
        $msg       = 'کد به اپلیکیشن ارسال شد.';

        if (is_valid_email($request->get('unique_key'))) {
            $notifType   = NotificationChannel::EMAIL;
            $msg         = 'کد یکبارمصرف به شماره ایمیل شما ارسال شد.';
        } else if (is_valid_mobile($request->get('unique_key'))) {
            $notifType    = NotificationChannel::SMS;
            $msg          = 'کد یکبارمصرف به موبایل شما ارسال شد.';
        }

        $authService = new AuthService(
            $request->get('unique_key')
        );

        $notif = $authService->sendCode($notifType, Auth::user() ?? null);

        return $this->response->success(
            [
                'send'       => $notifType->value,
                //TODO: after refactor OTPSender should remove uniquid
                'track_code' => Hashid::driver('hashids')->encode($notif->id ?? uniqid()),
            ],
            $msg
        );
    }

    /**
     * login or register user
     *
     * @param Request $request
     *
     */
    public function auth(LoginRequest $request)
    {
        $type        = AuthUtilities::authTypeFromRequest($request);
        $authService = new AuthService($request->get('unique_key'), $type);

        $authed = $authService->auth(
            $request->get('password')
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function login(LoginRequest $request)
    {
        $type        = AuthUtilities::authTypeFromRequest($request);
        $authService = new AuthService($request->get('unique_key'), $type);

        $authed = $authService->login(
            $request->get('password')
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function logout(Request $request)
    {
        $authService = new AuthService('', AuthType::OTP); // type is not important!
        $result      = $authService->logout($request->get('authorization'));

        if ($result) {
            return $this->response->success([], 'خدانگهدارتان');
        }

        return $this->response->failed('کاربری برای خروج وجود ندارد!', Response::HTTP_NOT_MODIFIED);
    }

    public function register(RegisterRequest $request)
    {
        $type        = AuthUtilities::authTypeFromRequest($request);
        $authService = new AuthService($request->get('unique_key'), $type);

        $user   = User::new ($request->all());
        $authed = $authService->register(
            $user,
            $request->get('password')
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $authService = new AuthService($request->get('unique_key'), AuthType::OTP);

        $authed = $authService->changePassword(
            Auth::guard(AuthConfig::$authGuard)->user(),
            $request->get('password'),
            $request->get('new_password'),
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $authService = new AuthService($request->get('unique_key'), AuthType::OTP);

        $this->repository->pushCriteria(resolve(UserUniqueAuthKey::class, ['uniqueKey' => $request->get('unique_key')]));

        $authed = $authService->resetPassword(
            $this->repository->first(),
            number_to_en($request->get('code')),
            $request->get('password'),
            $request->get('repeat_password'),
        );

        if (!$authed->success) {
            return $this->response->unprocessableEntity(
                $authed->message
            );
        }

        return $this->response->success(
            $this->transformer->transformOne($authed)->toArray(),
            $authed->message
        );
    }

    public function onboarding(OnboardingRequest $request)
    {
        $user   = Auth::user();
        $authSetting = (AuthSetting::getInstance())->settings;

        $needEnConversion = [
            'national_code',
            'birth_date'
        ];
        foreach ($authSetting->registrationFields as $field) {
            $name = $field->name;

            $data = $request->get($name) ?? $user->$name;
            if($name == 'password' && null !== $data) {
                $user->password = Hash::make($data);
            }
            else if($name == 'mobile' && null !== $data) {
                $user->mobile = StringUtility::transformMobile($data);
            } else {
                $user->$name = (in_array($name, $needEnConversion) && null !== $data ? number_to_en($data) : $data);
            }
        }

        $user->save();

        if(!$user->employee()->exists()) {
            //TODO: this module must not lock to Employee! AND HR
            $defaultPosition = Position::query()
                ->where('name_en', 'user') //TODO: hardcode position name!
                ->first()
            ;

            Employee::query()
                ->firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'full_name'     => $user->real_name ?? $user->display_name ?? 'نامشخص',
                        'user_id'       => $user->id,
                        'salary'        => 0,
                        'contract_type' => EmployeeContractType::FullTime->value,
                        'status'        => EmployeeStatus::Hired->value,
                        'position_id'   => $defaultPosition->id,
                    ]
                );

            $employeeDto = (new EmployeeDTO())
                ->setFullName($user->display_name ?? 'نامشخص')
                ->setMobile($user->mobile ?? 'نامشخص')
                ->setPositionId($defaultPosition->id)
                ->setStatus(EmployeeStatus::Hired->value)
                ->setStartsAt(now());

            $employeeService = new EmployeeService($user, $employeeDto);
            $employeeService->assignPermissions($defaultPosition?->roles ?? []);
        }

        return $this->response->success(
            (new UserTransformer($request))->transformOne($user)->toArray(),
            'اطلاعات شما با موفقیت ثبت شد.'
        );
    }

    public function checkExists(Request $request)
    {
        $key = $request->get('unique_key');
        $key = strip_tags(html_anti_xss(trim($key)));

        $this->repository->pushCriteria(new UserUniqueAuthKey($key));
        $exists = $this->repository->first() !== null;

        return $this->response->success(
            $this->transformer->transformOne(['exists' => $exists])->toArray()
        );
    }
}
