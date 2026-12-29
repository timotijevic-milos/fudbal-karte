<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Porudzbina kupca. Stanja: kreirana -> placena, ili otkazana.
 */
class Order extends Model
{
    use HasFactory;

    public const STATUS_KREIRANA = 'kreirana';

    public const STATUS_PLACENA = 'placena';

    public const STATUS_OTKAZANA = 'otkazana';

    /**
     * Svi statusi i njihovi nazivi za prikaz na stranicama.
     */
    public const STATUS_LABELS = [
        self::STATUS_KREIRANA => 'Kreirana',
        self::STATUS_PLACENA => 'Plaćena',
        self::STATUS_OTKAZANA => 'Otkazana',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'status',
        'paid_at',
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
            'user_id' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Karte u porudzbini (1:N).
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Kupac koji je napravio porudzbinu.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ukupan iznos se racuna iz karata (ne cuva se u bazi, zbog 3NF).
     */
    public function total(): float
    {
        return (float) $this->tickets->sum('price');
    }

    /**
     * Porudzbina moze da se plati samo dok je u stanju "kreirana".
     */
    public function canBePaid(): bool
    {
        return $this->status === self::STATUS_KREIRANA;
    }

    /**
     * Pravilo za otkazivanje: porudzbina nije vec otkazana,
     * utakmica nije pocela i nijedna karta nije iskoriscena.
     */
    public function canBeCancelled(CarbonInterface $gameStartsAt, bool $hasUsedTicket = false): bool
    {
        return $this->status !== self::STATUS_OTKAZANA
            && $gameStartsAt->isFuture()
            && ! $hasUsedTicket;
    }
}
