<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentationComment extends Model
{
    protected $fillable = [
        'documentation_id',
        'user_id',
        'comment',
    ];

    public function documentation()
    {
        return $this->belongsTo(Documentation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
