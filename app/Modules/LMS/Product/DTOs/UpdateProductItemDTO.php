<?php

namespace App\Modules\LMS\Product\DTOs;
use Illuminate\Http\Request;

class UpdateProductItemDTO
{
    public string $title;
    public string $description;
    public bool $is_demo;

    public static function fromRequest(Request $request):UpdateProductItemDto
    {
        $updateProductItem = new UpdateProductItemDto();
        $updateProductItem->title = (string)$request->get('title');
        $updateProductItem->description = (string)$request->get('description');
        $updateProductItem->is_demo = (bool)$request->has('is_demo');
        return $updateProductItem;
    }
    public function validate():array
    {
        $errors = [];
        if(empty($this->title))
        {
            $errors['title'][]="عنوان محصول نمی تواند خالی باشد";
        }
        return  $errors;
    }
}
