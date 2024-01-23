<?php

use App\Core\User\Entities\Resume;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\Level;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $levelEnum = new ReflectionEnum(FacultyLevel::class);

        foreach (Resume::query()->select(['id', 'user_id'])->cursor() as $resume) {
            $faculty = Faculty::query()
                ->where('user_id', $resume->user_id)
                ->first();

            if (! $faculty) {
                $level = Level::SENIOR;
                Log::channel('stderr')->info("user {$resume->user_id} doesnt have level");
            } else {
                $level = $faculty->level;
            }
            $level = str($level->name)->lower()->ucfirst()->value();

            $resume->update([
                'level' => $levelEnum->getCase($level)->getValue()
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
