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

namespace App\Modules\CMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermModule;
use App\Core\Term\Enums\TermType;
use App\Core\User\Entities\User;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\Web\CMSListResourceTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PostShowController
{
    public function list(Request $request)
    {
        $posts = (new PostFilter())
            ->select(['id', 'title', 'slug', 'type', 'author_id', 'status', 'seo', 'created_at', 'meta'])
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->byType($request->get('type'))
            ->byCategory((int) $request->get('category'))
            ->with([
                'comments:id,entity_id,entity_type',
                'terms:id,name_fa',
                'user:id,display_name',
            ])
            ->latest()
            ->paginate()
        ;

        $WithoutThumbnailQuery = Post::query()
            ->where('status', '=', PostStatus::Verified)
            ->whereDoesntHave('media', static function ($query): void {
                $query->where('collection_name', MediaCollectionEnum::IMAGE->value);
            })
        ;
        if ($request->filled('category')) {
            $category = (int) $request->get('category');
            $WithoutThumbnailQuery->whereHas('terms', static function ($query) use ($category): void {
                $query->where('term_id', $category);
            });
        }
        $verifiedWithoutThumbnail = $WithoutThumbnailQuery->paginate();
        $WithoutThumbnailCount    = $verifiedWithoutThumbnail->total();

        if ($request->filled('status') && 'verified-without-thumbnail' === $request->get('status')) {
            $posts = $verifiedWithoutThumbnail;
        }

        $postsCount = Post::query()->groupBy('status')->select('status', DB::raw('count(*) as total'));
        empty($request->get('type')) || null === PostType::tryFrom($request->get('type'))
            ? $postsCount->where('type', '!=', PostType::Page->value)
            : $postsCount->where('type', $request->get('type'));

        if (!empty($request->get('category'))) {
            $postsCount->whereHas('terms', static function ($query): void {
                $query->where('term_id', request()->get('category'));
            });
        }

        $searchKey = $request->get('s');
        if (!empty($searchKey)) {
            $postsCount->where(static function ($query) use ($searchKey): void {
                $query->where('title', 'LIKE', "%{$searchKey}%")
                    ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                    ->orWhere('note', 'LIKE', "%{$searchKey}%")
                    ->orWhere('content', 'LIKE', "%{$searchKey}%")
                    ->orWhere('meta', 'LIKE', "%{$searchKey}%")
                ;
            });
        }

        $postsCount    = $postsCount->toBase()->get();
        $allPostsCount = $postsCount->where('status', '!=', 'trash')->pluck('total', 'status');
        $postsCount    = $postsCount->pluck('total', 'status');
        $postStatuses  = PostStatus::cases();
        $authors       = User::findByPosition(config('allowed_position_ids.authors'));
        $postsCount->put('withoutThumbnail', $WithoutThumbnailCount);

        $categories = Term::query()
            ->select(['id', 'name_fa', 'parent_id'])
            ->where('module', 'cms')
            ->where('type', TermType::Category->value)
            ->get()
        ;

        return WebResponse::view('modules.cms.post.list', compact('posts', 'postsCount', 'allPostsCount', 'categories', 'postStatuses', 'authors'));
    }

    public function add()
    {
        // $personas = Persona::query()
        //     ->select(['id', 'name', 'image', 'description'])
        //     ->latest()
        //     ->get()
        // ;

        // $categories = Term::query()
        //     ->select(['id', 'name_fa', 'type'])
        //     ->where('type', TermType::Category->value)
        //     ->where('module', TermModule::CMS->value)
        //     ->latest()
        //     ->get()
        // ;

        // $tags = Term::query()
        //     ->select(['id', 'name_fa', 'type'])
        //     ->where('type', TermType::Tag->value)
        //     ->where('module', TermModule::General->value)
        //     ->latest()
        //     ->get()
        // ;

        // $authors = User::findByPosition(config('allowed_position_ids.authors'));
        // $currentUser = Auth::user();
        // $statuses = PostStatus::cases();
        // $entityType = (new Post())->getMorphClass();
        // $types = PostType::cases();

        // return WebResponse::view('modules.cms.post.form-add', compact(
        //     'authors',
        //     'currentUser',
        //     'personas',
        //     'categories',
        //     'tags',
        //     'statuses',
        //     'types',
        //     'entityType'
        // ));
        return WebResponse::view('modules.cms.post.form');
    }

    public function edit(Request $request, Post $post)
    {
        $post->load('terms', 'media');

        $categories = Term::query()
            ->select(['id', 'name_fa', 'type', 'parent_id'])
            ->where('type', TermType::Category->value)
            ->where('module', TermModule::CMS->value)
            ->where('parent_id', null)
            ->with('children')
            ->latest()
            ->get()
        ;

        $tags = Term::query()
            ->select(['id', 'name_fa', 'type'])
            ->where('type', TermType::Tag->value)
            ->where('module', TermModule::General->value)
            ->latest()
            ->get()
        ;

        $podcastVideos = $post
            ->media->where('collection_name', MediaCollectionEnum::MEDIA->value)
        ;

        $galleries = $post
            ->media->where('collection_name', MediaCollectionEnum::GALLERY->value)
        ;

        $personas = Persona::query()
            ->select(['id', 'name', 'image', 'description'])
            ->latest()
            ->get()
        ;

        $terms = $post->terms->pluck('id')->toArray();

        $relatedHooks = Hook::query()
            ->select('cms_hooks.*')
            ->where('cms_hooks.deleted_at', null)
            ->join('termmables', 'cms_hooks.id', '=', 'termmables.entity_id')
            ->whereIn('termmables.term_id', $terms)
            ->where('termmables.entity_type', 'cms_hooks')
            ->groupBy('cms_hooks.id')
            ->orderBy('created_at', 'DESC')
            ->get()
        ;

        $postCategories = $post->categories()->count();
        $postTagsCount  = $post->tags()->count();

        $transformer = new CMSListResourceTransformer($request, $post);
        $transformer->setCategories($categories)
            ->setTags($tags)
            ->setPodcastVideos($podcastVideos)
            ->setGalleries($galleries)
            ->setPersonas($personas)
            ->setRelatedHooks($relatedHooks)
            ->setTerms($post->terms)
            ->setPostCategoriesCount($postCategories)
            ->setPostTagsCount($postTagsCount)
            ->setPostCategories($post->categories)
            ->setPostTags($post->tags)
        ;

        $transformer = $transformer->transform();

        return WebResponse::view('modules.cms.post.form-edit', compact('transformer'));
    }
}
