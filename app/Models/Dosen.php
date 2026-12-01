<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosen';

    protected $fillable = [
        'program_studi_id',
        'nidn',
        'nama',
        'gelar',
        'email',
        'scopus_id',
        'orcid_id',
        'google_scholar_id',
        'aktif',
        'needs_review',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
            'needs_review' => 'boolean',
        ];
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(
            ProgramStudi::class,
            'program_studi_id'
        );
    }

    public function penulis(): HasOne
    {
        return $this->hasOne(
            Penulis::class,
            'dosen_id'
        );
    }

    /** Records still waiting for staff review are hidden from public pages. */
    public function scopeReviewed(Builder $query): Builder
    {
        return $query->where('needs_review', false);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }
}
