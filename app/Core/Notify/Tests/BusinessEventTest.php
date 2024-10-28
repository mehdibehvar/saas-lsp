<?php

namespace App\Core\Notify\Tests;

use App\Core\Notify\Enums\NotificationRecipientStatus;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class BusinessEventTest extends TestCase
{

    use DatabaseTransactions;
    public function testBasic()
    {
        $user = User::query()->find(145565);
        $enrollment = Enrollment::query()->first();

        event(new EnrollmentRegistered(
            $enrollment,
            $user,
            '127.0.0.1',
            false
        ));

        $this->assertDatabaseHas('notify_notifications_recipients', [
            'user_id' => $user->id,
        ]);
    }

}
