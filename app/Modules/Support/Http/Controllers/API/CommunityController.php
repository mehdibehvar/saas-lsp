<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommunityController extends Controller
{
    public function stats(Request $request)
    {
        $activeStudents = DB::table('support_topics')
            ->join('support_communities', 'support_topics.community_id', '=', 'support_communities.id')
            ->join('support_replies', 'support_topics.id', '=', 'support_replies.topic_id')
            ->groupBy('support_replies.replier_id')
            ->count('*');

        return JsonResponse::success('', [
            'active_students' => $activeStudents,
        ]);
    }
}
