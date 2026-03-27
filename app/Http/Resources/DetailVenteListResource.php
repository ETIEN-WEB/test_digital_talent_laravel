<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetailVenteListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id'=>$this->producteur_id,
            'nom'=> $this->nom,
            'prenoms'=> $this->prenoms,
            'contact'=> $this->contact,
            'village'=> $this->village,
            'code'=> $this->code,
            'organisation_name'=> $this->organisation,

            'nombre_sac'=> $this->nombre_sac,
            'tare_sacs'=> $this->tare_sacs,
            'poids_brut'=> $this->poids_brut,
            'poids_net'=> $this->poids_net,
            'created_at'=> DateManager::ladate($this->created_at),

        ];
    }
}
