<?php
declare(strict_types=1);

namespace vielhuber\chessmcp;

final class Client
{
    /**
     * Identify the application to the public API without requiring an account.
     */
    public function __construct(private readonly string $userAgent) {}

    /**
     * Keep path values inside their documented endpoint segment.
     */
    public function segment(string $value): string
    {
        if (preg_match('/^[a-zA-Z0-9_-]+$/D', $value) !== 1) {
            throw ChessException::failed('Use a nonempty Chess.com identifier containing letters, numbers, _ or -.');
        }
        return rawurlencode($value);
    }

    /**
     * Preserve JSON or PGN responses and never follow remote redirects.
     *
     * @return array<mixed>|string
     */
    public function request(string $method, string $path, bool $text = false): array|string
    {
        $handle = curl_init('https://api.chess.com/pub' . $path);
        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_ENCODING => '',
            CURLOPT_PROTOCOLS_STR => 'https',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT => $this->userAgent,
            CURLOPT_HTTPHEADER => ['Accept: ' . ($text ? 'application/x-chess-pgn' : 'application/json')]
        ]);
        $response = curl_exec($handle);
        $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        if ($response === false || $status < 200 || $status >= 300) {
            throw ChessException::failed('Chess.com request failed (HTTP ' . $status . ').', $status);
        }
        if ($text) {
            return $response;
        }
        try {
            $decoded = json_decode($response, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw ChessException::failed('Chess.com returned invalid JSON.');
        }
        if (!is_array($decoded)) {
            throw ChessException::failed('Chess.com returned an unexpected response.');
        }
        return $decoded;
    }
}
