<?php

namespace App\Models;

use App\Models\Messages;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Leads extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'leads';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'phone',
        'email',
    ];

    public function messages()
    {
        return $this->hasMany(Messages::class, 'lead_id', 'id');
    }
}
