<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Modules\HR\Shared\Entities\Employee;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Http\Request;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Auth::viaRequest('token_based', function (Request $request) {

            return current_user();
            /*            $currentUser = Cache::get('current_user');
                        if (isset($_COOKIE['token']) and !is_null($currentUser)) {
                            return Cache::get('current_user');
                        } elseif (isset($_COOKIE['token']) and is_null($currentUser)) {
                            Cache::forever('current_user', $currentUser);
                            Cache::forever('is_employee', Employee::where('user_id', $currentUser->id)->count());

                            return PersonalAccessToken::findToken($_COOKIE['token'])?->tokenable;
                        } else {
                            return null;
                        }*/
        });
    }
}
