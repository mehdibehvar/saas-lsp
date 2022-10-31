<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Services\User\AuthService\Method;
use Services\User\AuthService\Response;
use Services\User\Exceptions\UserExistsException;
use Symfony\Component\HttpFoundation\Response as StatusCode;

class Registration implements Method
{
    private User $userModel;

    public function __construct(private Request $request)
    {
        $this->userModel = new User();
    }

    public function handle()
    {
        $data = $this->validateData();
        $user = $this->createUser($data);

        return new Response('کد احراز هویت برای شما ارسال شد', StatusCode::HTTP_OK, ['data' => $user]);
    }

    private function createUser(array $data)
    {
        if ($this->checkUserExists($data)) {
            throw new UserExistsException();
        }

        return $this->userModel::create([
            'mobile' => $data['mobile'] ?? '28374632',
            'email' => $data['email'] ?? 'asdasd',
            'password' => '11111',
            'slug' => '11111',
            'hash' => '11111',
            'real_name' => '11111',
            'display_name' => '11111',
            'status' => 1,
            'persona_ids' => '{}',
            'wallet_balance' => 0,
        ]);
    }

    private function validateData(): array
    {
        return $this->request->validate([
            'mobile' => 'nullable|mobile',
            'email' => 'required_without:mobile|email',
        ]);
    }

    private function checkUserExists(array $data): bool
    {
        return $this->userModel::where('mobile', $data['mobile'] ?? '')
            ->orWhere('email', $data['email'] ?? '')->count();
    }
}
