<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Karta. Stanja: rezervisana -> placena -> iskoriscena, ili otkazana.
 */
class Ticket extends Model
{
    use HasFactory;

    public const STATUS_REZERVISANA = 'rezervisana';

    public const STATUS_PLACENA = 'placena';

    public const STATUS_ISKORISCENA = 'iskoriscena';

    public const STATUS_OTKAZANA = 'otkazana';

    /**
     * Svi statusi i njihovi nazivi za prikaz na stranicama.
     */
    public const STATUS_LABELS = [
        self::STATUS_REZERVISANA => 'Rezervisana',
        self::STATUS_PLACENA => 'Plaćena',
        self::STATUS_ISKORISCENA => 'Iskorišćena',
        self::STATUS_OTKAZANA => 'Otkazana',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_id',
        'sector_id',
        'code',
        'price',
        'status',
        'used_at',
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
            'order_id' => 'integer',
            'sector_id' => 'integer',
            'price' => 'decimal:2',
            'used_at' => 'datetime',
        ];
    }

    /**
     * Porudzbina kojoj karta pripada.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Sektor za koji karta vazi.
     */
    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    /**
     * Pravi novu sifru karte u obliku FK-XXXXXXXX.
     */
    public static function generateCode(): string
    {
        return 'FK-'.Str::upper(Str::random(8));
    }

    /**
     * Na ulaz se pusta samo placena karta.
     */
    public function canEnter(): bool
    {
        return $this->status === self::STATUS_PLACENA;
    }

    /**
     * Poruka za kontrolora kada karta ne moze da prodje.
     */
    public function denialReason(): string
    {
        return match ($this->status) {
            self::STATUS_REZERVISANA => 'Karta nije plaćena.',
            self::STATUS_ISKORISCENA => 'Karta je već iskorišćena.',
            self::STATUS_OTKAZANA => 'Karta je otkazana.',
            default => 'Karta nije važeća.',
        };
    }
}
