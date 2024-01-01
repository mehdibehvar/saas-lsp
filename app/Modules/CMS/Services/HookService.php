<?php

namespace App\Modules\CMS\Services;

use App\Core\User\Facades\UserService;
use App\Modules\CMS\DTOs\HookDTO;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Events\Hooks\HookCreated;
use App\Modules\CMS\Events\Hooks\HookUpdated;

class HookService
{
    public function __construct(
        private HookDTO $hookDTO)
    {

    }

    public function generate()
    {

        event(new HookCreated($hook, UserService::user()));
    }


    private function createHook(): Hook
    {

    }

    private function syncAttachments()
    {

    }

    private function syncTerms()
    {

    }
}
