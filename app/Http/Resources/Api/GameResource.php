<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GameResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'home_team' => $this->home_team,
            'away_team' => $this->away_team,
            'stadium' => $this->stadium,
            'starts_at' => $this->starts_at,
            'sectors' => SectorCollection::make($this->whenLoaded('sectors')),
        ];
    }
}
