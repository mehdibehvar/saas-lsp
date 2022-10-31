<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Services\User\AuthService\Method;
use Services\User\Exceptions\UserExistsException;

class Registration implements Method
{

    public function __construct(private Request $request)
    {
    }

    public function handle()
    {
//        $input = $request->has('mobile') ? 'mobile' : 'email';
//
//        $authDTO = new AuthDTO();
//        $authDTO->{$input} = $request->get($input);
//        $authDTO->password = $this->userService->generatePassword();
//        $user = $this->createUser($authDTO);
//
//        $otp = $this->userService->generateOTP();
//        $user->otp = $otp;
//        $user->otp_expires_at = Carbon::now()->addMinutes(2);
//        $user->save();
//
//        $this->handleOTPSender($otp, $input);
//
//        return ResponseFactory::json('کد احراز هویت برای شما ارسال گردید');
    }

    private function createUser()
    {
        if ($this->findUserByMobileOrEmail($authDTO)) {
            throw new UserExistsException();
        }

        $this->user = $this->userModel::create([
            'mobile' => $authDTO->getMobile(),
            'password' => $authDTO->getPassword(),
            'slug'=> 'test',
            'real_name' => 'test',
            'display_name' => 'test',
            'persona_ids' => '{}',
            'wallet_balance' => 0,
            'hash' => 'testtesttest',
            'status' => 0,
        ]);

        return $this->user;
    }
}
