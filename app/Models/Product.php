<?php

namespace App\Models;

use App\Models\User;
use App\Models\Posisi;
use App\Models\Vendor;
use App\Models\Asal_barang;
use App\Models\Jenis_barang;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'jenis_barang_id',
        'asal_barang_id',
        'vendor_id',
        'posisi_id',
        'nama',
        'barcode',
        'qty',
        'sn',
        'image',
        'keterangan',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function jenisBarang()
    {
        return $this->belongsTo(Jenis_barang::class);
    }
    public function asalBarang()
    {
        return $this->belongsTo(Asal_barang::class);
    }
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function posisi()
    {
        return $this->belongsTo(Posisi::class);
    }
}
