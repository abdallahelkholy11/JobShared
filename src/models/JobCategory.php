<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class JobCategory extends Model
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;
    protected $keyType = 'string';
    public $incrementing = false;

protected $table = 'Job_categories';

     protected $fillable = [
        'id',
        'name',

    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }
  public function jobvacancies()
    {
        return $this->hasMany(JobVacancy::class,'categoryid','id');
    }


}
