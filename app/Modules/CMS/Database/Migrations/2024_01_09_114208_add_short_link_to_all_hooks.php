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

use App\Modules\CMS\Entities\Hook;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('core_shortlinks', static function (Blueprint $table): void {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexesFound = $sm->listTableIndexes('core_shortlinks');
            if(!array_key_exists('core_shortlinks_short_url_index', $indexesFound))
            {
                $table->index('short_url');
            }
        });

        Schema::table('cms_hooks', function (Blueprint $table): void {
            $hookInputs           = config('cms.hook-landing-fields');
            Hook::query()->chunkById(100, function ($hooks) use ($hookInputs): void {
                foreach ($hooks as $hook) {
                    $hook->update([
                        'fields' => [
                            'inputs' => [
                                'full_name' => [
                                    'label'  => $hookInputs['full_name']['label'],
                                    'type'   => 'text',
                                    'name'   => 'full_name',
                                    'active' => true,
                                    'class'  =>  '',
                                ],
                                'mobile' => [
                                    'label'  => $hookInputs['mobile']['label'],
                                    'type'   => 'text',
                                    'name'   => 'mobile',
                                    'active' => true,
                                    'class'  => 'ltr',
                                ],
                                'email' => [
                                    'label'  => $hookInputs['email']['label'],
                                    'type'   => 'text',
                                    'name'   => 'email',
                                    'active' => true,
                                    'class'  => 'ltr',
                                ],
                            ],
                            'conditions' => [
                                'required_login'     => true,
                                'hook_download_type' => 'sendable',
                            ],
                        ]
                    ]);
                }
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cms_hooks', static function (Blueprint $table): void {
        });
    }
};
