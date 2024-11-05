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

namespace App\Core\User\Http\Transformers;

use App\Core\ActionLog\Utilities\ParseUserAgent;
use App\Core\User\Entities\PersonalAccessToken;
use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Support\Facades\Vite;

/**
 * @property PersonalAccessToken $resource
 */
class AccessTokenTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $agentInfo = ParseUserAgent::getInfo($this->resource->user_agent);
        $osName    = strtolower($agentInfo['os'] ?? '');

        return [
            'os'           => $osName,
            'token'        => $this->resource->token,
            'ip'           => $this->resource->ip,
            'logout_at'    => $this->resource->logout_at,
            'expires_at'   => $this->resource->expires_at,
            'created_at'   => $this->resource->created_at,
            'last_used_at' => $this->resource->last_used_at,
            'is_active'    => null === $this->resource->logout_at
                && (null === $this->resource->expires_at || !$this->resource->expires_at->isPast()),
            'thumbnail' => $this->getThumbnail($osName),
        ];
    }

    private function getThumbnail(string $osName): string
    {
        $path = "resources/assets/img/icons/platforms/{$osName}.svg";
        if (file_exists(base_path($path))) {
            return Vite::asset($path);
        }

        return Vite::asset('resources/assets/img/icons/platforms/default.svg');
    }
}
