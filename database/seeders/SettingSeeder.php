<?php

namespace Database\Seeders;

use App\Core\Platform\Entities\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Core
        // Core - User
        Setting::query()->firstOrCreate(['key' => 'default_user_role'], [
            'module' => 'core',
            'sub_module' => 'user',
            'title' => 'نقش کاربری پیشفرض',
            'type' => 'select',
            'payload' => '',
            'key' => 'default_user_role',
            'value' => 'cms_reader',
            'options' => '{"model":"roles"}',
            'description' => '',
            'meta' => '{"is_multiple":0}',
            'hidden' => '1'
        ]);

//        Setting::query()->firstOrCreate(['key' => 'user_login_fields'], [
//            'module' => 'core',
//            'sub_module' => 'user',
//            'title' => 'فیلدهای لاگین',
//            'type' => 'select',
//            'payload' => '',
//            "key" => "user_login_fields",
//            "value" => "['username','email','mobile']",
//            "options" => '{ "email": "ایمیل", "mobile": "شماره موبایل", "username": "نام کاربری" }',
//            "description" => "کاربران با این فیلدها قابلیت لاگین در سایت را دارند",
//            'meta' => '{"is_multiple":1}',
//            "hidden" => "1"
//        ]);

        Setting::query()->firstOrCreate(['key' => 'social_auth_info'], [
            "module" => "core",
            "sub_module" => "user",
            "title" => "اطلاعات لاگین با شبکه های اجتماعی",
            "type" => "json",
            "payload" => "",
            "key" => "social_auth_info",
            "value" => "",
            "options" => "",
            "description" => '{"google":{"secret_key" : "","public_key":"","callback":""}, "github": "[]" }',
            "meta" => "[]",
            "hidden" => "1",
        ]);

        Setting::query()->firstOrCreate(['key' => 'is_registration_active'], [
            "module" => "core",
            "sub_module" => "user",
            "title" => "امکان عضویت کاربر",
            "type" => "radio",
            "payload" => "",
            "key" => "is_registration_active",
            "value" => "yes",
            "options" => '{ "1": "فعال باشد", "0" : "غیر فعال باشد" }',
            "description" => "می توانید امکان عضویت در سایت را غیر فعال کنید.",
            "meta" => "[]",
            "hidden" => "0"
        ]);

        Setting::query()->firstOrCreate(['key' => 'max_simultaneous_logins'], [
            "module" => "core",
            "sub_module" => "user",
            "title" => "حداکثر تعداد لاگین همزمان",
            "type" => "number",
            "payload" => "",
            "key" => "max_simultaneous_logins",
            "value" => "3",
            "options" => "",
            "description" => "می توانید تعداد لاگین کاربر با دستگاه های مختلف را محدود کنید",
            "meta" => "[]",
            "hidden" => "0"
        ]);

        Setting::query()->firstOrCreate(['key' => 'must_verified_fields'], [
            "module" => "core",
            "sub_module" => "user",
            "title" => "فیلدهایی که باید اعتبارسنجی شوند",
            "type" => "select",
            "payload" => "",
            "key" => "must_verified_fields",
            "value" => "['email','mobile']",
            "options" => '{ "email": "ایمیل", "mobile": "شماره موبایل"}',
            "description" => "می توانید از درست بودن ایمیل یا موبایل کاربر مطمئن شوید",
            'meta' => '{"is_multiple":0}',
            "hidden" => "1"
        ]);

        Setting::query()->firstOrCreate(['key' => 'related_contents_update_frequency'], [
            "module" => "core",
            "sub_module" => "relatedentity",
            "title" => "نرخ آپدیت محتوای مرتبط",
            "type" => "number",
            "payload" => "",
            "key" => "related_contents_update_frequency",
            "value" => "1",
            "options" => '',
            "description" => "نرخ آپدیت محتوای مرتبط",
            'meta' => '[]',
            "hidden" => "0"
        ]);
    }
}
