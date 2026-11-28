<?php

namespace App\Models;

use App\Enums\CatalogType;
use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Catalog extends Model
{
    use SoftDeletes, HasUuids, HasSortOrder;

    public const DISK = 'public';

    protected $fillable = [
        'title', 'slug', 'type', 'description', 'file', 'file_name', 'file_size', 'mime_type',
        'cover_image', 'product_id', 'download_count', 'sort_order', 'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => CatalogType::class,
            'file_size' => 'integer',
            'download_count' => 'integer',
            'status' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->slug = filled($model->slug) ? hcGetSlug($model->slug) : hcGetSlug($model->title);

            if ($model->isDirty('file') && $model->file && Storage::disk(self::DISK)->exists($model->file)) {
                $disk = Storage::disk(self::DISK);
                $model->file_size = $disk->size($model->file);
                $model->mime_type = $disk->mimeType($model->file) ?: null;
                $model->file_name ??= basename($model->file);
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function extension(): string
    {
        return strtoupper(pathinfo($this->file, PATHINFO_EXTENSION));
    }

    public function humanSize(): ?string
    {
        if (! $this->file_size) {
            return null;
        }
        // Plain formatter: Number::fileSize() needs the intl extension.
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = (float) $this->file_size;
        $i = 0;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, $i ? 1 : 0) . ' ' . $units[$i];
    }

    public function downloadName(): string
    {
        $ext = pathinfo($this->file, PATHINFO_EXTENSION);

        return $this->slug . ($ext ? ".{$ext}" : '');
    }
}
