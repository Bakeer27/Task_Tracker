<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id', 'title', 'priority', 'status'];

    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'priority' => $this->priority,
            'status' => $this->status,
            'createdAt' => $this->created_at?->toJSON(),
        ];
    }

    public static function generateId(): string
    {
        $max = static::query()
            ->selectRaw("MAX(CAST(SUBSTRING(id, 5) AS UNSIGNED)) as max_num")
            ->value('max_num');

        $next = ((int) $max ?: 1000) + 1;

        return 'TSK-'.$next;
    }
}
