<?php

namespace App\Modules\Assessment\Kata\Controller\Panel;

use App\Core\Http\Request;
use App\Core\Http\ResponseFactory;
use App\Http\Controllers\Controller;
use App\Modules\Assessment\Kata\Models\KataDifficultyLevel;
use App\Modules\Assessment\Kata\Models\Question;
use App\Modules\Product\Exceptions\CouldNotFindProductItem;
use App\Modules\Product\Models\Product\ProductItem;
use Symfony\Component\HttpFoundation\Response;

class PanelQuestionController extends Controller
{
    public function form(Request $request, $item_id): Response
    {
        $productItem = ProductItem::with('product')->find($item_id);
        if (!$productItem) {
            throw CouldNotFindProductItem::withId($item_id);
        }
        $kata = $productItem->kataQuestion;
        return ResponseFactory::view('app.assessment.kata.form', compact('productItem', 'kata'));
    }

    public function store(Request $request, $item_id): Response
    {
        $errors = $this->validateQuestionForm($request);
        if (count($errors) > 0) {
            return ResponseFactory::ajax(array_pop($errors), 422);
        }
        /**
         * @var $productItem ProductItem
         */
        $productItem = ProductItem::find($item_id);
        if (!$productItem) {
            throw CouldNotFindProductItem::withId($item_id);
        }
        $question = Question::where('product_item_id', $productItem->id)
            ->where('product_id', $productItem->product->id)->first();
        if($question){
            $question->questions = [[
                'question' =>$request->get('question'),
                'correct_answer' => $request->get('correct_answer'),
                'difficulty_level' => $request->get('difficulty_level'),
                'xp' => $request->get('max_score'),
            ]];
            $question->answer_time += intval($request->get('answer_time')) * 60 ; // to seconds
            $question->save();
            return ResponseFactory::ajax('سوال با موفقیت ایجاد شد');
        }

        $question = Question::new(
            $productItem,
            current_user(),
            [[
                'question' =>$request->get('question'),
                'correct_answer' => $request->get('correct_answer'),
                'difficulty_level' => $request->get('difficulty_level'),
                'xp' => $request->get('max_score'),
            ]],
            intval($request->get('answer_time')) * 60, // to seconds
            boolval($request->get('has_score')),
            intval($request->get('max_score'))
        );
        $question->save();
        return ResponseFactory::ajax('سوال با موفقیت ایجاد شد');
    }

    public function update(Request $request, $item_id): Response
    {
        $errors = $this->validateQuestionForm($request);
        if (count($errors) > 0) {
            return ResponseFactory::ajax(array_pop($errors), 422);
        }
        $productItem = ProductItem::find($item_id);
        if (!$productItem) {
            throw CouldNotFindProductItem::withId($item_id);
        }
        $productItem->kataQuestion->update([
            'question' => strval($request->get('question')),
            'correct_answer' => strval($request->get('correct_answer')),
            'difficulty_level' => KataDifficultyLevel::from_string($request->get('difficulty_level')),
            'answer_time' => intval($request->get('answer_time')),
            'has_score' => boolval($request->get('has_score')),
            'max_score' => boolval($request->get('has_score')) ? intval($request->get('max_score')):0
        ]);
        return ResponseFactory::ajax('سوال با موفقیت به روز رسانی شد');
    }

    private function validateQuestionForm(Request $request): array
    {
        $errors = [];
        if (empty($request->get('question'))) {
            $errors[] = 'عنوان سوال الزامی می باشد';
        }
        if (empty($request->get('correct_answer'))) {
            $errors[] = 'جواب سوال الزامی می باشد';
        }
        if (empty($request->get('answer_time'))) {
            $errors[] = 'مدت زمان پاسخ دهی الزامی می باشد';
        }
        if (intval($request->get('has_score')) && intval($request->get('max_score')) == 0) {
            $errors[] = 'سوال با قابلیت تصحیح باید نمره داشته باشد.';
        }
        return $errors;
    }


}
