<?php
declare(strict_types=1);

namespace vielhuber\chessmcp;

use vielhuber\simplemcp\Attributes\McpTool;
use vielhuber\simplemcp\Attributes\Schema;

final class chessmcp
{
    private readonly Client $client;

    /**
     * Reuse the same public API client from PHP and MCP.
     */
    public function __construct(?string $userAgent = null)
    {
        $userAgent ??= getenv('CHESS_USER_AGENT') ?: $_ENV['CHESS_USER_AGENT'] ?? '';
        $this->client = new Client(
            $userAgent === '' ? 'chessmcp/0.1 (+https://github.com/vielhuber/chessmcp)' : $userAgent
        );
    }
    /**
     * Read public player details.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read public player details. https://www.chess.com/news/view/published-data-api')]
    public function profile(string $username): array
    {
        return $this->client->request(method: 'GET', path: '/player/' . $this->client->segment(strtolower($username)));
    }

    /**
     * Read ratings and game statistics.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read ratings and game statistics. https://www.chess.com/news/view/published-data-api')]
    public function stats(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/stats'
        );
    }

    /**
     * Read current daily games.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read current daily games. https://www.chess.com/news/view/published-data-api')]
    public function games(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/games'
        );
    }

    /**
     * List monthly archive URLs.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List monthly archive URLs. https://www.chess.com/news/view/published-data-api')]
    public function archives(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/games/archives'
        );
    }

    /**
     * Read completed games in a calendar month.
     *
     * @return array<mixed>
     */
    #[McpTool(
        description: 'Read completed games in a calendar month. https://www.chess.com/news/view/published-data-api'
    )]
    public function monthlyGames(string $username, int $year, int $month): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' .
                $this->client->segment(strtolower($username)) .
                '/games/' .
                $this->client->segment((string) $year) .
                '/' .
                $this->client->segment(sprintf('%02d', $month))
        );
    }

    /**
     * Read a monthly multi-game PGN document.
     */
    #[McpTool(
        description: 'Read a monthly multi-game PGN document. https://www.chess.com/news/view/published-data-api'
    )]
    public function gamesPgn(string $username, int $year, int $month): string
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' .
                $this->client->segment(strtolower($username)) .
                '/games/' .
                $this->client->segment((string) $year) .
                '/' .
                $this->client->segment(sprintf('%02d', $month)) .
                '/pgn',
            text: true
        );
    }

    /**
     * Read the newest completed games across available monthly archives.
     *
     * @return array<mixed>
     */
    #[McpTool]
    public function recentGames(string $username, #[Schema(minimum: 1, maximum: 100)] int $limit = 20): array
    {
        if ($limit < 1 || $limit > 100) {
            throw ChessException::failed('Use a game limit between 1 and 100.');
        }
        $archives = $this->archives($username)['archives'];
        rsort($archives, SORT_STRING);
        $games = [];
        foreach ($archives as $archive) {
            if (preg_match('~/games/(\d{4})/(\d{2})$~D', $archive, $matches) !== 1) {
                throw ChessException::failed('Chess.com returned an invalid archive URL.');
            }
            $games = array_merge($games, $this->monthlyGames($username, (int) $matches[1], (int) $matches[2])['games']);
            if (count($games) >= $limit) {
                break;
            }
        }
        usort($games, static fn($left, $right) => $right['end_time'] <=> $left['end_time']);
        return ['games' => array_slice($games, offset: 0, length: $limit)];
    }
}
