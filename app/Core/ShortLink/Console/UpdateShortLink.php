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

namespace App\Core\ShortLink\Console;

use App\Core\ShortLink\Entities\AddShortLinkToEntity;
use App\Core\ShortLink\Entities\ShortLink;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;

class UpdateShortLink extends BaseShortLinkRestoreCommand
{
    use AddShortLinkToEntity;

    protected $signature = 'shortlink:update {entity_type}';

    protected $description = 'Update short links of a model';

    public function handle(): void
    {
        parent::handle();
        $entityType = $this->argument('entity_type');
        if (!$this->isValidEntityType($entityType)) {
            $this->error('entity type is invalid, please enter like: cms_hooks');

            return;
        }

        $this->info(' ');
        $this->info('Updating short links ...');
        $this->info(' ');

        $output          = new ConsoleOutput();
        $progressBar     = new ProgressBar($output);
        $shortLinksCount = ShortLink::query()->where('entity_type', $entityType)->count();
        $progressBar->start($shortLinksCount);

        ShortLink::query()
            ->with(['entity'])
            ->where('entity_type', $entityType)
            ->orderBy('id')
            ->chunk(10, function ($shortLinks) use ($progressBar): void {
                foreach ($shortLinks as $shortLink) {
                    $this->forceUpdate($shortLink);
                    $progressBar->advance();
                }
            })
        ;

        $this->info("\n");
        $this->info('done');
    }
}
