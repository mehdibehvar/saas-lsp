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

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $whitelist = [
            'username_label',
            'user_login_fields',
            'registration_fields',
            'required_registration_fields',
            'verification_fields',
            'can_user_logged_in_with_password',
            'brand_name_fa',
            'brand_name_en',
            'site_title',
            'site_description',
            'social_links',
            'client_cache_driver',
            'client_cache_request_setting',
            'client_cache_request_cms',
            'client_cache_request_lms',
            'client_cache_request_hlms',
            'client_cache_request_shop',
            'client_cache_revalidation_time',
            'client_cache_active_for_logged_in_user',
            'client_static_cache_driver',
            'client_static_cache_index_page',
            'client_static_cache_blog_page',
            'client_static_cache_single_blog',
            'client_static_cache_single_product',
            'client_static_cache_single_course',
            'client_static_cache_single_topic',
            'client_static_cache_list_shop_products',
            'client_static_cache_list_topics',
            'client_static_cache_list_courses',
            'client_static_cache_list_communities',
            'client_static_cache_revalidation_time',
            'user_have_access_to_panel',
            '_env_video_streaming_api_key',
            '_env_google_recaptcha_v3_site_key',
            'google_recaptcha_v3_status',
            'client_robots_txt',
            'crm_has_email_field',
            'utm_log_cookie_lifetime',
            'hook_showable_redirection_time',
            'logo_url',
            'hook_landing_default_logo',
            '_env_uploader_base_url',
            'hook_send_again_button_disable_time',
            '_env_statics_base_url',
            'top_of_head_script',
            'bottom_of_head_script',
            'top_of_body_script',
            'bottom_of_body_script',
            'client_static_cache_minimal_landing',
            'client_auth_index',
            'promotion_banner_bypass_routes',
        ];
        DB::table('core_settings')->where('hidden', 1)->whereNotIn('key', $whitelist)->update([
            'is_private' => 1,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('core_settings')->where('hidden', 1)->update([
            'is_private' => 0,
        ]);
    }
};
