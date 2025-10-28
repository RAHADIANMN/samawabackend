<?php

namespace App\Http\Resources\Api;

use App\Models\WeddingBonusPackage;
use App\Models\WeddingOrganizer;
use App\Models\WeddingPhoto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WeddingPackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
          'id' =>$this->id,
          'name' =>$this->name,
          'slug' =>$this->slug,
          'price' =>$this->price,
          'isPopular' =>$this->is_popular,
          'thumbnail' =>$this->thumbnail,
          'about' =>$this->about,
          'city' =>new CityResource($this->whenLoaded('city')),
          'weddingOrganizer' =>new WeddingOrganizerResource($this->whenLoaded('weddingOrganizer')),
          'photos' =>WeddingPhotoResource::collection($this->whenLoaded('photos')),
          'weddingBonusPackage' => WeddingBonusPackageResource::collection($this->whenLoaded('weddingBonusPackages')),
          'weddingTestimonials' => WeddingTestimonialResource::collection($this->whenLoaded('weddingTestimonials')),

        ];
    }
}
