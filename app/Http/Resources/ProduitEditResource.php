<?php

namespace App\Http\Resources;

use App\Manager\ImageManager;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProduitEditResource extends JsonResource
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
            'status'=>$this->status,
            'description'=>$this->description,
            //'organisation'=>$this->organisation?->libelle,
            'organisation'=>$this->categorie_id,
            'display_photo'=>ImageManager::prepareImageUrl($this->photo),
        ];
    }
}
