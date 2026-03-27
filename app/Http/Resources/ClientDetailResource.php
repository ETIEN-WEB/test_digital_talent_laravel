<?php

namespace App\Http\Resources;

use App\Manager\DateManager;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientDetailResource extends JsonResource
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
            'name'=>$this->name,
            'email'=>$this->email,
            'contact'=>$this->contact,
            'updated_at'=> $this->created_at != $this->updated_at ? DateManager::ladate($this->updated_at) : 'Non modifié',
            'created_at'=> DateManager::ladate($this->created_at),
        ];
    }
}
