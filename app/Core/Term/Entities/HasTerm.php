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

    public function mainCategories(): MorphToMany
    {
        return $this->categories()->wherePivot('is_main', '=', true);
    }

    public function mainCategory(): MorphToMany
    {
        return $this->mainCategories()->limit(1);
    }
}
