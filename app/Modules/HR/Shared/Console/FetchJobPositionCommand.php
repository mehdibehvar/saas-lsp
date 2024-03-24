<?php

namespace App\Modules\HR\Shared\Console;

use App\Core\Term\Enums\TermType;
use App\Core\Term\Repositories\TermRepository;
use App\Modules\HR\Shared\Repositories\JobPositionRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchJobPositionCommand extends Command
{
    protected $signature = 'job-position:fetch';

    protected $description = 'fetch all job position';

    public function __construct(
        private JobPositionRepository $jobPositionRepository,
        private TermRepository $termRepository,
    ) {
        parent::__construct();
    }

    public function handle()
    {
        $terms = $this->termRepository->get(['id', 'type', 'name_fa', 'name_en']);
        $this->warn("Processing job position fetch\n");

        [$total, $nextPage, $lastPage, $items] = $this->fetch(1);

        $progressbar = $this->output->createProgressBar($total);
        $progressbar->start();

        do {
            foreach ($items as $item) {
                $responsibility = html_entity_decode(stripcslashes(strip_tags($item['responsibility'])));
                $benefit = html_entity_decode(stripcslashes(strip_tags($item['benefit'])));
                $requirement = html_entity_decode(stripcslashes(strip_tags($item['requirement'])));

                $jobPosition = $this->jobPositionRepository
                    ->newQuery()
                    ->updateOrCreate([
                        'url' => $item['url'],
                    ], [
                        'title' => $item['title'],
                        'responsibility' => empty($responsibility) ? null : $responsibility,
                        'benefit' => empty($benefit) ? null : $benefit,
                        'requirement' => empty($requirement) ? null : $requirement,
                        'city' => $item['city'],
                        'age' => $item['age'],
                        'active_until' => now()->format('y-m-d')
                    ]);

                $tags = collect();
                $categories = collect();
                foreach ($terms as $term) {
                    if (
                        str_contains(strtolower($requirement), $term['name_en']) ||
                        str_contains(strtolower($requirement), $term['name_fa']) ||
                        str_contains(strtolower($responsibility), $term['name_fa']) ||
                        str_contains(strtolower($responsibility), $term['name_fa']) ||
                        str_contains(strtolower($item['title']), $term['name_fa']) ||
                        str_contains(strtolower($item['title']), $term['name_fa'])
                    ) {
                        if ($term->type === TermType::Category->value && ! $categories->contains($term->id)) {
                            $categories->push($term->id);
                        }
                        if ($term->type === TermType::Tag->value && ! $tags->contains($term->id)) {
                            $tags->push($term->id);
                        }
                    }
                }
                if ($jobPosition->wasRecentlyCreated) {
                    $this->termRepository->syncTerms($jobPosition, $tags->toArray(), $categories->toArray());
                }

                $progressbar->advance();
            }

            [$total, $nextPage, $lastPage, $items] = $this->fetch($nextPage);

        } while ($nextPage < $lastPage);

        $progressbar->finish();

        $this->info("\n");
        $this->info("Processed job position fetch.");

        return Command::SUCCESS;
    }

    private function fetch(int $page, int $tries = 1): array
    {
        try {
            $response = Http::get('https://karboom.io/api/jobs', [
                'job_category_id[]' => 11,
                'page' => $page
            ]);
        } catch (\Exception $exception) {
            if ($tries > 3) {
                throw $exception;
            }
            return $this->fetch($page, ++$tries);
        }

        $total = $response->json('data.jobs.pager.total');
        $nextPage = $response->json('data.jobs.pager.current_page') + 1;
        $lastPage = $response->json('data.jobs.pager.last_page');
        $items = $response->json('data.jobs.items');

        return [$total, $nextPage, $lastPage, $items];
    }
}
