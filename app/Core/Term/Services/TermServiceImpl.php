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

namespace App\Core\Term\Services;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Term\DTOs\CreateTermDTO;
use App\Core\Term\DTOs\UpdateTermDTO;
use App\Core\Term\Entities\Term;
use App\Core\Term\Events\TermCreated;
use App\Core\Term\Events\TermDeleted;
use App\Core\Term\Events\TermUpdated;
use App\Core\Term\Exceptions\CircularReferenceException;
use App\Core\Term\Exceptions\MaxDepthExceededException;
use App\Core\Term\Mappers\TermMapper;
use App\Core\Term\Services\Contracts\TermService;
use Illuminate\Support\Facades\Auth;

/**
 * Term Service Implementation.
 *
 * Implements the TermService interface for managing terms with support
 * for soft deletes, unique constraints, and hierarchical relationships.
 *
 * @author Behnam Moradi
 */
class TermServiceImpl implements TermService
{
    private array $children = [];

    /**
     * TermServiceImpl constructor.
     *
     * @param MediaService $mediaService The media service instance
     *
     * @author Behnam Moradi
     */
    public function __construct(
        private readonly MediaService $mediaService,
    ) {
    }

    /**
     * Create a new term with the given attributes.
     *
     * @param array $data The term attributes
     *
     * @return Term The created term instance
     *
     * @throws MaxDepthExceededException
     *
     * @author Behnam Moradi
     */
    public function create(array $data): Term
    {
        $dto = new CreateTermDTO(
            nameEn: $data['name_en'],
            nameFa: $data['name_fa'],
            type: $data['type'],
            module: $data['module'],
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            uniqueId: $data['unique_id'] ?? null,
            slug: $data['slug']          ?? null,
            isFeatured: filter_var($data['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
            content: $data['content'] ?? null
        );

        if (null !== $dto->getParentId()) {
            $this->validateTermDepth($dto->getParentId());
        }

        $data = TermMapper::createDTOToArray($dto);
        $term = Term::create($data);

        if ($dto->getUniqueId()) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $dto->getUniqueId(),
                entityId: $term->getKey(),
                entityType: $term->getMorphClass(),
            ));
        }

        event(new TermCreated($term, Auth::user()));

