<?php

declare(strict_types=1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\User\Http\Controllers\API\V1;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Http\Resources\UserMeResourceCollection;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use App\Core\User\Services\UserRichCollector;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Cart\Enums\CartStatus;
use App\Modules\SalesFlow\Cart\Enums\CartType;
use App\Modules\Support\Entities\Topic;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserInformationController extends Controller
{
    public function rich(Request $request)
    {
        $collector = new UserRichCollector();

        return JsonResponse::success(
            '',
            $collector->fromRequest($request)->result()
        );
    }

    public function getCurrentUserData()
    {
        /** @var User $user */
        $user = Auth::guard(AuthConfig::$authGuard)->user();
        $user->load(['employee.position']);

        $user->cart_items_count = CartItem::query()
            ->whereHas('cart', static function (Builder $query) use ($user): void {
                $query
                    ->where('hidden', '=', false)
                    ->where('type', CartType::CART)
                    ->whereIn('status', [CartStatus::PENDING, CartStatus::DRAFT])
                    ->where('user_id', '=', $user->id)
                ;
            })
            ->count()
        ;

        if (!empty($user->employee)) {
            $user->positions_name_en = $user->employee
                ->allPositions()
                ->pluck('name_en')
                ->toArray()
            ;
        }

        return JsonResponse::success(
            '',
            new UserMeResourceCollection($user)
        );
    }

    public function getStats(Request $request)
    {
        $stats = [
            'courses_count'    => Enrollment::query()
                ->has('entity')
                ->where('user_id', $request->user()->id)
                ->count(),
            'questions_count'  => Topic::query()
                ->where('creator_id', $request->user()->id)
                ->count(),
            'comments_count'   => Comment::query()
                ->where('author_id', $request->user()->id)
                ->count(),
            'days_with_7learn' => Carbon::parse($request->user()->created_at)
                ->diffInDays(Carbon::now()),
        ];

        return JsonResponse::success('', $stats);
    }
}
