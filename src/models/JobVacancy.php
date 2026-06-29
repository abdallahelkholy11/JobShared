<?php

namespace App\Models;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class JobVacancy extends Model
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;
    protected $keyType = 'string';
    public $incrementing = false;
protected $table = 'Job_vacancies';

     protected $fillable = [
        'title',
        'description',
        'location',
        'salary',
        'type',
        'viewcount',
        'jobcategoryid',
        'companyid',
    ];




     protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function JobCategory()
    {
        return $this->belongsTo(JobCategory::class,'jobcategoryid','id');
    }

     public function Company()
    {
        return $this->belongsTo(Company::class,'companyid','id');
    }

      public function jobapplication()
    {
        return $this->hasMany(JobApplication::class,'jobvacancyid','id');
    }
}
