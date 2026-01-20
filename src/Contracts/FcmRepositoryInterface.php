<?php

namespace NeticSoul\LaravelFcm\Contracts;

use NeticSoul\LaravelFcm\DTOs\FcmNotificationDTO;

interface FcmRepositoryInterface
{
    public function sendToToken(
        string $token,
        FcmNotificationDTO $notification
    ): array;

    public function sendToMultiple(
        array $tokens,
        FcmNotificationDTO $notification
    ): array;

    public function sendToTopic(
        string $topic,
        FcmNotificationDTO $notification
    ): array;
}
