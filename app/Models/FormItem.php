<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormItem extends Model
{
    protected $fillable = ['form_template_id', 'urutan', 'nama'];
}
