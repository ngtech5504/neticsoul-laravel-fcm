<?php

namespace NeticSoul\LaravelFcm\Repositories;

use Google\Auth\CredentialsLoader;
use Google\Auth\HttpHandler\HttpHandlerFactory;
use GuzzleHttp\Client;
use NeticSoul\LaravelFcm\Contracts\FcmRepositoryInterface;
use NeticSoul\LaravelFcm\DTOs\FcmNotificationDTO;
use NeticSoul\LaravelFcm\Exceptions\FcmException;

class FcmRepository implements FcmRepositoryInterface
{
    protected Client $client;
    protected string $projectId;
    protected string $accessToken;

    public function __construct()
    {
        $this->loadCredentials();
        $this->client = new Client();
    }

    protected function loadCredentials(): void
    {
        $jsonPath = config('fcm.credentials_json');
        $jsonString = config('fcm.credentials_json_string');

        if ($jsonString) {
            $credentials = json_decode($jsonString, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new FcmException('Invalid FIREBASE_CREDENTIALS_JSON_STRING in .env');
            }
        } elseif (file_exists($jsonPath)) {
            $credentials = json_decode(file_get_contents($jsonPath), true);
        } else {
            throw new FcmException("Firebase credentials JSON not found at: {$jsonPath}");
        }

        $this->projectId = config('fcm.project_id') ?: ($credentials['project_id'] ?? null);
        if (! $this->projectId) {
            throw new FcmException('Firebase project_id not found in credentials or config.');
        }

        // Create access token
        $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
        $credentials = CredentialsLoader::makeCredentials($scopes, $credentials);
        $httpHandler = HttpHandlerFactory::build();
        $token = $credentials->fetchAuthToken($httpHandler);

        if (! isset($token['access_token'])) {
            throw new FcmException('Failed to fetch OAuth2 access token from Firebase credentials.');
        }

        $this->accessToken = $token['access_token'];
    }

    protected function send(array $message): array
    {
        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        try {
            $response = $this->client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->accessToken,
                    'Content-Type'  => 'application/json',
                ],
                'json' => ['message' => $message],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $body = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : '';
            throw new FcmException("FCM v1 request failed: " . $body, $e->getCode(), $e);
        } catch (\Throwable $e) {
            throw new FcmException("Unexpected FCM error: " . $e->getMessage(), $e->getCode(), $e);
        }
    }

    public function sendToToken(string $token, FcmNotificationDTO $notification): array
    {
        $message = [
            'token' => $token,
            'notification' => $notification->toArray(),
            'data' => $notification->data,
        ];

        return $this->send($message);
    }

    public function sendToMultiple(array $tokens, FcmNotificationDTO $notification): array
    {
        // FCM v1 does NOT support multiple tokens in one request!
        // You must send one by one (or use topics/device groups)
        $results = [];
        foreach ($tokens as $token) {
            $results[] = $this->sendToToken($token, $notification);
        }
        return $results; // Note: returns array of responses
    }

    public function sendToTopic(string $topic, FcmNotificationDTO $notification): array
    {
        $message = [
            'topic' => $topic,
            'notification' => $notification->toArray(),
            'data' => $notification->data,
        ];

        return $this->send($message);
    }
}
