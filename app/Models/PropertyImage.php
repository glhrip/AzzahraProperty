<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    protected $table = 'property_images';
    protected $fillable = [
        'id_property',
        'image_path'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'id_property', 'id_product');
    }

    public $timestamps = false;
}