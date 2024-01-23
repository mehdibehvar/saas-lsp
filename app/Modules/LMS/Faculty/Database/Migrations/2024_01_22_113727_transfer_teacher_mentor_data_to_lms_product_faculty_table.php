<?php

use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\ProductFaculty;
use App\Modules\LMS\Faculty\Enums\Level;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product;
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

        foreach (Product::query()->select(['id', 'teachers', 'mentors'])->cursor() as $product) {
            $firstTeacher = true;
            foreach ($product->teachers ?? [] as $teacher) {
                $share = (int) $teacher['share'];
                $user = User::query()->find($teacher['id'], ['id']);
                if ($user) {
                    if (! $user->faculty) {
                        $level = Level::SENIOR;
                        Log::channel('stderr')->info("teacher with user_id: {$user->id} doesnt level exist for product: {$product->id}");
                    } else {
                        $level = $user->faculty->level;
                    }
                    $level = str($level->name)->lower()->ucfirst()->value();
                    ProductFaculty::query()->create([
                        'product_id' => $product->id,
                        'user_id' => $user->id,
                        'type' => FacultyType::Teacher,
                        'level' => $levelEnum->getCase($level)->getValue(),
                        'is_main' => $firstTeacher,
                        'share' => $share
                    ]);
                    $firstTeacher = false;
                } else {
                    Log::channel('stderr')->info("teacher doesnt exist: {$teacher['id']} for product: {$product->id}");
                }
            }
            foreach ($product->mentors ?? [] as $mentor) {
                $user = User::query()->find($mentor, ['id']);
                if ($user) {
                    if (! $user->faculty) {
                        $level = Level::SENIOR;
                        Log::channel('stderr')->info("mentor with user_id: {$user->id} doesnt level exist for product: {$product->id}");
                    } else {
                        $level = $user->faculty->level;
                    }
                    $level = str($level->name)->lower()->ucfirst()->value();
                    ProductFaculty::query()->create([
                        'product_id' => $product->id,
                        'user_id' => $user->id,
                        'type' => FacultyType::Mentor,
                        'level' => $levelEnum->getCase($level)->getValue(),
                    ]);
                } else {
                    Log::channel('stderr')->info("mentor doesnt exist: {$mentor} for product: {$product->id}");
                }
            }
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
