<?php

namespace App\Core\Notify\Services;

use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\FollowupType;
use App\Core\Comment\Entities\Comment;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use App\Modules\CMS\Entities\Post;
use App\Modules\Gamification\Badge\Entities\Badge;
use App\Modules\Gamification\Unit\Entities\UserUnit;
use App\Modules\HLMS\Entities\Course;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Events\EnrolledProduct;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Cart;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Survey\Entities\Survey;
use Illuminate\Support\Str;
use Random\RandomException;

class ParameterResolver
{
    /**
     * @throws RandomException
     */
    public function resolve(string $paramType, ?string $paramName = null)
    {
        return match ($paramType) {
            User::class => User::query()->find(145565),
            Enrollment::class => Enrollment::query()->first(),
            Product::class => Product::query()->first(),
            Cart::class => Cart::query()->first(),
            CartItem::class => CartItem::query()->find(14757),
            Payment::class => Payment::query()->first(),
            Course::class => Course::factory()->create(),
            Topic::class => Topic::factory()->create(),
            Reply::class => Reply::factory()->create(),
            Hook::class => Hook::factory()->create(),
            Badge::class => Badge::factory()->create(),
            UserUnit::class => UserUnit::query()->first(),
            Survey::class => Survey::query()->first(),
            Task::class => Task::factory()->create(),
            Workflow::class => Workflow::factory()->create(),
            WorkflowState::class => WorkflowState::factory()->create(),
            Comment::class => Comment::factory()->create(),
            Term::class => Term::factory()->create(),
            Campaign::class => Campaign::factory()->create(),
            Post::class, BaseModelContract::class => Post::query()->first(),
            HookDownload::class => HookDownload::query()->first(),
            FollowupType::class, Followup::class => Followup::factory()->create(),
            EnrolledProduct::class => EnrolledProduct::factory()->create(),
            'int', 'array','string','bool' => $this->resolveParam($paramType,$paramName),
            default => null,
        };
    }

    /**
     * @throws RandomException
     */
    public function resolveParam(string $paramType, ?string $paramName = null)
    {
        $specificMethod = 'resolve' . ucfirst($paramName);

        if (method_exists($this, $specificMethod)) {
            return $this->$specificMethod();
        }

        return $this->resolveByType($paramType);
    }

    /**
     * @throws RandomException
     */
    protected function resolveByType(string $paramType): array|bool|int|string
    {
        return match ($paramType) {
            'int' => random_int(1, 100),
            'array' => collect(range(1, 5))->map(fn() => Str::random(8))->toArray(),
            'string' => Str::random(8),
            'bool' => (bool)random_int(0, 1),
        };
    }

    protected function resolveWorkflowId(): int
    {
        return Workflow::query()->inRandomOrder()->value('id') ?? 1;
    }

    protected function resolveOwnerIds(): array
    {
        return User::query()->inRandomOrder()->take(3)->pluck('id')->toArray();
    }
}
