<?php

namespace App\Core\Term\Entities;

use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasTerm
{
    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')
            ->withPivot(['is_main', 'term_type']);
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
        if (! array_key_exists('mainCategory', $this->relations)) {
            $this->load('mainCategory');
        }

        return $this->getRelation('mainCategory')->first() ?? null;
    }
}
