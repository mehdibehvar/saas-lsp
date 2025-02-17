<?php

declare(strict_types=1);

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

namespace App\Core\BPMS\Utilities;

use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Entities\WorkflowVariable;
use App\Core\BPMS\Enums\WorkflowVariablesType;
use Illuminate\Support\Collection;

class VariableValidation
{
    public function __construct(
        private readonly Workflow $workflow,
        private readonly string $prefixKeys = ''
    ) {
    }

    public function vars(): array
    {
        return $this->transformVariables(
            $this->workflow->variables,
            static fn (WorkflowVariable $item) => $item->validation
        );
    }

    public function clientVars(): array
    {
        return $this->transformVariables(
            $this->workflow->variables->where('display_in_client_form', true),
            static fn (WorkflowVariable $item) => $item->validation
        );
    }

    public function errors(): array
    {
        return $this->transformVariables(
            $this->workflow->variables,
            static fn (WorkflowVariable $item) => \sprintf('پاسخ به سوال %s الزامی می باشد.', $item->name_fa)
        );
    }

    public function clientErrors(): array
    {
        return $this->transformVariables(
            $this->workflow->variables->where('display_in_client_form', true),
            static fn (WorkflowVariable $item) => \sprintf('پاسخ به سوال %s الزامی می باشد.', $item->name_fa)
        );
    }

    private function transformVariables(Collection $variables, callable $transformer): array
    {
        return $variables
            // File validations handled by Media
            ->where('type', '!=', WorkflowVariablesType::File)
            ->map(function (WorkflowVariable $item) use ($transformer) {
                return [
                    "{$this->prefixKeys}{$item->normalizedName()}" => $transformer($item),
                ];
            })
            ->collapse()
            ->toArray()
        ;
    }
}
