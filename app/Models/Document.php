<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    protected $fillable = [
        'is_safe_for_customer',
        'title',
        'date',
        'type',
        'description',
        'amount',
        'currency',
        'content',
        'file_name',
        'file_location',
        'file_type',
        'file_driver',
        'file_size',
        'file_checksum',
        'delete_at',
    ];

    protected $casts = [
        'is_safe_for_customer' => 'boolean',
        'date' => 'date:Y-m-d',
        'type' => 'string',
        'delete_at' => 'timestamp',
    ];

    protected $attributes = [
        'is_safe_for_customer' => false,
    ];

    protected static function booted(): void
    {
        static::saving(function (Document $document) {

            if (empty($document->title)) {
                $document->title = pathinfo($document->file_name, PATHINFO_FILENAME);
            }
            if (empty($document->date)) {
                $document->date = now();
            }
            if (empty($document->file_driver)) {
                $document->file_driver = config('filesystems.default');
            }
            dd($document->file_driver, $document->file_location,'exists? ' . (false === Storage::disk($document->file_driver)->exists($document->file_location) ? 'nope' : 'YES!'));
            if (empty($document->file_type)) {
                $document->file_type = Storage::disk($document->file_driver)->mimeType($document->file_location);
            }
            if (empty($document->file_size)) {
                $document->file_size = Storage::disk($document->file_driver)->size($document->file_location);
            }
            if (empty($document->file_checksum)) {
                $document->file_checksum = Storage::disk($document->file_driver)->checksum($document->file_location);
            }
        });

        static::deleted(function (Document $document) {
            Storage::disk($document->file_driver)->delete($document->file_location);
        });
    }
}
