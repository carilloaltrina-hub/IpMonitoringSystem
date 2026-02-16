<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    // Fields that can be mass-assigned
    protected $fillable = [
        'title',
        'category',
        'year_developed',
        'description',
        'drive_link',
        'document_file',
        'status',
        'college_unit',
        'owner',
        'transfer_plan',
        'adopters',
        'transfer_status',
        'ip_type',
        'ip_status',
        'registration_no',
        'commercialization_status',
        'user_id',
    ];

    // Relationships - one application has many...
    public function classifications()
    {
        return $this->hasMany(ApplicationClassification::class);
    }

    public function researchProjects()
    {
        return $this->hasMany(ApplicationResearchProject::class);
    }

    public function fundingAgencies()
    {
        return $this->hasMany(ApplicationFundingAgency::class);
    }

    public function inventors()
    {
        return $this->hasMany(ApplicationInventor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}