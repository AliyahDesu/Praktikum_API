<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    // Menentukan kolom database yang boleh diisi secara massal
    protected $fillable = [
        'title',
        'category',
        'event_date',
    ];

    // Cast event_date agar otomatis menjadi objek tanggal (Carbon) saat diakses
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    // Relasi ke tabel registrations (untuk withCount di Slide 21)
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }
}
