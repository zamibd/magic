<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use GlobalStatus;

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }
}