        return $term;
    }

    /**
     * Update an existing term with new attributes.
     *
     * @param Term  $term The term instance to update
     * @param array $data The new attributes
     *
     * @return Term The updated term instance
     *
     * @throws MaxDepthExceededException
     * @throws CircularReferenceException
     *
     * @author Behnam Moradi
     */
    public function update(Term $term, array $data): Term
    {
        $dto = new UpdateTermDTO(
            id: $term->id,
            nameEn: $data['name_en'],
            nameFa: $data['name_fa'],
            type: $data['type'],
            module: $data['module'],
            parentId: isset($data['parent_id']) ? (int) $data['parent_id'] : null,
            uniqueId: $data['unique_id'] ?? null,
            slug: $data['slug']          ?? null,
            isFeatured: filter_var($data['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
            content: $data['content'] ?? null
        );

        if (null !== $dto->getParentId() && $dto->getParentId() !== $term->parent_id) {
            $this->validateTermDepth($dto->getParentId());
            $this->validateNoCircularReference($term->id, $dto->getParentId());
            $this->validateTermHasNoDeepHierarchy($term);
        }

        $data = TermMapper::updateDTOToArray($dto);
        $term->update($data);

        event(new TermUpdated($term, Auth::user()));

        return $term;
    }

    /**
     * Delete a term from storage.
     *
     * @param Term $term           The term instance to delete
     * @param bool $deleteChildren Whether to delete child terms
     *
     * @author Behnam Moradi
     */
    public function delete(Term $term, bool $deleteChildren = false): void
    {
        if ($deleteChildren) {
            $this->findAllChildren($term->id);
            Term::whereIn('id', $this->children)->delete();
        } else {
            Term::where('parent_id', $term->id)->update([
                'parent_id' => null,
            ]);
        }

        $term->delete();

        event(new TermDeleted($term, Auth::user()));
    }

    /**
     * Find all children of a term recursively.
     *
     * @param int $id The term ID
     *
     * @author Behnam Moradi
     */
    private function findAllChildren(int $id): void
    {
        $children = Term::select('id')->where('parent_id', $id)->get();
        foreach ($children as $child) {
            $this->children[] = $child->id;
            $this->findAllChildren($child->id);
        }
    }

    /**
     * Validate that setting the given parent ID won't exceed the maximum allowed depth
     * We have 2 levels total: parent (level 0) -> child (level 1) -> grandchild (level 2).
     *
     * @param int $parentId The parent ID
     *
     * @throws MaxDepthExceededException
     *
     * @author Behnam Moradi
     */
    private function validateTermDepth(int $parentId): void
    {
        // Get the potential parent term
        $parentTerm = Term::find($parentId);
        if (!$parentTerm) {
            return;
        }

        // If the parent itself is a child of another term (level 1)
        // then we can only add it as a level 2 (grandchild) if the parent's parent is a root term (level 0)
        if (null !== $parentTerm->parent_id) {
            $grandParent = Term::find($parentTerm->parent_id);
            if ($grandParent && null !== $grandParent->parent_id) {
                throw new MaxDepthExceededException(
                    'امکان افزودن ترم به عنوان فرزند وجود ندارد زیرا از حداکثر عمق مجاز ۲ سطح فراتر می‌رود.'
                );
            }
        }
    }

    /**
     * Validate that setting the given parent ID won't create a circular reference.
     *
     * @param int $termId      The term ID
     * @param int $newParentId The new parent ID
     *
     * @throws CircularReferenceException
     *
     * @author Behnam Moradi
     */
    private function validateNoCircularReference(int $termId, int $newParentId): void
    {
        // Get all descendants of the term
        $descendants = Term::query()
            ->where('id', $termId)
            ->with('childrenNodes.childrenNodes')  // Only need 2 levels of children
            ->first()
            ?->childrenNodes
            ->flatMap(static function ($child) {
                return collect([$child->id])
                    ->concat($child->childrenNodes->pluck('id'))
                ;
            })
            ->push($termId)
            ->unique()
            ->values()
            ->toArray()
        ;

        if (\in_array($newParentId, $descendants, true)) {
            throw new CircularReferenceException(
                'یک ترم نمی‌تواند فرزند خودش یا فرزندانش باشد'
            );
        }
    }

    /**
     * Validate that a term with children cannot be moved under another term that already has children
     * This ensures we maintain our 2-level hierarchy: root -> child -> grandchild.
     *
     * @param Term $term The term instance
     *
     * @throws MaxDepthExceededException
     *
     * @author Behnam Moradi
     */
    private function validateTermHasNoDeepHierarchy(Term $term): void
    {
        // Check if this term has any children
        $hasChildren = Term::where('parent_id', $term->id)->exists();
        if (!$hasChildren) {
            return;
        }

        // If it has children, check if any of those children have children
        $hasGrandchildren = Term::whereIn('parent_id', static function ($query) use ($term): void {
            $query->select('id')
                ->from('core_terms')
                ->where('parent_id', $term->id)
            ;
        })->exists();

        if ($hasGrandchildren) {
            throw new MaxDepthExceededException(
                'امکان انتقال این ترم وجود ندارد زیرا دارای سلسله مراتبی عمیق‌تر از ۲ سطح است',
            );
        }

        // If it has children but no grandchildren, it can only be moved under a root term
        $newParentId = request()->input('parent_id');
        if (null === $newParentId) {
            return;
        }

        $newParent = Term::find($newParentId);
        if ($newParent && null !== $newParent->parent_id) {
            throw new MaxDepthExceededException(
                'یک ترم با فرزند فقط می‌تواند به زیر یک ترم ریشه منتقل شود تا حداکثر عمق ۲ سطح حفظ شود'
            );
        }
    }
}
