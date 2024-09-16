<?php

namespace App\Core\User\Http\Transformers\V3\Admin;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Http\Transformers\V3\Admin\MediaTransformer;
use App\Core\Media\Http\Transformers\V3\Client\ImageTransformer;
use App\Transformers\BaseTransformer;
use League\Fractal\Resource\Collection;
use League\Fractal\Resource\Item;
use App\Core\User\Entities\User;
use App\Modules\HR\Shared\Http\Transformers\V3\Admin\EmployeeTransformer;
use App\Modules\LMS\Product\Http\Transformers\V3\Admin\ProductTransformer;
use App\Modules\LMS\Enrollment\Http\Transformers\V3\Admin\EnrollmentTransformer;
use App\Modules\LMS\QC\Http\Transformers\V3\Admin\NoteTransformer;
use App\Modules\CMS\Http\Transformers\V3\Admin\PostTransformer;
use App\Core\Location\Http\Transformers\V3\Admin\AddressTransformer;
use App\Modules\Calendar\Http\Transformers\V3\Admin\OccasionTransformer;
use App\Core\Bank\Http\Transformers\V3\Admin\BankAccountTransformer;
use App\Modules\Messenger\Conversation\Http\Transformers\V3\Admin\ConversationTransformer;
use App\Modules\Messenger\Message\Http\Transformers\V3\Admin\MessageTransformer;
use App\Modules\Support\Http\Transformers\V3\Admin\ReplyTransformer;
use App\Core\Notify\Http\Transformers\V3\Admin\LaravelNotificationTransformer;
use App\Core\Attachment\Http\Transformers\V3\Admin\AttachmentTransformer;
use App\Core\BPMS\Http\Transformers\V3\Admin\TaskTransformer;
use App\Modules\LMS\Faculty\Http\Transformers\V3\Admin\ProductFacultyTransformer;
use App\Transformers\DateTimeTransformer;
use App\Transformers\PriceTransformer;

class UserTransformer extends BaseTransformer
{
    protected array $additionalFields = [
        'avatar_image_url',
    ];

    protected array $availableIncludes = [
		'employee',
		'products',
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
		'userSettings',
		'replies',
		'notifications',
		'attachments',
        'media',
		'tasksToFollow',
		'tasks',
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

    /** You can un-comment fields that want never present:
    protected array $blackListFields = [
		'id',
		'slug',
		'is_blocked',
		'funnel_status',
		'wallet_balance',
		'payment_count',
		'payment_sum',
		'payment_avg',
	];*/

    protected array $fieldsTransformer = [
        'birth_date' => DateTimeTransformer::class,
        'last_payment_at' => DateTimeTransformer::class,
        'last_enrollment_at' => DateTimeTransformer::class,
        'last_login_at' => DateTimeTransformer::class,
        'payment_sum' => PriceTransformer::class,
        'payment_avg' => PriceTransformer::class,
    ];

    public function includeFaculty(User $user): Item
    {
        $faculty = $user->faculty;

        return $this->item($faculty, new ProductFacultyTransformer($this->request), 'faculty');
    }

    public function includeEmployee(User $user): Item
    {
        $employee = $user->employee;

        return $this->item($employee, new EmployeeTransformer($this->request), 'employee');
    }

    public function includeProducts(User $user): Collection
    {
        $products = $user->products;

        return $this->collection($products, new ProductTransformer($this->request), 'products');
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

//    public function includeShopOrders(User $user): Collection
//    {
//        $shopOrders = $user->shopOrders;
//
//        return $this->collection($shopOrders, new OrderTransformer($this->request), 'shopOrders');
//    }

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

    public function includeNotifications(User $user): Collection
    {
        $notifications = $user->notifications;

        return $this->collection($notifications, new LaravelNotificationTransformer($this->request), 'notifications');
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


    public function addAvatarImageUrl(User $user): string
    {
        return $user->avatar_image_url;
    }

}
