<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Http\Request;

class ProductEditorController extends Controller
{
    public function editor(Request $request, Product $product)
    {
        //TODO: Gather all headings, chapters, items nested
        $allItems = $this->getAllItems($product);

        //TODO: Gather the finial assessment
        $assessment = $this->getAssessment();

        return JsonResponse::success('', $allItems);
    }


    public function addAttachment()
    {

    }

    public function remove()
    {

    }

    public function updateItem()
    {

    }

    public function sort()
    {

    }

    public function addAssessment()
    {

    }

    public function searchThroughTheChapters()
    {

    }

    public function generateFakeEditorData()
    {

    }

    private function getAllItems(Product $product): array
    {
        $productItems = $product->items()->get();
        $headings = ProductItem::query()->where('product_id', $product->id)->where('type', ProductItemType::Heading)->whereNull('root_item')->get()->toArray();
        $nextHeading = null;
        $items = [];
        $stats = [
            'headings_count' => count($headings),
            'chapters_count' => 0,
            'items_count' => 0,
            'katas_count' => 0,
            'quiz_count' => 0,
            'webinars_count' => 0,
            'videos_count' => 0,
        ];

        foreach ($productItems as $item) {
            if ($item->type == ProductItemType::Heading) {
                $nextHeading = next($headings);
                $item['chapters'] = $this->getChaptersOfHeading($product, $item, $nextHeading, $stats);
                $items['headings'][] = $item;

                $stats['chapters_count'] += count($item['chapters']);
            }
        }

        $items['stats'] = $stats;

        return $items;
    }

    private function getChaptersOfHeading(Product $product, ProductItem $item, $nextHeading, &$stats): array
    {
        $chaptersOfHeading = ProductItem::where('product_id', $product->id)
            ->where('type', ProductItemType::Chapter)
            ->where('order', '>', $item->order);
        if (!is_bool($nextHeading)) {
            $chaptersOfHeading = $chaptersOfHeading->where('order', '<', $nextHeading['order'])->orderBy('order')->get()->toArray();
        } else {
            $chaptersOfHeading = $chaptersOfHeading->orderBy('order')->get()->toArray();
        }

        foreach ($chaptersOfHeading as $key => $chapter) {
            $chaptersOfHeading[$key]['items'] = $this->getItemsOfChapter($product, $chapter);
            $stats['items_count'] += count($chaptersOfHeading[$key]['items']);

            $this->getDifferentItemsCount($chaptersOfHeading[$key]['items'], $stats);
        }

        return $chaptersOfHeading;
    }

    private function getDifferentItemsCount(array $items, &$stats)
    {
        foreach ($items as $productItem) {
            switch ($productItem['type']) {
                case ProductItemType::Webinar->value:
                    $stats['webinars_count'] += 1;
                    break;
                case ProductItemType::Quiz->value :
                    $stats['quiz_count'] += 1;
                    break;
                case ProductItemType::Kata->value :
                    $stats['katas_count'] += 1;
                    break;
                case ProductItemType::Video->value :
                    $stats['videos_count'] += 1;
                    break;
            };
        }
    }

    private function getItemsOfChapter(Product $product, array $chapter): array
    {
        return ProductItem::where('product_id', $product->id)->where('parent_id', $chapter['id'])->get()->toArray();
    }

    private function getAssessment(): array
    {
        return [];
    }
}
