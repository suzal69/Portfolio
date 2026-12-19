<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GoogleAuth
{
    /**
     * Whether any supported auth method is configured.
     */
    public function isConfigured(): bool
    {
        return $this->hasRefreshToken() || $this->hasServiceAccount();
    }

    /**
     * OAuth credentials are complete.
     */
    public function hasRefreshToken(): bool
    {
        return filled(config('analytics.client_id'))
            && filled(config('analytics.client_secret'))
            && filled(config('analytics.refresh_token'));
    }

    /**
     * A readable service account key exists.
     */
    public function hasServiceAccount(): bool
    {
        $credentials = config('analytics.credentials_json');

        return is_string($credentials)
            && is_file($credentials)
            && is_readable($credentials);
    }

    /**
     * Exchange the configured credentials for an OAuth access token.
     */
    public function accessToken(): string
    {
        $identity = $this->hasRefreshToken() ? 'oauth' : 'service-account';

        // Including a fingerprint of the credentials means re-authorizing
        // (a new refresh token) immediately invalidates a cached token.
        $fingerprint = md5($identity.'|'.(string) config('analytics.refresh_token').'|'.(string) config('analytics.credentials_json'));

        return Cache::remember('google_access_token_'.$fingerprint, now()->addMinutes(50), function (): string {
            if ($this->hasRefreshToken()) {
                return Http::asForm()
                    ->timeout(10)
                    ->post('https://oauth2.googleapis.com/token', [
                        'grant_type' => 'refresh_token',
                        'client_id' => config('analytics.client_id'),
                        'client_secret' => config('analytics.client_secret'),
                        'refresh_token' => config('analytics.refresh_token'),
                    ])
                    ->throw()
                    ->json('access_token');
            }

            $credentials = json_decode((string) file_get_contents(config('analytics.credentials_json')), true);

            $assertion = $this->signedJwt(
                $credentials['client_email'] ?? '',
                $credentials['private_key'] ?? ''
            );

            return Http::asForm()
                ->timeout(10)
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $assertion,
                ])
                ->throw()
                ->json('access_token');
        });
    }

    /**
     * Build a signed RS256 JWT for a service account.
     */
    private function signedJwt(string $clientEmail, string $privateKey): string
    {
        $now = time();

        $encode = fn (array $data): string => rtrim(
            strtr(base64_encode(json_encode($data)), '+/', '-_'),
            '='
        );

        $payload = $encode(['alg' => 'RS256', 'typ' => 'JWT']).'.'.$encode([
            'iss' => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]);

        openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        return $payload.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    }
}
