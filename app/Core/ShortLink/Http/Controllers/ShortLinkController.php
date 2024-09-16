<?php

declare(strict_types=1);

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

namespace App\Core\ShortLink\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\OrNull;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Enums\ShortLinkSource;
use App\Core\ShortLink\Http\Filters\ShortLinkFilter;
use App\Core\ShortLink\Http\Requests\ShortLinkRequest;
use App\Core\ShortLink\Services\LinkShortener\DTOs\DomainParams;
use App\Core\ShortLink\Services\LinkShortener\DTOs\LinkData;
use App\Core\ShortLink\Services\LinkShortener\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\Services\LinkShortener\LinkShortener;
use App\Core\ShortLink\Services\LinkShortener\LinkShortenerManager;
use App\Core\ShortLink\Utilities\DomainUtility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ShortLinkController
{
    public function list(Request $request, LinkShortenerManager $manager)
    {
        $pageSize = $request->get('p', config('pagination.default_per_page'));
        $shortLinks = (new ShortLinkFilter())
            ->search($request->get('s'))
            ->orderByDesc('created_at')
            ->filterTab()
            ->paginate($pageSize);

        $defaultDomain = DomainUtility::getDefault();

        /** @var array<ShortLinkSource> $sources */
        $sources = ShortLinkSource::cases();

        $clicks = $manager->getClicks(
            $shortLinks->pluck('provider_id')->toArray(),
            config('shortLink.timeout_for_click_statistics')
        );

        return WebResponse::view(
            'modules.core.short-link.list',
            compact('shortLinks', 'defaultDomain', 'sources', 'clicks')
        );
    }

    public function createOrUpdate(
        ShortLinkRequest $request,
        ShortLink        $shortLink,
        LinkShortener    $shortener,
    )
    {
        $user = Auth::user();
        $validatedData = $request->validated();

        $linkData = new LinkData($validatedData['url']);
        $linkData->slug = $validatedData['slug'];
        $linkData->creatorId = $user->id;
        $linkData->source = ShortLinkSource::find($validatedData['source']);
        $linkData->domainId = (int)$validatedData['domain_id'];
        $linkData->budget = OrNull::intOrNull($validatedData['budget']);
        $linkData->title = $validatedData['title'];

        try {
            if ($shortLink->exists) {
                $shortener->update($shortLink, $linkData);
            } else {
                $shortener->create($linkData);
            }
        } catch (ShortenerExceptions $e) {
            return JsonResponse::error($e->getMessage());
        }

        return JsonResponse::success('لینک شما با موفقیت کوتاه شد.');
    }

    public function delete(ShortLink $shortLink, LinkShortener $shortener)
    {
        try {
            $shortener->delete($shortLink);
        } catch (ShortenerExceptions $e) {
            return JsonResponse::error($e->getMessage());
        }

        return JsonResponse::success('لینک شما با موفقیت حذف شد.');
    }

    public function getDomainsForSelect(Request $request, LinkShortenerManager $manager)
    {
        $page = $request->get('page', 1);
        $searchKey = $request->get('s', '');

        try {
            $domains = Cache::remember(
                'link_shortener_domains' . $searchKey,
                60 * 60 * 24,
                static function () use ($manager, $searchKey, $page) {
                    return $manager->getDomainsForSelect(
                        (new DomainParams())
                            ->setPage($page)
                            ->setSearch($searchKey)
                            ->setSort('desc')
                    );
                }
            );
        } catch (ShortenerExceptions $e) {
            Log::error($e->getMessage(), debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

            return [];
        }

        return JsonResponse::success('', ['data' => $domains]);
    }
}
