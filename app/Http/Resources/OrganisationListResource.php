<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganisationListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=> $this->id,
            'libelle'=> $this->libelle,
            'created_at'=> DateManager::ladate($this->created_at),
        ];
    }
}
