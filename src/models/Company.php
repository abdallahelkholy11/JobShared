<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Company extends Model
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $table = 'companies';

    protected $fillable = [
        'name',
        'address',
        'industry',
        'website',
        'ownerid',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'ownerid', 'id');
    }

    public function jobvacancies()
    {
        return $this->hasMany(JobVacancy::class, 'companyid', 'id');
    }
}
