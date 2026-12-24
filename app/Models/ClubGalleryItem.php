<?php

namespace App\Models;

use App\Traits\BelongsToClub;
use Illuminate\Database\Eloquent\Model;

class ClubGalleryItem extends Model
{
    use BelongsToClub;

    protected $fillable = [
        'club_id',
        'title',
        'caption',
        'media_type',
        'file_path',
        'file_mime',
        'embed_provider',
        'embed_url',
        'embed_width',
        'embed_height',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
