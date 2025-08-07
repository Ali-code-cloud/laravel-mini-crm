<?php

namespace App\Models;

use App\Enum\ProjectStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory, SoftDeletes;

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function casts()
    {
        return [
            'status' => ProjectStatusEnum::class,
        ];
    }

    protected $fillable = [
        'title',
        'description',
        'status',
        'deadline_at',
        'user_id',
        'client_id',
    ];
}
