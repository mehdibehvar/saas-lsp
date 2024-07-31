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

namespace App\Modules\CMS\DTOs;

use App\Core\General\Utilities\OrNull;
use App\Modules\CMS\Enums\PostType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CreatePostDTO
{
    private string $title;

    private ?string $uniqueId;

    private string $slug;

    private ?PostType $type;

    private array $categories;

    private array $tags;

    private int $mainCategory;

    private array $personaIds;

    private Carbon $deadline;

    private array|string $authorId;

    private ?string $note;

    public static function fromRequest(Request $request): self
    {
        $self = new self();

        $self->title        = $request->get('title');
        $self->slug         = $request->get('slug');
        $self->type         = $request->has('type') ? PostType::tryFrom($request->get('type')) : null;
        $self->categories   = $request->get('categories', []);
        $self->tags         = $request->get('tags', []);
        $self->mainCategory = OrNull::intOrNull($request->get('main_category'));
        $self->personaIds   = $request->get('persona_ids', []);
        $self->deadline     = Carbon::parse($request->get('deadline'));
        $self->authorId     = $request->get('author_id');
        $self->note         = $request->get('note');
        $self->uniqueId     = $request->get('unique_id');
        if (!\in_array($self->mainCategory, $self->categories, true)) {
            $self->categories[] = $self->mainCategory;
        }

        return $self;
    }

    public function getCategories(): array
    {
        return $this->categories;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getMainCategory(): int
    {
        return $this->mainCategory;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getType(): ?PostType
    {
        return $this->type;
    }

    public function getPersonaIds(): array
    {
        return $this->personaIds;
    }

    public function getDeadline(): Carbon
    {
        return $this->deadline;
    }

    public function getAuthorId(): array|string
    {
        return \is_array($this->authorId) ? $this->authorId[0] : $this->authorId;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function getUniqueId(): ?string
    {
        return $this->uniqueId;
    }
}
