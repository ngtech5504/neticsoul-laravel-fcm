<?php

namespace NeticSoul\LaravelFcm\Services;

use NeticSoul\LaravelFcm\Contracts\FcmRepositoryInterface;
use NeticSoul\LaravelFcm\DTOs\FcmNotificationDTO;

class FcmService
{
    public function __construct(
        protected FcmRepositoryInterface $repository
    ) {}

    public function notifyToken(
        string $token,
        string $title,
        string $body,
        array $data = [],
        ?string $image = null,
        ?string $sound = null,
        ?string $priority = null
    ) {
        $dto = new FcmNotificationDTO($title, $body, $data, $image, $sound, $priority);
        return $this->repository->sendToToken($token, $dto);
    }

    public function notifyMultiple(
        array $tokens,
        string $title,
        string $body,
        array $data = [],
        ?string $image = null,
        ?string $sound = null,
        ?string $priority = null
    ) {
        $dto = new FcmNotificationDTO($title, $body, $data, $image, $sound, $priority);
        return $this->repository->sendToMultiple($tokens, $dto);
    }

    public function notifyTopic(
        string $topic,
        string $title,
        string $body,
        array $data = [],
        ?string $image = null,
        ?string $sound = null,
        ?string $priority = null
    ) {
        $dto = new FcmNotificationDTO($title, $body, $data, $image, $sound, $priority);
        return $this->repository->sendToTopic($topic, $dto);
    }
}
