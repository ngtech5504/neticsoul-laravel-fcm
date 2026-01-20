<?php

namespace NeticSoul\LaravelFcm\DTOs;

class FcmNotificationDTO
{
    public function __construct(
        public string $title,
        public string $body,
        public array $data = [],
        public ?string $image = null,
        public ?string $sound = null,
        public ?string $priority = null,
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'title' => $this->title,
            'body' => $this->body,
            'image' => $this->image,
        ], fn($value) => $value !== null);
    }

    public function getOptions(): array
    {
        return array_filter([
            'sound' => $this->sound ?? config('fcm.default.sound'),
            'priority' => $this->priority ?? config('fcm.default.priority'),
        ], fn($value) => $value !== null);
    }
}
