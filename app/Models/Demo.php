<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class Demo extends Model
{
    use HasFactory, Notifiable;

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['demo_name', 'song_id', 'user_id', 'file_name', 'preview_file_name', 'description', 'is_pinned'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
        ];
    }

    /**
     * Return all local-disk paths belonging to this demo (original + preview).
     *
     * @return array<int, string>
     */
    public function storedFilePaths(): array
    {
        return array_values(array_filter([
            $this->file_name,
            $this->preview_file_name,
        ]));
    }

    /**
     * Resolve the best local-disk path for browser playback.
     */
    public function playbackPath(bool $preferOriginal = false): ?string
    {
        if (! $preferOriginal && $this->preview_file_name && Storage::disk('local')->exists($this->preview_file_name)) {
            return $this->preview_file_name;
        }

        return $this->file_name;
    }

    /**
     * Delete all stored audio files for this demo from local storage.
     */
    public function deleteStoredFiles(): void
    {
        $paths = $this->storedFilePaths();
        if (! empty($paths)) {
            Storage::disk('local')->delete($paths);
        }
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function song()
    {
        return $this->belongsTo(\App\Models\Song::class, 'song_id', 'id');
    }

        public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id', 'id');
    }

    public function comment_count($demo_id)
    {
        return Comment::where('demo_id', '=', $demo_id)->count();
    }

}
