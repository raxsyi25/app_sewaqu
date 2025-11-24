<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'brand', 'spec', 'stock', 'price_per_day', 
        'photo_path', 'harga_asli', 'deskripsi'
    ];

    protected $casts = [
        'spec' => 'array',
        'photo_path' => 'array'
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Accessor untuk handle data lama yang masih string
    public function getSpecAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }
        
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    public function getPhotoPathAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }
        
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    // Method untuk mendapatkan foto pertama
    public function getFirstPhotoAttribute()
    {
        $photos = $this->photo_path;
        return is_array($photos) && count($photos) > 0 ? $photos[0] : null;
    }
}