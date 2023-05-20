<?php

namespace App\Modules\CMS\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\CMSHooks;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Modules\CMS\DTOs\CreatePostDTO;
use App\Modules\CMS\DTOs\UpdatePostDTO;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use Illuminate\Http\Request;
use App\Modules\CMS\Enums\PostType;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Validators\CreatePostValidator;
use App\Modules\CMS\Validators\UpdatePostValidator;
use App\Modules\CMS\Validators\PartialUpdatePostValidator;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class CMSHookController extends Controller
{
    private array $terms = [];

    public function list(Request $request)
    {
        $hooks = CMSHooks::with('terms')->get();

        return WebResponse::view('modules.cms.hooks.list', compact('hooks'));
    }

    public function add()
    {
        $personas = Persona::select(['id', 'name', 'image', 'description'])->latest()->get();

        $terms = Term::select(['id', 'name_fa', 'type'])->latest()->get();

        $categories = $terms->where('type', TermType::Category->value);
        $tags = $terms->where('type', TermType::Tag->value);

        $hookStatus = HookStatus::cases();

        return WebResponse::view('modules.cms.hooks.add', compact('personas', 'categories', 'tags', 'hookStatus'));
    }

    public function prepareTerms(TermType $type, array $terms, string $mainTerm = null): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value,
                'is_main' => $mainTerm == $term
            ];
        }
    }
}
