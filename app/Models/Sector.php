<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Sektor stadiona za jednu utakmicu, sa kapacitetom i cenom karte.
 * Mesta se vode po sektorima, ne po sedistima.
 */
class Sector extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'game_id',
        'name',
        'capacity',
        'price',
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
            'game_id' => 'integer',
            'capacity' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    /**
     * Karte u sektoru (1:N).
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Utakmica kojoj sektor pripada.
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Broj zauzetih mesta: sve karte osim otkazanih.
     */
    public function takenSeats(): int
    {
        return $this->tickets()
            ->where('status', '!=', Ticket::STATUS_OTKAZANA)
            ->count();
    }

    /**
     * Broj slobodnih mesta u sektoru.
     */
    public function availableSeats(): int
    {
        return max(0, $this->capacity - $this->takenSeats());
    }
}
