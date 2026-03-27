<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use App\Models\Vente;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VenteDetailResource extends JsonResource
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
            'created_by'=>$this->createdBy?->name,
            'customer_name'=>$this->client?->name,



            'customer_contact'=>$this->client?->contact,
            'order_status_string'=>$this->status == Vente::STATUS_COMPLETED ? 'Terminé' : 'En attente' ,
            'order_status'=>$this->status,

            'customer'=> new ClientDetailResource($this->client),
            'order_details'=> DetailVenteListResource::collection($this->detail_vente),
            'updated_at'=> $this->created_at != $this->updated_at ? DateManager::ladate($this->updated_at) : 'Non modifié',
            'created_at'=> DateManager::ladate($this->created_at),

        ];
    }
}
