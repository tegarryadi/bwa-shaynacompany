<?php

namespace App\Models;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectClient extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'occupation',
        'avatar',
        'logo',
    ];

    public function testimonial(){
    return $this->hasMany(Testimonial::class);
    }
}