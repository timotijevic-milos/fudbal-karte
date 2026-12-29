<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Utakmica za koju se prodaju karte.
 */
class Game extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'home_team',
        'away_team',
        'stadium',
        'starts_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'starts_at' => 'datetime',
        ];
    }

    /**
     * Sektori utakmice (1:N).
     */
    public function sectors(): HasMany
    {
        return $this->hasMany(Sector::class);
    }

    /**
     * Naziv utakmice, npr. "Partizan - Crvena zvezda".
     */
    public function title(): string
    {
        return $this->home_team.' - '.$this->away_team;
    }

    /**
     * Da li je utakmica pocela (vazi i tacno u vreme pocetka).
     * Posle toga nema kupovine, placanja ni otkazivanja.
     */
    public function hasStarted(): bool
    {
        return ! $this->starts_at->isFuture();
    }
}
