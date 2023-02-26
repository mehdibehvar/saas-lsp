<?php

namespace App\Modules\LMS\Assessment\Http\Controllers\Kata;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Assessment\Entities\Kata\Question;
use App\Modules\LMS\Assessment\Enums\KataDifficultyLevel;
use App\Modules\LMS\Assessment\Validators\Kata\StoreQuestionValidator;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Illuminate\Http\Request;

class PanelQuestionController extends Controller
{
    public function index(Request $request)
    {

    }

    public function form(Request $request, $itemId)
    {
        $productItem = ProductItem::with('product')->find($itemId);
        if (!$productItem) {
            throw ProductItemApplicationException::couldNotFindProductItem();
        }

        $kata = $productItem->kataQuestion;
        return WebResponse::view('app.assessment.kata.form', compact('productItem', 'kata'));
    }

    public function store(Request $request, ProductItem $productItem)
    {
        $storeQuestionValidator = StoreQuestionValidator::validateOrFail($request->all());

        $question = Question::where('product_item_id', $productItem->id)
            ->where('product_id', $productItem->product->id)->first();
        if ($question) {
            $question->questions = [[
                'question' => $storeQuestionValidator->get('question'),
                'correct_answer' => $storeQuestionValidator->get('correct_answer'),
                'difficulty_level' => $storeQuestionValidator->get('difficulty_level'),
                'xp' => $storeQuestionValidator->get('max_score'),
            ]];
            $question->answer_time += intval($storeQuestionValidator->get('answer_time')) * 60; // to seconds
            $question->save();

            return JsonResponse::success('سوال با موفقیت ایجاد شد');
        }

        $question = Question::new(
            $productItem,
            UserService::user(),
            [[
                'question' => $storeQuestionValidator->get('question'),
                'correct_answer' => $storeQuestionValidator->get('correct_answer'),
                'difficulty_level' => $storeQuestionValidator->get('difficulty_level'),
                'xp' => $storeQuestionValidator->get('max_score'),
            ]],
            intval($storeQuestionValidator->get('answer_time')) * 60, // to seconds
            boolval($storeQuestionValidator->get('has_score')),
            intval($storeQuestionValidator->get('max_score'))
        );
        $question->save();

        return JsonResponse::success('سوال با موفقیت ایجاد شد');
    }

    public function update(Request $request, ProductItem $productItem)
    {
        $updateQuestionValidator = StoreQuestionValidator::validateOrFail($request->all());

        $productItem->kataQuestion->update([
            'question' => strval($updateQuestionValidator->get('question')),
            'correct_answer' => strval($updateQuestionValidator->get('correct_answer')),
            'difficulty_level' => KataDifficultyLevel::from($updateQuestionValidator->get('difficulty_level')),
            'answer_time' => intval($updateQuestionValidator->get('answer_time')),
            'has_score' => boolval($updateQuestionValidator->get('has_score')),
            'max_score' => boolval($updateQuestionValidator->get('has_score')) ? intval($updateQuestionValidator->get('max_score')) : 0
        ]);

        return JsonResponse::success('سوال با موفقیت به روز رسانی شد');
    }

    public function answerSheets(Request $request)
    {

    }
}
