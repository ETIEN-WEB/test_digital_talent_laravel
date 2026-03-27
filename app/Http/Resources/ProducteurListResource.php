<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use App\Manager\ImageManager;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProducteurListResource extends JsonResource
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
            'nom'=> $this->nom,
            'prenoms'=> $this->prenoms,
            'contact'=> $this->contact,
            'village'=> $this->village,
            'code'=>$this->code,
            'status_text'=>$this->status == 1 ? 'Actif' : 'Inactif',
            'status'=>$this->status,

            'created_at'=> DateManager::ladate($this->created_at),
            'organisation'=>$this->organisation?->id,
            'organisation_name'=>$this->organisation?->nom,
        ];
    }
}
