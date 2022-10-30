<?php

namespace Services\User\AuthService;

use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Services\User\Exceptions\UserExistsException;

class Registration implements Authentication
{
    private User $userModel;
    private OTPCodeGenerator $otpCodeGenerator;

    public function __construct()
    {
        $this->userModel = new User();
        $this->otpCodeGenerator = new OTPCodeGenerator();
    }

    public function handle(AuthDTO $authDTO): User
    {
        if ($this->findUserByMobileOrEmail($authDTO)) {
            throw new UserExistsException();
        }

        $this->user = $this->userModel::create([
            'mobile' => $authDTO->getMobile(),
        ]);

        return $this->user;
    }

    public function extractRegisterDataFromRequest(Request $request): AuthDTO
    {
        $authDTO = new AuthDTO();
        $authDTO->email = $request->get('email');
        $authDTO->mobile = $request->get('mobile');
        $authDTO->fullName = $request->get('fullname');

        return $authDTO;
    }

    private function findUserByMobileOrEmail(AuthDTO $authDTO): bool
    {
        if (!empty($authDTO->getMobile())) {
            if ($this->userModel::findByMobile($authDTO->getMobile())) {
                return true;
            }
        }

        if (!empty($authDTO->getEmail())) {
            if ($this->userModel::findByEmail($authDTO->getEmail())) {
                return true;
            }
        }

        return false;
    }
}
