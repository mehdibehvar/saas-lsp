<?php

namespace App\Modules\LMS\Product\DTOs;

use App\Modules\LMS\DTOs\Request;

class AddProductDTO
{
    public string $type;
    public string $title;
    public string $slug;
    public string $starts_at;
    public bool $is_private;
    public int $category_id;
    public array $pre_reqs;
    public array $tags;
    public int $estimated_time;
    public int $teacher_id;
    public int $teacher_share;
    public int $price;
    public string $status;
    public int $prepayment;
    public int $installment_count;
    public int $demo_items;
    public int $created_by;

    public static function fromRequest(Request $request): AddProductDTO
    {
        $add_product_dto = new AddProductDTO();
        $add_product_dto->type = (string)$request->request->get('type');
        $add_product_dto->title = (string)$request->request->get('title');
        $add_product_dto->slug = (string)$request->request->get('slug');
        $add_product_dto->starts_at = (string)$request->request->get('starts_at');
        $add_product_dto->is_private = (bool)$request->request->get('is_private');
        $add_product_dto->category_id = $request->request->get('category_id')[0];
        $add_product_dto->pre_reqs = (array)$request->request->get('pre_reqs');
        $add_product_dto->tags = (array)$request->request->get('tags');
        $add_product_dto->estimated_time = (int)$request->request->get('estimated_time');
        $add_product_dto->teacher_id = (int)$request->request->get('teacher_id');
        $add_product_dto->teacher_share = (int)$request->request->get('teacher_share');
        $add_product_dto->price = (int)$request->request->get('price');
        $add_product_dto->status = (int)$request->request->get('status');
        $add_product_dto->prepayment = (int)$request->request->get('prepayment');
        $add_product_dto->installment_count = (int)$request->request->get('installment_count');
        $add_product_dto->demo_items = (int)$request->request->get('demo_items');
        $add_product_dto->created_by = (int)$request->request->get('created_by');

        return  $add_product_dto;
    }

    public function validate():array
    {
        $errors = [];
        if(empty($this->title))
        {
            $errors['title'][]="عنوان محصول نمی تواند خالی باشد";
        }
        if(empty($this->slug))
        {
            $errors['title'][]="اسلاگ محصول نمی تواند خالی باشد";
        }
        return  $errors;
    }
}
