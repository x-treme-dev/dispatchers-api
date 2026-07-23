<?php

namespace App\Http\Resources\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);

        return [
            "id" => $this -> id,
            "filial" => $this -> filial_id,
            "date"  => $this -> date,
            "time"  => $this -> time,
            "service"  => $this -> service,
            "type" => $this -> type,
            "description"  => $this -> description,
            "radio"  => $this -> radio,
            "phone"  => $this -> phone,
            "district"  => $this -> district,
            "city"  => $this -> city,
            "street"  => $this -> street,
            "building"  => $this -> building,
            "addressmap"  => $this -> addressmap,
            "notes"  => $this -> notes,
            "cityarea"  => $this -> cityarea,
            "image"  => $this -> image,
            "createdAt"  => Carbon::parse($this -> created_at)->format('d-m-Y H:i:s'),
            "updatedAt"  => Carbon::parse($this -> updated_at)->format('d-m-Y H:i:s'),
        ];
    }
      
    
}
