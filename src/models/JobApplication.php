<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class JobApplication extends Model
{

    use HasFactory, Notifiable, HasUuids, SoftDeletes;
    protected $keyType = 'string';
    public $incrementing = false;
protected $table = 'job_applications';
     protected $fillable = [
        'status',
        'aiGeneratedScore',
        'aiGeneratedFeedback',
        'jobvacancyid',
        'userid',
        'resumeid',

    ];



     protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }



  public function jobvacancies()
    {
        return $this->belongsTo(JobVacancy::class,'jobvacancyid','id');
    }

      public function user()
    {
        return $this->belongsTo(User::class,'userid','id');
    }

       public function resume()
    {
        return $this->belongsTo(Resume::class,'resumeid','id');
    }
}
