<?php

namespace App\Models;

use App\Models\Houses;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;



class Residentials extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'residentials';
    protected $fillable = [
        'name',
        'address',
        'city',
        'status',
        'slug'
    ];
    public function houses()
    {
        return $this->hasMany(Houses::class, 'resedentials_id', 'id');
    }
}
