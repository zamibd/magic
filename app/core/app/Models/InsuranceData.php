<?php

namespace App\Models;

use App\Constants\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class InsuranceData extends Model
{
    protected $casts = [
        'user_data' => 'object',
    ];

    protected $appends = ['status_badge'];

    public function organization()
    {
        return $this->belongsTo(InsuranceOrganization::class, 'org_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function scopePending($query)
    {
        return $query->where('status', Status::INSURANCE_PENDING);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', Status::INSURANCE_COMPLETED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', Status::INSURANCE_CANCELED);
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(function () {
            $html = '';
            if ($this->status == Status::INSURANCE_PENDING) {
                $html = '<span class="badge badge--warning">' . trans('Pending') . '</span>';
            } elseif ($this->status == Status::INSURANCE_COMPLETED) {
                $html = '<span class="badge badge--success">' . trans('Completed') . '</span>';
            } elseif ($this->status == Status::INSURANCE_CANCELED) {
                $html = '<span><span class="badge badge--danger">' . trans('Canceled') . '</span>';
            }
            return $html;
        });
    }
}
