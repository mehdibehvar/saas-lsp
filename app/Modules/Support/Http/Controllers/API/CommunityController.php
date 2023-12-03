<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\Support\DTOs\CommunityBestTopicsDto;
use App\Modules\Support\DTOs\CommunityBestUsersDto;
use App\Modules\Support\DTOs\CommunityFindDto;
use App\Modules\Support\DTOs\CommunityListDto;
use App\Modules\Support\DTOs\CommunityRandomUsersDto;
use App\Modules\Support\DTOs\CommunityTopicsDto;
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
        $communityListDto = new CommunityListDto();
        $communityListDto->setWith($request->get('with', []));
        $communityListDto->setWithCount($request->get('withCount', []));
        if ($request->get('s')) {
            $communityListDto->setSearchKey($request->get('s'));
        }
        $this->communityRichCollector->list($request, $communityListDto);

        return JsonResponse::success('', $this->communityRichCollector->result('list'));
    }

    public function find(Request $request, $id)
    {
        $communityFindDto = new CommunityFindDto();
        $communityFindDto->setId($id);

        $this->communityRichCollector->find($request, $communityFindDto);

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
        $communityTopicsDto = new CommunityTopicsDto();
        $communityTopicsDto->setId($id);
        $communityTopicsDto->setPage($request->get('page', 1));
        $communityTopicsDto->setPerPage($request->get('per_page', config('pagination.default_per_page')));
        $communityTopicsDto->setFilterBy($request->get('filter_by'));

        $this->communityRichCollector->topics($request, $communityTopicsDto);

        return JsonResponse::success('', $this->communityRichCollector->result('topics'));
    }

    public function bestUsers(Request $request, $id)
    {
        $communityBestUsersDto = new CommunityBestUsersDto();
        $communityBestUsersDto->setId($id);
        $this->communityRichCollector->bestUsers($request, $communityBestUsersDto);

        return JsonResponse::success('', $this->communityRichCollector->result('best_users'));
    }

    public function bestTopics(Request $request, $id)
    {
        $communityBestTopics = new CommunityBestTopicsDto();
        $communityBestTopics->setId($id);
        $this->communityRichCollector->bestTopics($request, $communityBestTopics);

        return JsonResponse::success('', $this->communityRichCollector->result('best_topics'));
    }

    public function randomUsers(Request $request)
    {
        $this->communityRichCollector->randomUsers($request, CommunityRandomUsersDto::arguments([
            'users_count' => $request->get('users_count'),
        ]));

        return JsonResponse::success('', $this->communityRichCollector->result('random_users'));
    }
}
