<?php

namespace App\Core\Platform\Http\Resources\API\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppInitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $needUpdate = false;
        // TODO: use setting platform
        $lastVersion = config('app-init.flutter.latest_version');
        $appVersion = $request->header('LSPAPP-VERSION');
        if (!is_null($appVersion)) {
            $needUpdate = version_compare($appVersion, $lastVersion) === -1;
        }
        return [
            "version" => [
                "last_version" => $lastVersion,
                "need_update" => $needUpdate,
                "force_update" => config('app-init.flutter.force_update'),
                "landing_url" => "https://example.com",
                "cafe_bazar_url" => "https://cafebazar.ir",
                "google_play_url" => "https://play.google.com/store/apps",
                "app_store_url" => "https://apps.apple.com",
                "update_info" => [
                    "title" => "بروزرسانی",
                    "changes" => [
                        "اضافه شدن سبد خرید",
                        "بهبود عملکرد برنامه",
                        "اضافه شدن بخش عزیزان من",
                        "فیکس باگ های گزارش شده",
                    ],
                ]
            ],
            "intro" => [
                "message" => [
                    "show_message" => true,
                    "type" => "snack/pop-up",
                    "title" => "",
                    "image" => "",
                    "description" => "",
                    "ok_buttom" => [
                        "show" => true,
                        "title" => "",
                        "link" => "",
                        "on_tap" => ""
                    ],
                    "cancel_buttom" => [
                        "show" => true,
                        "title" => "",
                        "link" => "",
                        "on_tap" => ""
                    ]
                ]
            ],
            "routes" => [
                "versions" => [
                    "auth" => "v1",
                    "user" => "v1",
                    "calendar" => "v1",
                    "marketing" => "v1"
                ]
            ],
            "brand" => [
                "name" => "",
                "logo" => ""
            ],
            "login" => [
                "sms_otp" => true,
                "email_otp" => false,
                "socials" => [
                    "gmail" => true,
                    "yahoo" => false,
                    "instagram" => true
                ]
            ],
            "menus" => [
                "bottom_navigation_bar" => [
                    "status" => true,
                    "items" => [
                        [
                            "title" => "",
                            "icon" => "",
                            "first_color" => "",
                            "active_color" => "",
                            "on_tap" => "/home",
                            "box_decoration" => [
                                "description" => "all from=> https=>//api.flutter.dev/flutter/painting/BoxDecoration-class.html"
                            ]
                        ]
                    ]
                ],
                "drawer" => [
                    "status" => true,
                    "items" => [
                        [
                            "title" => "",
                            "icon" => "",
                            "first_color" => "",
                            "active_color" => "",
                            "on_tap" => "/home",
                            "box_decoration" => [
                                "description" => "all from=> https=>//api.flutter.dev/flutter/painting/BoxDecoration-class.html"
                            ]
                        ]
                    ]
                ]
            ],
            "colors" => [
                "primary" => "",
                "secondary" => "",
                "info" => "",
                "warning" => "",
                "errors" => "",
                "success" => "",
                "main_background" => ""
            ],
            "is_user_logged_in" => auth('sanctum')->check(),
            "sms_numbers" => [
                "0933333333333"
            ],
            "sentry" => [
                "active" => true,
                "sdn_url" => ""
            ],
            "cache" => [
                "status" => true
            ]
        ];
    }
}
