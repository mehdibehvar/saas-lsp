<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\OrNull;
use App\Http\Controllers\Controller;
use App\Modules\Support\DTOs\CommunityBestTopicsDto;
use App\Modules\Support\Services\CommunityRichCollector;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    private CommunityRichCollector $communityRichCollector;

    public function __construct()
    {
        $this->communityRichCollector = new CommunityRichCollector();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->communityRichCollector->fromRequest($request)->result());
    }

    public function list(Request $request)
    {
        $this->communityRichCollector->list($request);

        return JsonResponse::success('', $this->communityRichCollector->result('list'));
    }

    public function find(Request $request, $id)
    {
        $this->communityRichCollector->find($request, ['id' => $id]);

        return JsonResponse::success('', $this->communityRichCollector->result('find'));
    }

    public function stats(Request $request)
    {
        $this->communityRichCollector->activeStudentsCount($request);
        $this->communityRichCollector->topicsCount($request);
        $this->communityRichCollector->communitiesCount($request);

        return JsonResponse::success('', [
            'active_students' => $this->communityRichCollector->result('active_students_count'),
            'topics_count' => $this->communityRichCollector->result('topics_count'),
            'community_count' => $this->communityRichCollector->result('communities_count'),
        ]);
    }

    public function topics(Request $request, $id)
    {
        $this->communityRichCollector->topics($request, ['id' => $id]);

        return JsonResponse::success('', $this->communityRichCollector->result('topics'));
    }

    public function bestUsers(Request $request, $id)
    {
        $this->communityRichCollector->bestUsers($request, ['id' => $id]);

        return JsonResponse::success('', $this->communityRichCollector->result('best_users'));
    }

    public function bestTopics(Request $request, $idOrSlug)
    {
        $id = is_numeric($idOrSlug) ? $idOrSlug : null;
        $slug = !is_numeric($idOrSlug) ? $idOrSlug : null;
        $communityBestTopics = (new CommunityBestTopicsDto())
            ->setId(OrNull::intOrNull($id))
            ->setSlug(OrNull::stringOrNull($slug));
        $this->communityRichCollector->bestTopics($request, $communityBestTopics);

        return JsonResponse::success('', $this->communityRichCollector->result('best_topics'));
    }

    public function randomUsers(Request $request)
    {
        $this->communityRichCollector->randomUsers($request);

        return JsonResponse::success('', $this->communityRichCollector->result('random_users'));
    }
}
