<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionItem extends Model
{
    protected $fillable = ['submission_id', 'form_item_id', 'urutan', 'nama', 'status', 'keterangan'];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
