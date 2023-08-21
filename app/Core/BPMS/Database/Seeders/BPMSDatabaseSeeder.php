<?php

namespace App\Core\BPMS\Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\StatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BPMSDatabaseSeeder extends Seeder
{
    public function run()
    {
        // Add crm_has_email_field to crm settings
        Setting::query()
            ->firstOrCreate([
                'module' => 'crm',
                'sub_module' => null,
                'key' => 'crm_has_email_field',
            ], [
                'type' => SettingType::Boolean->value,
                'title' => 'ایمیل در فورم ایجاد تسک باشد یا نه',
                'value' => 1,
                'options' => null,
                'description' => null,
            ]);

        $owner_id = SevenGuysSeeder::getOwner()->id;
        $positions = Position::query()->limit(10)->pluck('name_en')->toArray();

        /* @var Workflow $leaveRequest */
        $leaveRequest = Workflow::query()->firstOrCreate(
            ['name_en' => 'leave request'],
            [
                'created_by' => $owner_id,
                'name_fa' => 'درخواست مرخصی',
                'max_duration' => 14400,
                'type' => WorkflowType::Request->value,
                'workflow_manager' => SevenGuysSeeder::getRandomUserId(),
                'allowed_initiators' => $allowedPositions = (array)Arr::random($positions, rand(1, 3)),
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $leaveRequest->id, 'name_en' => 'initial request'],
            [
                'name_fa' => 'درخواست اولیه',
                'position' => StatePosition::Start->value,
                'allowed_owners' => $allowedPositions,
                'order' => 1,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(205,224,238)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $leaveRequest->id, 'name_en' => 'admin review'],
            [
                'name_fa' => 'بررسی مدیر',
                'position' => StatePosition::Middle->value,
                'allowed_owners' => $allowedPositions,
                'order' => 2,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(209,205,238)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $leaveRequest->id, 'name_en' => 'agreed'],
            [
                'name_fa' => 'موافقت شده',
                'position' => StatePosition::FinalSuccess->value,
                'allowed_owners' => $allowedPositions,
                'order' => 3,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(205,238,222)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $leaveRequest->id, 'name_en' => 'failed'],
            [
                'name_fa' => 'رد شده',
                'position' => StatePosition::FinalFailed->value,
                'allowed_owners' => $allowedPositions,
                'order' => 3,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(241, 188, 188)'],
            ]
        );

        WorkflowVariable::query()->firstOrCreate(['workflow_id' => $leaveRequest->id, 'name_en' => 'Leave date'], [
            'type' => WorkflowVariablesType::Datetime->value,
            'name_fa' => 'تاریخ مرخصی',
            'validation' => 'required|date',
        ]);

        WorkflowVariable::query()->firstOrCreate(['workflow_id' => $leaveRequest->id, 'name_en' => 'Duration of leave'], [
            'type' => WorkflowVariablesType::Integer->value,
            'name_fa' => 'مدت زمان مرخصی (ساعت)',
            'validation' => 'required|numeric',
            'description' => 'مدت زمان مرخصی بر حسب ساعت'
        ]);

        /* @var Workflow $sale */
        $sale = Workflow::query()->firstOrCreate(
            ['name_en' => 'sale'],
            [
                'created_by' => $owner_id,
                'name_fa' => 'فروش',
                'max_duration' => 9000,
                'type' => WorkflowType::Sale->value,
                'workflow_manager' => SevenGuysSeeder::getRandomUserId(),
                'allowed_initiators' => $allowedPositions = (array)Arr::random($positions, rand(1, 3)),
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'clue'],
            [
                'name_fa' => 'سرنخ',
                'position' => StatePosition::Start->value,
                'allowed_owners' => $allowedPositions,
                'order' => 1,
                'is_active' => 1,
                'max_duration' => 10800,
                'payload' => ['color' => 'rgb(233, 233, 233)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'under negotiation'],
            [
                'name_fa' => 'درحال مذاکره',
                'position' => StatePosition::Middle->value,
                'allowed_owners' => $allowedPositions,
                'order' => 2,
                'is_active' => 1,
                'max_duration' => 10800,
                'payload' => ['color' => 'rgb(205,224,238)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'send an offer'],
            [
                'name_fa' => 'ارسال آفر',
                'position' => StatePosition::Middle->value,
                'allowed_owners' => $allowedPositions,
                'order' => 3,
                'is_active' => 1,
                'max_duration' => 10800,
                'payload' => ['color' => 'rgb(226,238,205)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'successful'],
            [
                'name_fa' => 'موفق',
                'position' => StatePosition::FinalSuccess->value,
                'allowed_owners' => $allowedPositions,
                'order' => 4,
                'is_active' => 1,
                'max_duration' => 10800,
                'payload' => ['color' => 'rgb(205,238,222)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'unsuccessful'],
            [
                'name_fa' => 'ناموفق',
                'position' => StatePosition::FinalFailed->value,
                'allowed_owners' => $allowedPositions,
                'order' => 5,
                'is_active' => 1,
                'max_duration' => 10800,
                'payload' => ['color' => 'rgb(241, 188, 188)'],
            ]
        );

        WorkflowVariable::query()->firstOrCreate(['workflow_id' => $sale->id, 'name_en' => 'Instagram account ID'], [
            'type' => WorkflowVariablesType::Integer->value,
            'name_fa' => 'آی دی اکانت اینستاگرام',
            'validation' => 'required|numeric',
        ]);

        WorkflowVariable::query()->firstOrCreate(['workflow_id' => $sale->id, 'name_en' => 'User goal'], [
            'type' => WorkflowVariablesType::Select->value,
            'name_fa' => 'هدف کاربر',
            'validation' => 'required|string|in:',
            'payload' => ['choices' => ['fun' => 'سرگرمی', 'job' => 'کسب درآمد']]
        ]);
    }
}
