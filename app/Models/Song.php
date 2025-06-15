<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Song extends Model
{

    use HasFactory, Notifiable;

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['song_name', 'user_id', 'description', 'ecd', 'group_type'];


    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function interactions()
    // {
    //     return $this->hasMany(\App\Models\Interaction::class, 'id', 'song_id');
    // }

    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function playlistSongs()
    // {
    //     return $this->hasMany(\App\Models\PlaylistSong::class, 'id', 'song_id');
    // }

    // /**
    //  * @return \Illuminate\Database\Eloquent\Relations\HasMany
    //  */
    // public function queueStates()
    // {
    //     return $this->hasMany(\App\Models\QueueState::class, 'id', 'current_song_id');
    // }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function demos(): HasMany
    {
        return $this->hasMany(\App\Models\Demo::class, 'id', 'song_id');
    }

    public function groups()
    {
        return $this->belongsToMany(\App\Models\Group::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }


}
