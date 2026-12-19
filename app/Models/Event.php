<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'tanggal_waktu',
        'lokasi',
        'kategori_id',
        'gambar',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Public URL for the uploaded/seeded event image, with a safe fallback. */
    public function imageUrl(): string
    {
        if (blank($this->gambar)) {
            return asset('images/konser.jpeg');
        }

        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }

        $path = str_starts_with($this->gambar, 'events/') ? $this->gambar : 'events/'.$this->gambar;

        return asset('images/'.$path);
    }

    /** Whether the event date is still in the future. */
    public function isUpcoming(): bool
    {
        return $this->tanggal_waktu !== null && $this->tanggal_waktu->isFuture();
    }
}
