<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;

return new class extends Migration {
    private const OLD_MODEL_TYPE_NAME = "marketing_banner_contents";
    private const NEW_MODEL_TYPE_NAME = "marketing_banner_position_slides";

    public function up(): void
    {
        DB::transaction(function () {
            $this->queryMediaBySlideIds()
                ->where(
                    column: "model_type",
                    operator: self::OLD_MODEL_TYPE_NAME
                )
                ->update(values: [
                    'model_type' => self::NEW_MODEL_TYPE_NAME,
                ]);
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            $this->queryMediaBySlideIds()
                ->where(
                    column: "model_type",
                    operator: self::NEW_MODEL_TYPE_NAME
                )
                ->update([
                    'model_type' => self::OLD_MODEL_TYPE_NAME,
                ]);
        });
    }

    private function queryMediaBySlideIds(): Builder
    {
        return DB::table('media')
            ->whereIn('model_id', function ($query) {
                $query->select("id")
                    ->from('marketing_banner_position_slides');
            });
    }
};
