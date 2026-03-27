<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use App\Manager\ImageManager;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProduitListResource extends JsonResource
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
            'libelle'=> $this->libelle,

            'prix'=> $this->prix,

            'stock'=>$this->stock,
            'status'=>$this->status == 1 ? 'Actif' : 'Inactif',
            'description'=>$this->description,
            'created_at'=> DateManager::ladate($this->created_at),
            'organisation'=>$this->organisation?->libelle,
            'categorie_id'=>$this->organisation?->id,
            'img'=>ImageManager::prepareImageUrl($this->photo),

        ];
    }
}
