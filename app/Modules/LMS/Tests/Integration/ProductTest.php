<?php

namespace App\Modules\LMS\Tests\Integration;
use Tests\TestCase;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use Illuminate\Support\Collection;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;

class ProductTest extends TestCase
{
    use InteractsWithDatabase;
    use DatabaseTransactions;

    /** @test */
    public function creating_a_product():void
    {
        //arrange
        $product = Product::factory()->make();

        //act
        $product->save();

        //assert
        $this->assertDatabaseHas($product->getTable(),[
            'slug' => $product->slug
        ]);
    }

    /** @test */
    public function get_on_sales_products():void
    {
        //arrange
        $product=Product::factory()
            ->create([
            'is_on_sale' => 1,
        ]);

        //act
        /** @var Collection $onSaleProducts */
        $onSaleProducts = Product::getOnSaleProducts();

        //assert
        $this->assertTrue($onSaleProducts->contains(function(Product $fetchedProduct)use($product){
            return $fetchedProduct->id === $product->id;
        }));
    }

    /** @test */
    public function can_fetch_up_coming_webinar():void
    {
        //arrange
        $webinar = Product::factory()
            ->create([
            'type' => ProductType::OnlineWebinar,
            'is_on_sale' => 1,
            'starts_at' => Carbon::now()->addHour()
        ]);
        $otherProducts = Product::factory()->count(2)->create();

        //act
        $upcomingWebinar = Product::getUpcomingWebinar();

        //assert
        $this->assertEquals($webinar->getKey(),$upcomingWebinar->getKey());
    }

    /** @test */
    public function can_have_product_items():void
    {
        //arrange
        $product = Product::factory()->create();
        $productItems = ProductItem::factory()->count(5)->create();
        $firstProductItem = $productItems->first();
        //act
        $product->items()->saveMany($productItems);

        //assert
        $this->assertTrue($product->items->contains(function(ProductItem $productItem)use($firstProductItem){
            return $firstProductItem->getKey() === $productItem->getKey();
        }));
        $this->assertEquals($productItems->count(),$product->items->count());
    }

    /** @test */
    public function adding_mentor():void
    {
        //arrange
        $product = Product::factory()->create();
        $mentor = User::factory()->create();

        //act
        $product->addMentor($mentor->getKey());

        //assert
        $this->assertContains($mentor->getKey(),$product->faculty['mentors']);
    }

    /** @test */
    public function not_possible_to_add_already_added_mentor():void
    {
        //arrange
        $product = Product::factory()->create();
        $mentor = User::factory()->create();
        $product->addMentor($mentor->getKey());
        try {
            //act
            $product->addMentor($mentor->getKey());
        }catch (\Exception $exception)
        {
            //assert
            $this->assertInstanceOf(ProductApplicationException::class,$exception);
            $this->assertEquals(ProductApplicationException::MENTOR_ALREADY_EXISTS,$exception->getMessage());
            return;
        }
        $this->fail('The mentor which has already been added, added!');
    }

    /** @test */
    public function removing_mentor():void
    {
        //arrange
        $product = Product::factory()->create();
        $mentor = User::factory()->create();
        $product->addMentor($mentor->getKey());

        //act
        $product->removeMentor($mentor->getKey());

        //assert
        $this->assertNotContains($mentor->getKey(),$product->faculty['mentors']);
    }

}
