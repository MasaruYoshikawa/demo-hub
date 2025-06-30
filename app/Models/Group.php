<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Group extends Model
{

    use HasFactory, Notifiable;

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['group_name', 'owner_user_id', 'description', 'group_type'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function owner_user()
    {
        return $this->belongsTo(\App\Models\User::class, 'owner_user_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany(\App\Models\User::class);
    }

    public function songs()
    {
        return $this->belongsToMany(\App\Models\Song::class);
    }

    public function group_types()
    {
        return $this->belongsTo(\App\Models\GroupType::class, 'group_type', 'id');
    }
}
