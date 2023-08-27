<?php

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use App\Core\General\Services\Authentication\Strategies\Authenticator;
use App\Core\General\Services\Authentication\AuthenticationService;
use App\Core\General\Services\Authentication\Enums\AuthType;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\User\Validators\AuthenticationMethodValidator;
use App\Core\User\Validators\RegisterValidator;
use App\Core\User\Validators\ResetPasswordValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class AuthenticationController extends Controller
{
    public function __construct(private readonly AuthenticationService $authenticationService)
    {
    }

    public function register(Request $request)
    {
        $validator = RegisterValidator::fromRequest($request->all());
        if ($validator->hasErrors() or $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $data = $validator->only([
                                         'name', 'national_code', 'username', 'display_name',
                                         'email', 'mobile', 'password',
                                     ]);
            $authenticator = Authenticator::data($data);
            $authenticator->register();
            /* @var User $user */
            $user = $authenticator->user();
            $user->assignDefaultPosition();
            $token = $user->createToken(config('sanctum.token_name'));
            if ($request->is('api/*')) {
                return JsonResponse::success('شما با موفقیت ثبت نام شدید.', ['token' => $token->plainTextToken]);
            }
            Auth::loginUsingId($user->id, true);
            setcookie(AuthBasic::AuthTokenCookieName, $token->plainTextToken, AuthBasic::authTokenCookieExpirationTime(), '/', get_cookie_domain(), App::isProduction());
        } catch (UserApplicationException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('شما با موفقیت ثبت نام شدید.', ['backUrl' => url('')]);
    }

    /**
     *
     * @OA\Post(
     *     path="/api/v1/auth/login",
     *     tags={"Authentication"},
     *     summary="Login an existing user",
     *     description="Register a new user with the given authentication method.",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"auth_method"},
     *                 @OA\Property(property="auth_method", type="string", example="OtpBased"),
     *                 @OA\Property(property="input", type="string", example="09121231234|test@gmail.com"),
     *                 @OA\Property(property="password", type="string", example="It's neccessey when the auth_method is PasswordBased"),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User loggedin successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User registered successfully."),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request: Invalid authentication method.",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid authentication method.")
     *         )
     *     )
     * )
     *
     */
    public function login(Request $request)
    {
        try {
            $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
            if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
                return JsonResponse::unprocessableEntity($authMethodValidator->errorsForApi()[0]);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->login($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }

    public function passwordResetForm()
    {
        /* @var User $user */
        $user = UserService::user();
        if (! $user->canResetPassword()) {
            return WebResponse::redirect('dashboard');
        }

        return view('pages.auth.password-reset-form');
    }

    public function doReset(Request $request)
    {
        /* @var User $user */
        $user = UserService::user();
        if (! $user->canResetPassword()) {
            return JsonResponse::unprocessableEntity('شما دسترسی لازم را ندارید.');
        }

        $validator = ResetPasswordValidator::fromRequest($request->all());
        if ($validator->hasErrors() || $validator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        try {
            $user->password = Hash::make($validator->get('password'));
            $user->disallowToPasswordReset()->save();
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('رمزعبور بروزرسانی شد');
    }

    /**
     *
     * @OA\Get(
     *      path="api/v1/auth/logout",
     *      tags={"Authentication"},
     *      summary="Logout user",
     *      description="Logout user",
     *      security={{ "bearerAuth": {} }},
     *      @OA\SecurityScheme(
     *          type="http",
     *          scheme="bearer",
     *          bearerFormat="JWT"
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized",
     *      )
     * )
     */
    public function logout(Request $request)
    {
        try {
            if ($request->is('api/*')) {
                Auth::user()->tokens()?->delete();
            } else {
                Auth::logout();
            }
            setcookie(AuthBasic::AuthTokenCookieName, '', time() - 3600, '/', get_cookie_domain(), App::isProduction());

            return JsonResponse::success('خارج شدید', ['success' => true]);
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }

    public function verifyForm()
    {
        /* @var User $user */
        $user = UserService::user();
        $verificationFields = get_verification_fields();
        if (
            (! in_array('email', $verificationFields) || $user->emailVerified()) &&
            (! in_array('mobile', $verificationFields) || $user->mobileVerified())
        ) {
            return WebResponse::redirect('dashboard');
        }

        return WebResponse::view('pages.auth.verify', compact('user'));
    }

    /**
     * Register a new user.
     *
     * @OA\Post(
     *     path="/api/v1/auth/verify/otp",
     *     tags={"Authentication"},
     *     summary="Verify otp",
     *     description="Verify otp",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"auth_method"},
     *                 @OA\Property(property="auth_method", type="string", example="OtpBased"),
     *                 @OA\Property(property="input", type="string", example="09121231234|test@gmail.com"),
     *                 @OA\Property(property="otp", type="string", example="123456"),
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User loggedin successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User registered successfully."),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Bad Request: Invalid authentication method.",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid authentication method.")
     *         )
     *     )
     * )
     *
     */
    public function verifyOTP(Request $request)
    {
        try {
            $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
            if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
                return JsonResponse::json($authMethodValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->verify($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }

    public function mobileUpdate(Request $request)
    {
        /* @var User $user */
        $user = UserService::user();
        $request->validate(
            [
                'input' => [
                    'required',
                    'regex:/^((\+98|0)?9\d{9})|((\+)?\d{10,12})/',
                    'unique:users,mobile,'.$user->id,
                ],
            ],
            [
                'input.required' => 'شماره موبایل الزامی است.',
                'input.regex' => 'شماره موبایل نادرست است.',
                'input.unique' => 'شماره موبایل قبلا استفاده شده است.',
            ]
        );
        $user->mobile = $request->get('input');
        $user->unVerifyMobile()->save();

        return JsonResponse::success('شماره موبایل موفقیت ذخیره شد.');
    }

    public function emailUpdate(Request $request)
    {
        /* @var User $user */
        $user = UserService::user();
        $request->validate(
            ['input' => 'required|email|unique:users,email,'.$user->id],
            [
                'input.required' => 'ایمیل الزامی است.',
                'input.email' => 'ایمیل نادرست است.',
                'input.unique' => 'ایمیل قبلا استفاده شده است.',
            ]
        );
        $user->email = $request->get('input');
        $user->unVerifyEmail()->save();

        return JsonResponse::success('ایمیل موفقیت ذخیره شد.');
    }

    /**
     *
     * @OA\Get(
     *      path="api/v1/auth/send/otp",
     *      tags={"Authentication"},
     *      summary="Send otp to user",
     *      description="Send otp to user",
     *      @OA\Parameter(
     *         name="input",
     *         in="query",
     *         description="The email or mobile of user",
     *         required=true,
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *      @OA\Response(
     *          response=200,
     *          description="",
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="",
     *      )
     * )
     */
    public function sendOTP(Request $request)
    {
        try {
            $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
            if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
                return JsonResponse::json($authMethodValidator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->send($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }

    /**
     *
     * @OA\Get(
     *      path="api/v1/auth/methods",
     *      tags={"Authentication"},
     *      summary="Get all authentication methods",
     *      description="Get all authentication methods",
     *      @OA\Response(
     *          response=200,
     *          description="",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="success",
     *                 type="boolean",
     *                 example=true
     *             ),
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example=""
     *             ),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="string",
     *                     example="OtpBased"
     *                 ),
     *             )
     *         )
     *      ),
     * )
     */
    public function getAuthMethod(Request $request)
    {
        return JsonResponse::success('', AuthType::cases());
    }

    public function redirect(Request $request)
    {
        return Socialite::driver($request->get('driver'))->redirect();
    }

    public function githubCallback(Request $request)
    {
        $githubUser = Socialite::driver('github')->user();
        $response = $this->handleSocialCallback($request, $githubUser);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function googleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')->user();
        $response = $this->handleSocialCallback($request, $googleUser);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    public function linkedinCallback(Request $request)
    {
        $linkedinUser = Socialite::driver('linkedin')->user();
        $response = $this->handleSocialCallback($request, $linkedinUser);

        return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
    }

    private function handleSocialCallback(Request $request, \Laravel\Socialite\Contracts\User $user): Response
    {
        $this->authenticationService->setAuthType(AuthType::SocialBased);

        $request->request->add([
                                   'email' => $user->getEmail(),
                                   'name' => $user->getName(),
                               ]);

        try {
            $response = $this->authenticationService->register($request);
        } catch (UserApplicationException $exception) {
            $response = $this->authenticationService->login($request);
        }

        return $response;
    }
}
