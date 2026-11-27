<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormTemplate extends Model
{
    protected $fillable = ['kode', 'nama', 'deskripsi'];

    public function items()
    {
        return $this->hasMany(FormItem::class)->orderBy('urutan');
    }

    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}
