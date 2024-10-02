<?php

declare(strict_types = 1);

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

namespace App\Core\User\Services;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Contracts\RichCollector;
use App\Core\General\Contracts\RichCollectorDTOs;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\Support\Entities\Topic;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserRichCollector extends RichCollector
{
    public function courses(Request $request, array $data): void
    {
        $enrollments = Enrollment::query()
            ->has('entity')
            ->where('user_id', Auth::id())
            ->whereNull('refunded_at')
            ->paginate($data['per_page'] ?? config('pagination.default_per_page'))
        ;

        $enrollments->where('entity_type', '=', 'lms_products')
            ->load([
                'entity' => static function ($query): void {
                    $query->withCount([
                        'items as published_items_count_without_chapters_and_headings' => static function ($query): void {
                            $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                                ->whereNotNull('published_at')
                            ;
                        },
                    ]);
                },
                'entity.publishedItems',
            ])
        ;

        UserEnrollmentsResource::collection($enrollments);

        $this->data['enrollments'] = $enrollments->toArray();
    }

    public function stats(Request $request): void
    {
        $stats = [
            'courses_count'    => Enrollment::where('user_id', Auth::id())->count(),
            'questions_count'  => Topic::where('creator_id', Auth::id())->count(),
            'comments_count'   => Comment::where('author_id', Auth::id())->count(),
            'days_with_7learn' => Carbon::parse(Auth::guard(AuthConfig::$authGuard)->user()->created_at)->diffInDays(Carbon::now()),
        ];

        $this->data['stats'] = $stats;
    }

    public function getDtoOfMethod(string $methodName, array $requestData): ?RichCollectorDTOs
    {
        return null;
    }
}
