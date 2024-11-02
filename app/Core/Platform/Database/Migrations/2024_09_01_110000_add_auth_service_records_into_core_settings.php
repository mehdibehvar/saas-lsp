<?php

use App\Core\Platform\Entities\Setting;
use App\Core\Platform\Enums\SettingType;
use App\Modules\HR\Shared\Entities\Position;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->getAuthSettings() as $setting) {
                !DB::table('core_settings')->where('key', $setting['key'])->exists() && DB::table('core_settings')->insert([
                    'key'     => $setting['key'],
                    'module'  => 'platform',
                    'hidden'  => true,
                    'type'    => $setting['type'],
                    'title'   => $setting['title'],
                    'value'   => $setting['value'],
                    'options' => json_encode($setting['options'] ?? null),
                ]);
            }

        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->getAuthSettings() as $setting) {
                DB::table('core_settings')->where('key', $setting['key'])->delete();
            }
        });
    }

    private function getAuthSettings(): array
    {
        return [
            [
                'key'     => 'default_position',
                'type'    => SettingType::Entity,
                'title'   => 'نقش کاربری پیشفرض',
                'payload' => [
                    'entity' => Position::class,
                    'method' => 'getForSelect',
                ],
                'value' => 'user',
            ],
            [
                'key'   => 'username_label',
                'type'  => SettingType::Text,
                'title' => 'لیبل نام کاربری',
                'value' => 'نام کاربری',
            ],
            [
                'key'     => 'password_difficulty',
                'type'    => SettingType::Select,
                'title'   => 'سختی رمز عبور',
                'options' => [
                    '^.{6,}'                                     => 'حداقل ۶ حرف',
                    '^.{8,}'                                     => 'حداقل ۸ حرف',
                    '^(?=.*[a-z|A-Z])(?=.*[0-9]).{8,}'           => 'حداقل ۸ حرف حاوی حروف و اعداد',
                    '^(?=.*[a-z|A-Z])(?=.*[0-9])(?=.*[\W]).{8,}' => 'حداقل ۸ حرف حاوی حروف، اعداد و کاراکترهای خاص',
                ],
                'value' => '^.{8,}',
            ],
            [
                'key'     => 'user_login_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلدهایی که کاربر می تواند با آن لاگین کند',
                'options' => config('platform.available_user_login_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_user_login_fields')),
            ],
            [
                'key'     => 'registration_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های فرم ثبت نام کاربر',
                'options' => config('platform.available_registration_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_registration_fields')),
            ],
            [
                'key'     => 'required_registration_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های اجباری فرم ثبت نام کاربر',
                'options' => config('platform.available_registration_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_required_registration_fields')),
            ],
            [
                'key'     => 'verification_fields',
                'type'    => SettingType::CheckBox,
                'title'   => 'فیلد های نیازمند اعتبار سنجی',
                'options' => config('platform.available_verification_fields'),
                'payload' => [
                    'is_multiple' => 1,
                ],
                'value' => json_encode(config('platform.default_verification_fields')),
            ],
            [
                'key'     => 'user_have_access_to_panel',
                'type'    => SettingType::Radio,
                'title'   => 'آیا کاربر عادی به پنل دسترسی داشته باشد؟',
                'options' => ['0' => 'خیر', '1' => 'بله'],
                'value' => "0",
            ],
            [
                'key'     => 'can_user_logged_in_with_password',
                'type'    => SettingType::Radio,
                'title'   => 'امکان ورود با رمز عبور',
                'options' => [
                    '0' => 'خیر',
                    '1' => 'بله',
                ],
                'value' => '1',
            ],
        ];
    }

};
