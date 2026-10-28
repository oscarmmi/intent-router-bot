<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $chat_turn_id
 * @property string $intent
 * @property float $confidence
 * @property string $handler
 */
class IntentHit extends Model
{
    protected $fillable = [
        'chat_turn_id',
        'intent',
        'confidence',
        'handler',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'float',
        ];
    }

    /** @return BelongsTo<ChatTurn, $this> */
    public function chatTurn(): BelongsTo
    {
        return $this->belongsTo(ChatTurn::class);
    }
}
