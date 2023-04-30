<?php

namespace App\Modules\LMS\Tests\Integration;
use Tests\TestCase;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;

class ProductItemTest extends TestCase
{
    /** @test */
    public function publish_a_product_item():void
    {

        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create([
            'type' => ProductItemType::Webinar
        ]);

        //act

        $productItem->togglePublish();

        //assert

        $this->assertTrue($productItem->isPublished());


    }

    /** @test */
    public function unpublish_a_product_item():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create(['published_at' => Carbon::now()]);

        //act

        $productItem->togglePublish();

        //assert

        $this->assertFalse($productItem->isPublished());
    }

    /** @test */
    public function schedule_a_product_item_for_publish():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create(['type' => ProductItemType::Text]);

        //act
        $productItem->scheduleFor(Carbon::now()->addMonth());

        //assert
        $this->assertTrue($productItem->isScheduled());
    }

    /** @test */
    public function throw_an_exception_if_product_item_is_scheduled_for_now_or_past():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create();
        $attachment = Attachment::factory()->create([
            'created_by' => User::factory()->create()->getKey(),
        ]);
        $productItem->attachments()->sync($attachment);
        try {
            //act
            $productItem->scheduleFor(Carbon::now()->subDay());
        }catch (\Exception $exception)
        {
            //assert
            $this->assertInstanceOf(\RuntimeException::class,$exception);
            return;
        }
        $this->fail('The product item has been scheduled for past.');

    }

    /** @test */
    public function add_attachment():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create();
        $expectedAttachment = Attachment::factory()->create([
            'created_by' => User::factory()->create()->getKey(),
        ]);

        //act
        $productItem->addAttachment($expectedAttachment);

        //assert
        $this->assertTrue($productItem->attachments->contains(function (Attachment $attachment)use($expectedAttachment){
            return $attachment->getKey() === $expectedAttachment->getKey();
        }));
    }

    /** @test */
    public function removing__an_attachment():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create();
        $expectedAttachment = Attachment::factory()->create([
            'created_by' => User::factory()->create()->getKey(),
        ]);
        $productItem->addAttachment($expectedAttachment);


        //act
        $productItem->removeAttachment($expectedAttachment->getKey());

        //assert
        $this->assertFalse($productItem->attachments->contains(function (Attachment $attachment)use($expectedAttachment){
            return $attachment->getKey() === $expectedAttachment->getKey();
        }));
    }

    /** @test */
    public function adding_main_video():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create();
        $mainVideo = Attachment::factory()->create([
            'type' => AttachmentType::MAIN_VIDEO,
            'created_by' => User::factory()->create()->getKey(),
        ]);

        //act
        $productItem->addAttachment($mainVideo);

        //assert
        $this->assertTrue($productItem->hasMainVideo());
    }

    /** @test */
    public function throw_an_exception_on_adding_main_video_if_it_has_already_been_added():void
    {
        //arrange
        /** @var ProductItem $productItem */
        $productItem = ProductItem::factory()->create();
        $mainVideo = Attachment::factory()->create([
            'type' => AttachmentType::MAIN_VIDEO,
            'created_by' => User::factory()->create()->getKey(),
        ]);
        $productItem->addAttachment($mainVideo);
        $anotherMainVideo = Attachment::factory()->create([
            'type' => AttachmentType::MAIN_VIDEO,
            'created_by' => User::factory()->create()->getKey(),
        ]);
        try {
            //act
            $productItem->addAttachment($anotherMainVideo);
        }catch (\Exception $exception)
        {
            //assert
            $this->assertInstanceOf(ProductItemApplicationException::class,$exception);
            return;
        }
        $this->fail('Main video has been overwritten!');

    }
}
