<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property mixed $user_id
 * @property string $filepath
 */
class Image extends Model
{
    //
    protected $fillable = ['filepath', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
