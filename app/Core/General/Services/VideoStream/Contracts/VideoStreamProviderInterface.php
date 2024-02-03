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

namespace App\Core\General\Services\VideoStream\Contracts;

use App\Core\General\Services\VideoStream\DTOs\CreateVideoDto;
use Illuminate\Http\Client\Response;

interface VideoStreamProviderInterface
{
    public function apiKey(): string;

    public function request(string $httpVerb, string $uri, array $data = []): Response;

    public function get(string $uri, array $data = []): Response;

    public function post(string $uri, array $data = []): Response;

    public function patch(string $uri, array $data = []): Response;

    public function delete(string $uri, array $data = []): Response;

    public function succeed($result): bool;

    public function getChannels(?int $page = null, ?int $perPage = null): ?array;

    public function getChannel(string $channelId): ?array;

    public function createChannel(string $name, ?string $description = null, ?array $payload = null): ?array;

    public function updateChannel(string $channelId, string $name, ?string $description = null, ?array $payload = null): ?array;

    public function deleteChannel(string $channelId): bool;

    public function createVideo(string $channelId, string $title, string $url, ?array $payload = null): ?CreateVideoDto;

    public function getVideos(string $channelId, ?int $page = null, ?int $perPage = null): ?array;

    public function getVideo(string $videoId): ?array;

    public function updateVideo(string $videoId, $title, ?string $description = null): ?array;

    public function deleteVideo(string $videoId): bool;

    public function getVideoPlayerScript(string $videoId): ?string;
}
