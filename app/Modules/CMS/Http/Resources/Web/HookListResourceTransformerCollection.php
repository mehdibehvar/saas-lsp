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

namespace App\Modules\CMS\Http\Resources\Web;

use App\Core\General\Utilities\PercentageCalculation;
use App\Core\General\Utilities\UrlParser;
use App\Http\Resources\BaseResourceTransformer;
use App\Modules\CMS\Enums\HookStatsConversionRateColor;
use App\Transformers\DateTimeTransformer;

class HookListResourceTransformerCollection extends BaseResourceTransformer
{
    public function transform(): array
    {
        $hook                = $this->resource->toArray();
        $hook['short_links'] = null;
        $conversionRate      = (0 !== $this->resource->lead_count)
            ? (string) PercentageCalculation::part($this->resource->lead_count)->whole($this->resource->views)->calculate()
            : '0';
        $data = [
            'status' => [
                'color' => $this->status->color(),
                'fa'    => $this->status->toPersian(),
                'value' => $this->status->value,
            ],
            'file_download_link'   => $this->file_download_link,
            'banner_download_link' => $this->banner_download_link,
            'form_short_code'      => $this->form_short_code,
            'button_short_code'    => $this->button_short_code,
            'inline_short_code'    => $this->inline_short_code,
            'short_links'          => [
                'landing' => [
                    'id'        => $this->resource->landingShortUrl?->id,
                    'short-url' => $this->resource->landingShortUrl?->short_url,
                    'url'       => UrlParser::parse($hook, setting('hook_url_variabled')),
                ],
                'file' => [
                    'id'        => $this->resource->downloadShortUrl?->id,
                    'short-url' => $this->resource->downloadShortUrl?->short_url,
                    'url'       => $this->resource->downloadShortUrl?->url,
                ],
            ],
            'stats' => [
                'file_downloads_sum'    => (string) $this->resource->file_downloads_sum,
                'lead_count'            => (string) $this->resource->lead_count,
                'today_lead_count'      => (string) $this->resource->today_lead_count,
                'new_users_count'       => (string) $this->resource->new_users_count,
                'today_new_users_count' => (string) $this->resource->today_new_users_count,
                'views'                 => (string) $this->resource->views,
                'conversion_rate'       => $conversionRate,
                'conversion_rate_color' => HookStatsConversionRateColor::getCssClass((int) $conversionRate),
                'today_downloads_count' => (string) $this->resource->today_downloads_count,
                'leads_chart'           => $this->resource->leads_chart,
            ],
            'subtitle' => $this->hookSubtitle($this->resource),
        ];

        return array_merge($hook, $data);
    }

    private function hookSubtitle($hook): string
    {
        if ($hook->latest_download) {
            $date = (new DateTimeTransformer($this->request))->transform($hook->latest_download->updated_at);

            return sprintf('آخرین دانلود: %s (%s)', nice_date($date['main']), to_persian($date['diff_for_human']));
        }

        return '-- بدون دانلود --';
    }
}
