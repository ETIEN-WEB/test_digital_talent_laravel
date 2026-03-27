<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VenteEditResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'order_number'=>$this->order_number,
            'numero_connaissement'=>$this->numero_connaissement,
            'immatriculation'=>$this->immatriculation,
            'nombre_sac'=>$this->nombre_sac,
            'poids_brut'=>$this->poids_brut,
            'poids_net'=>$this->poids_net,
            'tare_sacs'=>$this->tare_sacs,
            'items'=>$this->items,
            'customer_id'=>$this->client?->id,
            'customer'=>$this->client?->name. ' ' .$this->client?->contact,
        ];
    }
}
