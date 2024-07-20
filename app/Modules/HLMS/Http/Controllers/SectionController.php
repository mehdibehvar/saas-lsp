<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Quiz\Entities\Quiz;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Section;
use App\Modules\HLMS\Validators\SectionValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController
{
    public function edit(Section $section)
    {
        $lesson = $section->lesson;
        $module = $section->lesson->module;
        $course = $section->lesson->module->course;

        /** @var Quiz $quiz */
        $quiz = Quiz::query()->where('entity_type', '=', 'hlms_sections')
            ->where('entity_id', '=', $section->id)->first();
        $questions = $quiz?->questions->sortByDesc('created_at');

        return WebResponse::view(
            'modules.hlms.section.edit',
            compact('section', 'lesson', 'module', 'course', 'questions')
        );
    }

    public function createOrUpdate(Request $request, Section $section, MediaService $mediaService)
    {
        $validator = SectionValidator::validateOrFail($request->all());
        $data = $validator->only([
            'lesson_id', 'name_en',
            'name_fa', 'content', 'is_active',
        ]);
        $inCourseScreen = !$section->exists;

        $section->created_by = Auth::user()->id;
        $section->lesson_id = $data['lesson_id'];
        $section->name_en = $data['name_en'];
        $section->name_fa = $data['name_fa'];
        $section->content = $data['content'] ? str_replace(['<p>&nbsp;</p>'], '', $data['content']) : null;
        $section->order = $section->order ?? Section::getNextOrder($data['lesson_id']);
        $section->is_active = isset($data['is_active']);
        $section->save();

        if (!$inCourseScreen) {
            return JsonResponse::success('محتوا مورد نظر با موفقیت ذخیره شد.');
        }
        $html = Course::getCourseContent(
            $section->lesson->module->course,
            $section->lesson->module_id,
            $section->lesson_id,
            $section->id
        );

        if (null !== $validator->get('unique_id')) {
            $mediaService->assignToModel(
                new AssignMediaToModelDTO(
                    uniqueId: $validator->get('unique_id'),
                    entityId: $section->id,
                    entityType: $section->getMorphClass(),
                )
            );
        }

        return JsonResponse::success(
            'محتوا مورد نظر با موفقیت ذخیره شد.',
            compact('html')
        );
    }

    public function delete(Section $section)
    {
        $section->delete();
        $html = Course::getCourseContent($section->lesson->module->course, $section->lesson->module_id, $section->lesson_id);

        return JsonResponse::success(
            'محتوا حذف شد.',
            compact('html')
        );
    }
}
