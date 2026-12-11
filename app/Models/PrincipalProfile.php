<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrincipalProfile extends Model
{
    protected $table = 'principal_profile';

    protected $fillable = [
        'name',
        'title',
        'photo',
        'bio',
        'message',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
