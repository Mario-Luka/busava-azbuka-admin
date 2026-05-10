<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class GameResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'title' => $this->title,

            'slug' => $this->slug,

            'instructions' => $this->instructions,

            'zip_url' => $this->folder_path
                ? Storage::disk('public')->url($this->folder_path)
                : null,

            'size_mb' => (
                $this->folder_path &&
                Storage::disk('public')->exists($this->folder_path)
            )
                ? round(
                    Storage::disk('public')->size($this->folder_path) / 1024 / 1024,
                    2
                )
                : null,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
