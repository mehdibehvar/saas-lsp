<?php

namespace App\Core\GalleryImage\Entities;

use App\Core\Bank\Entities\BankAccount;
use App\Core\Filter\Enums\FilterEntity;
use App\Core\Filter\Enums\AttributeType;
use App\Core\Term\Entities\Term;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GalleryImage extends Model
{
    use HasFactory;

    protected $table = 'core_gallery_images';
    protected $perPage = 20;
    protected $guarded = [];

}
