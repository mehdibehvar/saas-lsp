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

namespace App\Core\Term\Entities;

use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasTerm
{
    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')
            ->withPivot(['is_main', 'term_type'])
        ;
    }

    public function categories(): MorphToMany
    {
        return $this->terms()->where('type', '=', TermType::Category);
    }

    public function tags(): MorphToMany
    {
        return $this->terms()->where('type', '=', TermType::Tag);
    }

    public function mainCategory(): MorphToMany
    {
        return $this->categories()->wherePivot('is_main', '=', true);
    }

    public function getMainCategoryAttribute(): ?Term
    {
        if (!\array_key_exists('mainCategory', $this->relations)) {
            $this->load([
                'mainCategory' => static function ($query): void {
                    $query->wherePivot('is_main', '=', true);
                },
            ]);
        }

        return $this->getRelation('mainCategory')->first() ?? null;
    }
}
