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
    protected $fillable = ['group_name', 'owner_user_id'];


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

    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function groupUsers()
    // {
    //     return $this->hasMany(\App\Models\GroupUser::class, 'id', 'group_id');
    // }

    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function userGroups()
    // {
    //     return $this->hasMany(\App\Models\UserGroup::class, 'id', 'group_id');
    // }

}
