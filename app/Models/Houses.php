<?php

namespace App\Models;

use App\Models\Messages;
use App\Models\Residentials;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Houses extends Model
{


    use HasFactory, HasUuids, SoftDeletes;
    protected $table = 'houses';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'residentials_id',
        'name',
        'price',
        'type',
        'description',
        'feature',
        'attachment',
        'video_link',
        'slug'
    ];

    protected function casts(): array
    {
        return [
            'attachment' => 'array',
            'content' => 'array',
            'feature' => 'array',
            'description' => 'array',
        ];
    }
    public function residential()
    {
        return $this->belongsTo(Residentials::class, 'residentials_id');
    }

    public function messages()
    {
        return $this->hasMany(Messages::class);
    }
}
