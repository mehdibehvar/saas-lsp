<?php

namespace Modules\LMS\DTOs;

class UpdateProductItemDTO
{
    public string $title;
    public string $description;
    public bool $is_demo;

    public static function fromRequest(Request $request):UpdateProductItemDto
    {
        $update_product_item = new UpdateProductItemDto();
        $update_product_item->title = (string)$request->request->get('title');
        $update_product_item->description = (string)$request->request->get('description');
        $update_product_item->is_demo = (bool)$request->request->has('is_demo');
        return $update_product_item;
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
