<?php

namespace App\Core\ShortLink\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\ShortLink\LinkShortenerService\Exceptions\ShortenerExceptions;
use App\Core\ShortLink\LinkShortenerService\LinkData;
use App\Core\ShortLink\LinkShortenerService\LinkShortener;
use App\Core\ShortLink\LinkShortenerService\LinkShortenerManager;
use App\Core\ShortLink\Utilities\ShortLinkUtilities;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\ShortLink\Facades\Link;
use App\Core\ShortLink\Http\Filters\ShortLinkFilter;
use App\Core\ShortLink\Validator\ShortLinkValidator;
use Illuminate\Http\Request;

class ShortLinkController
{
    public function list(Request $request)
    {
        $pageSize = $request->get('p', config('pagination.default_per_page'));
        $shortLinks = (new ShortLinkFilter)
            ->search($request->get('s'))
            ->paginate($pageSize);

        [$defaultDomainId, $defaultDomainName] = ShortLinkUtilities::getDefaultDomain();

        return WebResponse::view(
            'modules.core.short-link.list',
            compact('shortLinks', 'defaultDomainId', 'defaultDomainName')
        );
    }

    public function createOrUpdate(Request $request, ShortLink $shortLink, LinkShortener $shortener)
    {
        $validator = ShortLinkValidator::validateOrFail($request->all());
        $user = UserService::user();
        $data = (new LinkData($validator->get('url'), $user->id))
            ->setDomainId($validator->get('domain'))
            ->setAlias($validator->get('alias'));

        try {

            if ($shortLink->exists) {
                $shortener->update($shortLink, $data);
            } else {
                $shortener->create($data);
            }

        } catch (ShortenerExceptions $e) {
            return JsonResponse::error('مشکلی رخ داده است، لطفا مجددا تلاش کنید.');
        }

        return JsonResponse::success('لینک شما با موفقیت کوتاه شد.');
    }

    public function delete(ShortLink $shortLink, LinkShortener $shortener)
    {
        try {
            $shortener->delete($shortLink);
        } catch (ShortenerExceptions $e) {
            return JsonResponse::error('مشکلی رخ داده است، لطفا مجددا تلاش کنید.');
        }

        return JsonResponse::success('لینک شما با موفقیت حذف شد.');
    }

    public function getDomains(Request $request, LinkShortenerManager $manager)
    {
        try {
            $domains = $manager->domains([
                'page' => $request->get('page', 1),
                'search' => $request->get('s'),
            ]);

            $domains = $domains['data'] ?? [];
        } catch (ShortenerExceptions $e) {
            $domains = [];
        }

        return JsonResponse::success('', ['data' => $domains]);
    }
}
