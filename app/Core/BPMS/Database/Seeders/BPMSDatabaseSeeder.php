<?php

namespace App\Core\BPMS\Database\Seeders;

ini_set('memory_limit', '-1');

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowState;
use App\Core\BPMS\Enums\WorkflowStatePosition;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\User\Database\Seeders\SevenGuysSeeder;
use App\Modules\HR\Shared\Entities\Position;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class BPMSDatabaseSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('fa_IR');
        $owner_id = SevenGuysSeeder::getOwner()->id;
        $positions = Position::query()->limit(10)->pluck('name_en')->toArray();

        /* @var Workflow $leaveRequest */
        $leaveRequest = Workflow::query()->firstOrCreate(
            ['name_en' => 'leave request'],
            [
                'created_by' => $owner_id,
                'name_fa' => 'درخواست مرخصی',
                'max_duration' => 1440,
                'type' => WorkflowType::Request->value,
                'workflow_managers' => (array)Arr::random($positions, rand(1, 3)),
                'allowed_initiators' => $allowedPositions = (array)Arr::random($positions, rand(1, 3)),
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $leaveRequest->id, 'name_en' => 'initial request'],
            [
                'name_fa' => 'درخواست اولیه',
                'position' => WorkflowStatePosition::Start->value,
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
                'position' => WorkflowStatePosition::Middle->value,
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
                'position' => WorkflowStatePosition::FinalSuccess->value,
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
                'position' => WorkflowStatePosition::FinalFailed->value,
                'allowed_owners' => $allowedPositions,
                'order' => 3,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(241, 188, 188)'],
            ]
        );

        /* @var Workflow $sale */
        $sale = Workflow::query()->firstOrCreate(
            ['name_en' => 'sale'],
            [
                'created_by' => $owner_id,
                'name_fa' => 'فروش',
                'max_duration' => 4320,
                'type' => WorkflowType::Sale->value,
                'workflow_managers' => (array)Arr::random($positions, rand(1, 3)),
                'allowed_initiators' => $allowedPositions = (array)Arr::random($positions, rand(1, 3)),
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'clue'],
            [
                'name_fa' => 'سرنخ',
                'position' => WorkflowStatePosition::Start->value,
                'allowed_owners' => $allowedPositions,
                'order' => 1,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(233, 233, 233)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'under negotiation'],
            [
                'name_fa' => 'درحال مذاکره',
                'position' => WorkflowStatePosition::Middle->value,
                'allowed_owners' => $allowedPositions,
                'order' => 2,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(205,224,238)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'send an offer'],
            [
                'name_fa' => 'ارسال آفر',
                'position' => WorkflowStatePosition::Middle->value,
                'allowed_owners' => $allowedPositions,
                'order' => 3,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(226,238,205)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'successful'],
            [
                'name_fa' => 'موفق',
                'position' => WorkflowStatePosition::FinalSuccess->value,
                'allowed_owners' => $allowedPositions,
                'order' => 4,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(205,238,222)'],
            ]
        );

        WorkflowState::query()->firstOrCreate(
            ['workflow_id' => $sale->id, 'name_en' => 'unsuccessful'],
            [
                'name_fa' => 'ناموفق',
                'position' => WorkflowStatePosition::FinalFailed->value,
                'allowed_owners' => $allowedPositions,
                'order' => 5,
                'is_active' => 1,
                'payload' => ['color' => 'rgb(241, 188, 188)'],
            ]
        );
    }
}
