<?php

namespace App\Core\User\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Services\Authentication\AuthenticationService;
use App\Core\General\Services\Authentication\Enums\AuthType;
use App\Core\General\Services\Authentication\Exceptions\Business\UserApplicationException;
use App\Core\General\Services\Authentication\Utilities\Response;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\User\Validators\AuthenticationMethodValidator;
use App\Core\User\Validators\ResetPasswordValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class AuthenticationController extends Controller
{
    public function __construct(private readonly AuthenticationService $authenticationService)
    {
    }

    /**
     *
     * @OA\Post(
     *     path="/api/v1/auth/register",
     *     tags={"Authentication"},
     *     summary="Register a new user",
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
     *         description="User registered successfully.",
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
    public function register(Request $request)
    {
        try {
            $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
            if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
                return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->register($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }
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
                return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->login($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }
    }

    public function passwordResetForm()
    {
        /* @var User $user*/
        $user = UserService::user();
        if (!$user->canResetPassword()) {
            abort(403);
        }

        return view('pages.auth.password-reset-form');
    }

    public function doReset(Request $request)
    {
        /* @var User $user*/
        $user = UserService::user();
        if (!$user->canResetPassword()) {
            abort(403);
        }

        $validator = ResetPasswordValidator::fromRequest($request->all());
        if($validator->hasErrors() or $validator->hasCustomError()){
            return Response::send($validator->errorsForApi()[0], StatusCode::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $user->password = Hash::make($validator->get('password'));
            $user->disallowToPasswordReset();
            $user->save();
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

            if (isset($_COOKIE['token'])) {
                setcookie('token', '', time() - 3600, '/');
            }

            return JsonResponse::success('', ['success' => true]);
        } catch (Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }
    }

    public function verifyForm(Request $request)
    {
        $authMethodValidator = AuthenticationMethodValidator::fromRequest($request->all());
        if ($authMethodValidator->hasErrors() or $authMethodValidator->hasCustomError()) {
            return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
        }

        $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

        return WebResponse::view('pages.auth.verify');
    }

    /**
     * Register a new user.
     *
     * @OA\Post(
     *     path="/api/v1/auth/verify-otp",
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
                return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->verify($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }
    }

    /**
     *
     * @OA\Get(
     *      path="api/v1/auth/send-otp",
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
                return JsonResponse::json($authMethodValidator->errorsForApi()[0], 402);
            }

            $this->authenticationService->setAuthType($authMethodValidator->getAuthMethod());

            $response = $this->authenticationService->send($request);

            return JsonResponse::json($response->getMsg(), $response->getStatusCode(), $response->getData());
        } catch (Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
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
