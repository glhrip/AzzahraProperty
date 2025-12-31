<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PropertyImage;

class Property extends Model
{
    protected $table = 'property';
    protected $primaryKey = 'id_product';
    public $timestamps = false;

    protected $fillable = [
        'nama_property',
        'lokasi_property',
        'status',
        'tipe_property',
        'jumlah_kamar',
        'harga_property',
        'harga_sewa',
        'okupansi',
        'deskripsi'
    ];

    protected $casts = [
        'harga_property' => 'float',
        'harga_sewa'     => 'integer',
        'jumlah_kamar'   => 'integer',
        'okupansi'       => 'integer',
    ];

    /* ===== HITUNGAN ===== */

    public function getIncomeBulananAttribute()
    {
        return $this->jumlah_kamar * $this->harga_sewa * ($this->okupansi / 100);
    }

    public function getProfitBulananAttribute()
    {
        return $this->income_bulanan * 0.7; // 30% operasional
    }

    public function getRoiTahunanAttribute()
    {
        return ($this->profit_bulanan * 12 / $this->harga_property) * 100;
    }

    public function getBepAttribute()
    {
        return $this->harga_property / ($this->profit_bulanan * 12);
    }
    
    public function images()
    {
        return $this->hasMany(PropertyImage::class, 'id_property', 'id_product');
    }
}
