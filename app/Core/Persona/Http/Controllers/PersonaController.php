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

namespace App\Core\Persona\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Persona\Criterias\PersonaSearchCriteria;
use App\Core\Persona\Entities\Persona;
use App\Core\Persona\Http\Filters\PersonaFilter;
use App\Core\Persona\Repositories\PersonaRepository;
use App\Core\Persona\Utilities\PersonaUtility;
use App\Core\Persona\Validators\PersonaQuizValidator;
use App\Core\Persona\Validators\PersonaValidator;
use App\Core\Quiz\Entities\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PersonaController
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {
    }

    public function list(Request $request)
    {
        $personas = (new PersonaFilter())
            ->with(['media'])
            ->search($request->get('s'))
            ->status($request->get('status'))
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        return WebResponse::view(
            'modules.core.persona.list',
            compact('personas')
        );
    }

    public function add()
    {
        return WebResponse::view('modules.core.persona.form');
    }

    public function edit(Persona $persona)
    {
        return WebResponse::view('modules.core.persona.form', compact('persona'));
    }

    public function createOrUpdate(Request $request, Persona $persona)
    {
        $personaValidator = PersonaValidator::validateOrFail($request->all());

        $persona->name        = $personaValidator->get('name');
        $persona->public_name = $personaValidator->get('public_name');
        $persona->description = $personaValidator->get('description');
        $persona->is_active   = $personaValidator->get('is_active') ? 1 : 0;
        $persona->save();

        if ($personaValidator->get('unique_id')) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $personaValidator->get('unique_id'),
                entityId: $persona->getKey(),
                entityType: $persona->getMorphClass(),
            ));
        }
        //        $fileData = json_decode($personaValidator->get('image'), true);
        //        if ($fileData) {
        //            $fileData['entity_type'] = $persona->getMorphClass();
        //            $fileData['entity_id']   = $persona->getKey();
        //            $image                   = Attachment::createOrUpdate($fileData, $persona->name);
        //
        //            $persona->image = $image->url ?? null;
        //            $persona->save();
        //            $persona->attachments()->sync($image);
        //        }

        return JsonResponse::success('پرسونا با موفقیت ذخیره شد.');
    }

    public function delete(Persona $persona)
    {
        $persona->delete();

        return JsonResponse::success('پرسونا با موفقیت حذف شد.');
    }

    public function showQuiz(Persona $persona)
    {
        $questions = PersonaUtility::getPersonaQuestions();
        $answers   = $persona->persona_answers->personaAnswers;

        return WebResponse::view('modules.core.persona.quiz', compact('questions', 'persona', 'answers'));
    }

    public function storeQuiz(Request $request, Persona $persona): RedirectResponse
    {
        $quizValidator = PersonaQuizValidator::validateOrFail($request->all());

        $quiz      = Quiz::query()->where('entity_type', '=', 'core_personas')->first();
        $questions = $quiz->questions;

        // [AnswersShape(['int' => "array|string", '21' => [1,2], '34' => "descriptive text"])]
        $persona->persona_answers = PersonaUtility::parsePersonaAnswers($quizValidator->get('answers'));
        $persona->save();

        return WebResponse::redirectSuccess('core.persona.list', 'اطلاعات شما با موفقیت ثبت شد.');
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key       = $request->get('key', 'id');
        $value     = $request->get('value', 'name');

        $data = resolve(PersonaRepository::class)
            ->pushCriteria(new PersonaSearchCriteria($searchKey))
            ->isActive()
            ->paginate(
                $request->get('p', config('pagination.default_per_page')),
                ["{$key} as key", "{$value} as value"]
            )
        ;

        return JsonResponse::success('', compact('data'));
    }
}
