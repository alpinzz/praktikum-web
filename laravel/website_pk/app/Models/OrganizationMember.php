<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationMember extends Model
{
    protected $fillable = [
        'name',
        'position',
        'photo',
        'order',
        'division_id'
    ];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
