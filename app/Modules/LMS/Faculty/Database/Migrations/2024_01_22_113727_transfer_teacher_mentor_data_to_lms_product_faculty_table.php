<?php

use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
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

        foreach (DB::table('lms_products')->select(['id', 'teachers', 'mentors'])->cursor() as $product) {
            $firstTeacher = true;
            $this->transferTeacher($levelEnum, $product, $firstTeacher);
            $this->transferMentor($levelEnum, $product);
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

    private function transferTeacher(ReflectionEnum $levelEnum, $product, bool $firstTeacher)
    {
        foreach (json_decode($product->teachers, true) ?? [] as $teacher) {
            $share = (int) $teacher['share'];
            $user = DB::table('users')->find($teacher['id'], ['id']);
            if ($user) {
                $faculty = DB::table('lms_faculty')->where('user_id', $user->id)->first();
                if (! $faculty) {
                    $level = 'Senior';
                    Log::channel('stderr')->info("teacher with user_id: {$user->id} doesnt level exist for product: {$product->id}");
                } else {
                    $level = [
                        1 => 'Junior',
                        2 => 'Medior',
                        3 => 'Senior',
                    ][$faculty->level];
                }
                $level = str($level)->lower()->ucfirst()->value();
                DB::table('lms_product_faculty')->insert([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'type' => FacultyType::Teacher,
                    'level' => $levelEnum->getCase($level)->getValue(),
                    'is_main' => $firstTeacher,
                    'share' => $share,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $firstTeacher = false;
            } else {
                Log::channel('stderr')->info("teacher doesnt exist: {$teacher['id']} for product: {$product->id}");
            }
        }
    }

    private function transferMentor(ReflectionEnum $levelEnum, $product)
    {
        foreach (json_decode($product->mentors, true) ?? [] as $mentor) {
            $user = DB::table('users')->find($mentor, ['id']);
            if ($user) {
                $faculty = DB::table('lms_faculty')->where('user_id', $user->id)->first();
                if (! $faculty) {
                    $level = 'Senior';
                    Log::channel('stderr')->info("teacher with user_id: {$user->id} doesnt level exist for product: {$product->id}");
                } else {
                    $level = [
                        1 => 'Junior',
                        2 => 'Medior',
                        3 => 'Senior',
                    ][$faculty->level];
                }
                $level = str($level)->lower()->ucfirst()->value();
                DB::table('lms_product_faculty')->insert([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'type' => FacultyType::Mentor,
                    'level' => $levelEnum->getCase($level)->getValue(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                Log::channel('stderr')->info("mentor doesnt exist: {$mentor} for product: {$product->id}");
            }
        }
    }
};
