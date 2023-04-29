<?php

namespace App\Modules\Messenger\Conversation\Database\factories;

use App\Modules\Messenger\Conversation\Enums\ConversationType;
use App\Modules\Messenger\Conversation\Entities\Conversation;
use App\Modules\User\Models\User;
use function fake;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Modules\User\Models\User>
 */
class ConversationFactory extends Factory
{
    protected $model = Conversation::class;

    /**
     * @throws \Exception
     */
    public function definition()
    {
        return [
            'name' => 'گروه آموزش '.fake()->word(),
            'image' => fake()->imageUrl(500, 500),
            'type' => ConversationType::Group->value,
            // 'creator_id' => User::factory()->create()->id,
            'product_id' => random_int(1, 1000),
        ];
    }
}
