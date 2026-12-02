<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Analytic extends Model
{
    protected $fillable = ['key', 'user_id', 'product_id', 'metadata'];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public static function track(string $key, ?int $productId = null, array $metadata = []): self
    {
        return self::create([
            'key' => $key,
            'user_id' => Auth::id(),
            'product_id' => $productId,
            'metadata' => $metadata,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}