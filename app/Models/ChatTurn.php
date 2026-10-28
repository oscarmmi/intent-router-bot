<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $session_key
 * @property string $role
 * @property string $text
 * @property string|null $intent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, IntentHit> $intentHits
 */
class ChatTurn extends Model
{
    protected $fillable = [
        'session_key',
        'role',
        'text',
        'intent',
    ];

    /** @return HasMany<IntentHit, $this> */
    public function intentHits(): HasMany
    {
        return $this->hasMany(IntentHit::class);
    }
}
