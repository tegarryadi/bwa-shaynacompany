<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'phone_number',
        'brief',
        'budget',
        'email',
        'meeting_at',
        'product_id',
    ];

    protected $casts = [
        'meeting_at' => 'date',
    ];

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }

}