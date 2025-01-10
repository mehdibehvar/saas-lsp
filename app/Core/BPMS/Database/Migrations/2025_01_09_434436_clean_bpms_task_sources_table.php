<?php

namespace BPM\Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up()
    {
        $deletedSources = DB::table('bpms_task_sources')
            ->whereNotNull('deleted_at')
            ->get();

        foreach ($deletedSources as $deletedSource) {
            $this->handleDeletedSource($deletedSource);
        }
    }

    public function down()
    {
    }

    private function handleDeletedSource(object $deletedSource): void
    {
        $taskIds = DB::table('bpms_tasks')
            ->where('source_id', '=', $deletedSource->id)
            ->select('id')
            ->get()
            ->pluck('id')
            ->toArray();
        if (count($taskIds) === 0) {
            $this->forceDeleteSource($deletedSource);

            return;
        }
        $currentSourceId = $this->getCurrentSourceId($deletedSource);
        DB::table('bpms_tasks')
            ->whereIn('id', $taskIds)
            ->update(
                [
                    'source_id' => $currentSourceId
                ]
            );

        $this->forceDeleteSource($deletedSource);
    }

    public function getCurrentSourceId(object $deletedSource): int
    {
        $currentSource = DB::table('bpms_task_sources')
            ->where('title', '=', $deletedSource->title)
            ->whereNull('deleted_at')
            ->first()
        ;

        if (null !== $currentSource) {
            return $currentSource->id;
        }

        return DB::table('bpms_task_sources')
            ->insertGetId(
                [
                    'title' => $deletedSource->title,
                    'description' => '',
                ]
            );
    }

    private function forceDeleteSource(object $deletedSource): void
    {
        DB::table('bpms_task_sources')
            ->where('id', '=', $deletedSource->id)
            ->delete();
    }
};
