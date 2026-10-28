<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $question
 * @property string $answer
 * @property array<int, string> $keywords
 */
class FaqArticle extends Model
{
    protected $fillable = [
        'question',
        'answer',
        'keywords',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
        ];
    }
}
