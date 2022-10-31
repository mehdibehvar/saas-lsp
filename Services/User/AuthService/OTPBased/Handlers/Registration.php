<?php

namespace Services\User\AuthService\OTPBased\Handlers;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Services\User\AuthService\Method;
use Services\User\Exceptions\UserExistsException;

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
        return $this->createUser($data);
    }

    private function createUser(array $data)
    {
        if ($this->checkUserExists($data)) {
            throw new UserExistsException();
        }

        return $this->userModel::create($data);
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
        return $this->userModel::where('mobile', $data['mobile'])
            ->orWhere('email', $data['email'])->count();
    }
}
