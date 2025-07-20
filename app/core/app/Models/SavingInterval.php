<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\ApiQuery;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class SavingInterval extends Model
{
    use GlobalStatus, ApiQuery;

    // scope 
    public function scopeActive($query)
    {
        return $query->where('status', Status::ENABLE);
    }
}
