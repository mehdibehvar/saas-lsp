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

use App\Core\Notify\Services\EventNotifyConfig\View\EventNotifyConfigSettingsView;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('core_settings')
            ->updateOrInsert(
                [
                    'key' => 'receivable_notifications',
                ],
                [
                    'module' => 'accounting',
                    'type'   => SettingType::Json,
                    'hidden' => true,
                    'tab'    => json_encode([
                        'title' => 'تنظیمات اطلاع رسانی',
                        'slug'  => 'notifications',
                    ]),
                    'value' => json_encode($this->getDefaultValue()),
                ]
            )
        ;
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', 'receivable_notifications')
            ->delete()
        ;
    }

    private function getDefaultValue(): array
    {
        return [
            'customService' => [
                'className' => EventNotifyConfigSettingsView::class,
                'params'    => [
                    'after_create_proforma',
                    'after_approve_proforma',
                    'after_pay_installment',
                    'after_complete_installments',
                    'after_pay_cash_invoice',
                ],
            ],
        ];
    }
};
