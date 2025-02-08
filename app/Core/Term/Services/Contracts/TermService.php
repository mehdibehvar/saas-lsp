<?php

declare(strict_types=1);

namespace App\Core\Term\Services\Contracts;

use App\Core\Term\Exceptions\CircularReferenceException;
use App\Core\Term\Exceptions\MaxDepthExceededException;
use App\Core\Term\Entities\Term;

/**
 * Term Service Interface
 *
 * Defines the contract for term management operations including
 * creation, updating, and deletion with support for soft deletes.
 *
 * @author Behnam Moradi
 */
interface TermService
{
    /**
     * Create a new term with the given attributes.
     *
     * @param array $data The term attributes
     * @return Term
     * @throws MaxDepthExceededException
     * @author Behnam Moradi
     */
    public function create(array $data): Term;

    /**
     * Update an existing term with new attributes.
     *
     * @param Term $term The term instance to update
     * @param array $data The new attributes
     * @return Term
     * @throws MaxDepthExceededException
     * @throws CircularReferenceException
     * @author Behnam Moradi
     */
    public function update(Term $term, array $data): Term;

    /**
     * Delete a term from storage.
     *
     * @param Term $term The term instance to delete
     * @param bool $deleteChildren The term children to delete
     * @return void
     * @author Behnam Moradi
     */
    public function delete(Term $term, bool $deleteChildren = false): void;
}
