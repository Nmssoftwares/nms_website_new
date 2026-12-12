<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public const TYPES = [
        'software' => 'Software',
        'hardware' => 'Hardware',
    ];

    protected $fillable = [
        'title',
        'category',
        'type',
        'description',
        'image_path',
        'tech_stack',
        'website_url',
        'sort_order',
    ];

    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }

    public function cardImageUrl(): ?string
    {
        return match ($this->image_path) {
            'projects/offnexa.png' => asset('images/offnexa-card.webp'),
            'projects/omconstruction.png' => asset('images/omconstruction-card.webp'),
            default => $this->imageUrl(),
        };
    }

    public function hasImage(): bool
    {
        return !empty($this->image_path);
    }

    public function scopeWithImage($query)
    {
        return $query->whereNotNull('image_path')->where('image_path', '!=', '');
    }

    public function techStackList(): array
    {
        if (!$this->tech_stack) {
            return [];
        }
        return array_map('trim', explode(',', $this->tech_stack));
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? 'Software';
    }
}
