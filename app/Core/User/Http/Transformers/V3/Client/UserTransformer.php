<?php

namespace App\Core\User\Http\Transformers\V3\Client;

use App\Core\Attachment\Http\Transformers\V3\Client\AttachmentTransformer;
use App\Core\Bank\Http\Transformers\V3\Client\BankAccountTransformer;
use App\Core\BPMS\Http\Transformers\V3\Client\TaskTransformer;
use App\Core\Location\Http\Transformers\V3\Client\AddressTransformer;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use App\Core\Media\Http\Transformers\V3\Client\MediaTransformer;
use App\Core\User\Entities\User;
use League\Fractal\Resource\Item;
use App\Modules\Calendar\Http\Transformers\V3\Client\OccasionTransformer;
use App\Modules\CMS\Http\Transformers\V3\Client\PostTransformer;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\EmployeeTransformer;
use App\Modules\LMS\Assessment\Http\Transformers\V3\Client\AssessmentTransformer;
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

class UserTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'full_name',
        'avatar',
    ];

    protected array $blackListFields = [
        'permissions',
        'code',
        'funnel_status',
        'funnel_meta',
        'meta',
        'remember_token',
        'deleted_at',
        'created_at_fa',
        'password'
    ];

    protected array $fieldsTransformer = [
        'birth_date' => DateTimeTransformer::class,
        'last_payment_at' => DateTimeTransformer::class,
        'last_enrollment_at' => DateTimeTransformer::class,
        'last_login_at' => DateTimeTransformer::class,
        'payment_sum' => PriceTransformer::class,
        'payment_avg' => PriceTransformer::class,
    ];

    protected array $availableIncludes = [
        'employee',
        'assessments',
        'enrollments',
        'notes',
        'posts',
        'addresses',
        'occasions',
        'resume',
        'bankAccounts',
        'shopOrders',
        'conversations',
        'messages',
        'replies',
        'attachments',
        'media',
        'tasksToFollow',
        'tasks',
    ];

    protected array $defaultIncludes = [
        'enrollments',
    ];
    // ****  You can un-comment fields that want never present:
    //  protected array $hiddenFieldsInTransformMany = [
    // 	'id',
    // 	'slug',
    // 	'is_blocked',
    // 	'funnel_status',
    // 	'wallet_balance',
    // 	'payment_count',
    // 	'payment_sum',
    // 	'payment_avg',
    // ];

    /** You can un-comment fields that want never present:
    protected array $hiddenFieldsInTransformOne = [
        'id',
        'slug',
        'is_blocked',
        'funnel_status',
        'wallet_balance',
        'payment_count',
        'payment_sum',
        'payment_avg',
    ];*/

    //  You can un-comment fields that want never present:
    // protected array $blackListFields = [
    // 	'id',
    // 	'slug',
    // 	'is_blocked',
    // 	'funnel_status',
    // 	'wallet_balance',
    // 	'payment_count',
    // 	'payment_sum',
    // 	'payment_avg',
    // ];

    public function includeEmployee(User $user): Item
    {
        $employee = $user->employee;

        return $this->item($employee, new EmployeeTransformer($this->request), 'employee');
    }

    public function includeEnrollments(User $user): Collection
    {
        $enrollments = $user->enrollments;

        return $this->collection($enrollments, new EnrollmentTransformer($this->request), 'enrollments');
    }

    public function includeNotes(User $user): Collection
    {
        $notes = $user->notes;

        return $this->collection($notes, new NoteTransformer($this->request), 'notes');
    }

    public function includePosts(User $user): Collection
    {
        $posts = $user->posts;

        return $this->collection($posts, new PostTransformer($this->request), 'posts');
    }

    public function includeAddresses(User $user): Collection
    {
        $addresses = $user->addresses;

        return $this->collection($addresses, new AddressTransformer($this->request), 'addresses');
    }

    public function includeOccasions(User $user): Collection
    {
        $occasions = $user->occasions;

        return $this->collection($occasions, new OccasionTransformer($this->request), 'occasions');
    }

    public function includeResume(User $user): Item
    {
        $resume = $user->resume;

        return $this->item($resume, new ResumeTransformer($this->request), 'resume');
    }

    public function includeBankAccounts(User $user): Collection
    {
        $bankAccounts = $user->bankAccounts;

        return $this->collection($bankAccounts, new BankAccountTransformer($this->request), 'bankAccounts');
    }

    public function includeShopOrders(User $user): Collection
    {
        $shopOrders = $user->shopOrders;

        return $this->collection($shopOrders, new OrderTransformer($this->request), 'shopOrders');
    }

    public function includeConversations(User $user): Collection
    {
        $conversations = $user->conversations;

        return $this->collection($conversations, new ConversationTransformer($this->request), 'conversations');
    }

    public function includeMessages(User $user): Collection
    {
        $messages = $user->messages;

        return $this->collection($messages, new MessageTransformer($this->request), 'messages');
    }

    public function includeUserSettings(User $user): Collection
    {
        $userSettings = $user->userSettings;

        return $this->collection($userSettings, new UserSettingTransformer($this->request), 'userSettings');
    }

    public function includeReplies(User $user): Collection
    {
        $replies = $user->replies;

        return $this->collection($replies, new ReplyTransformer($this->request), 'replies');
    }

    public function includeAttachments(User $user): Collection
    {
        $attachments = $user->attachments;

        return $this->collection($attachments, new AttachmentTransformer($this->request), 'attachments');
    }

    public function includeMedia(User $user): Collection
    {
        $media = $user->media;

        return $this->collection($media, new MediaTransformer($this->request), 'media');
    }

    public function includeTasksToFollow(User $user): Collection
    {
        $tasksToFollow = $user->tasksToFollow;

        return $this->collection($tasksToFollow, new TaskTransformer($this->request), 'tasksToFollow');
    }

    public function includeTasks(User $user): Collection
    {
        $tasks = $user->tasks;

        return $this->collection($tasks, new TaskTransformer($this->request), 'tasks');
    }

    public function addFullName(User $user): ?string
    {
        return $user->full_name;
    }

    public function addAvatar(User $user): array|Collection
    {
        $image = $user->getFirstMedia(MediaCollectionEnum::AVATAR->value);
        if (!$image) {
            return [];
        }

        $imageTransformer = resolve(ImageTransformer::class);
        return $imageTransformer->transform($image);
    }
}
