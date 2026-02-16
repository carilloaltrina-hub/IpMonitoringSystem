<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationInventor extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'name',
        'contact_number',
        'email',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}