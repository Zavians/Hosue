<?php

namespace App\Models;

use App\Models\Leads;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Messages extends Model
{
    use HasFactory, HasUuids , SoftDeletes;

    protected $table = 'messages';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'lead_id',
        'house_id',
        'type',
        'status',
        'subject',
        'message',
    ];

    public function lead()
    {
        return $this->belongsTo(Leads::class, 'lead_id', 'id');
    }

    public function house()
{
    return $this->belongsTo(Houses::class);
}
}
