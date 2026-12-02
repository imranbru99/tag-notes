<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TagNote extends Model
{
    protected $table = 'tag_notes';

    protected $fillable = ['title', 'tag_a', 'tag_b', 'body', 'favorite'];

    protected $casts = ['favorite' => 'boolean'];
}
