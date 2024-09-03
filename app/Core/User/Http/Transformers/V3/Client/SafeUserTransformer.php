<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Bank\Http\Transformers\V3\Client\BankAccountTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Core\Location\Http\Transformers\V3\Client\AddressTransformer;
use App\Core\User\Entities\User;
use App\Modules\Calendar\Http\Transformers\V3\Client\OccasionTransformer;
use App\Modules\CMS\Http\Transformers\V3\Client\PostTransformer;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\EmployeeTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Client\EnrollmentTransformer;
use App\Modules\LMS\QC\Http\Transformers\V3\Client\NoteTransformer;
use App\Modules\Messenger\Conversation\Http\Transformers\V3\Client\ConversationTransformer;
use App\Modules\Messenger\Message\Http\Transformers\V3\Client\MessageTransformer;
use App\Modules\Shop\Http\Transformers\V3\Client\OrderTransformer;
use App\Modules\Support\Http\Transformers\V3\Client\ReplyTransformer;
use App\Transformers\BaseTransformer;
use App\Transformers\DateTimeTransformer;
use App\Transformers\PriceTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;

class SafeUserTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'full_name',
    ];

    protected array $blackListFields = [
        'email',
        'username',
        'national_code',
        'password',
        'mobile',
        'code',
        'real_name',
        'display_name',
        'is_blocked',
        'last_enrollment_at',
        'funnel_meta',
        'funnel_status',
        'user_answers',
        'persona_match',
        'wallet_balance',
        'city',
        'permissions',
        'activation_key',
        'meta',
        'payment_count',
        'payment_sum',
        'payment_avg',
        'last_payment_at',
        'last_login_at',
        'created_at_fa',
        'updated_at',
        'remember_token',
        'deleted_at',
        'mobile_verified',
        'email_verified',
    ];

    protected array $fieldsTransformer = [
        'birth_date'         => DateTimeTransformer::class,
        'last_login_at'      => DateTimeTransformer::class,
    ];

    protected array $availableIncludes = [
        'enrollments',
        'notes',
        'posts',
        'addresses',
        'occasions',
        'resume',
        'replies',
    ];

    protected array $defaultIncludes = [
    ];

    // ****  You can un-comment fields that want never present:
    //  protected array $hiddenFieldsInTransformMany = [
    //     'id',
    //     'slug',
    //     'is_blocked',
    //     'funnel_status',
    //     'wallet_balance',
    //     'payment_count',
    //     'payment_sum',
    //     'payment_avg',
    // ];

    // You can un-comment fields that want never present:
    // protected array $hiddenFieldsInTransformOne = [
    // 'id',
    // 'slug',
    // 'is_blocked',
    // 'funnel_status',
    // 'wallet_balance',
    // 'payment_count',
    // 'payment_sum',
    // 'payment_avg',
    // ];


    public function includeEnrollments(User $user): Collection
    {
        $enrollments = $user->enrollments;

        return $this->collection($enrollments, new EnrollmentTransformer($this->request), 'enrollments');
    }

    public function includePosts(User $user): Collection
    {
        $posts = $user->posts;

        return $this->collection($posts, new PostTransformer($this->request), 'posts');
    }

    public function includeResume(User $user): Item
    {
        $resume = $user->resume;

        return $this->item($resume, new ResumeTransformer($this->request), 'resume');
    }

    public function includeReplies(User $user): Collection
    {
        $replies = $user->replies;

        return $this->collection($replies, new ReplyTransformer($this->request), 'replies');
    }

    public function addFullName(User $user): ?string
    {
        return $user->full_name;
    }
}
