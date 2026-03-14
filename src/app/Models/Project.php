<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

        protected $fillable = [
        'company_id',
        'name',
        'description',
        'start_date',
        'end_date'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
