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
     * List players holding a chess title.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List players holding a chess title. https://www.chess.com/news/view/published-data-api')]
    public function titledPlayers(string $title): array
    {
        return $this->client->request(method: 'GET', path: '/titled/' . $this->client->segment(strtoupper($title)));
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
     * Read the public recent-online indicator.
     *
     * @return array<mixed>
     */
    #[McpTool(
        description: 'Read the public recent-online indicator. https://www.chess.com/news/view/published-data-api'
    )]
    public function online(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/is-online'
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
     * Read daily games awaiting a move.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read daily games awaiting a move. https://www.chess.com/news/view/published-data-api')]
    public function gamesToMove(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/games/to-move'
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
     * Read completed live games for a time control.
     *
     * @return array<mixed>
     */
    #[McpTool(
        description: 'Read completed live games for a time control. https://www.chess.com/news/view/published-data-api'
    )]
    public function liveGames(string $username, int $baseTime, int $increment): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' .
                $this->client->segment(strtolower($username)) .
                '/games/live/' .
                $this->client->segment((string) $baseTime) .
                '/' .
                $this->client->segment((string) $increment)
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
     * List public club memberships.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List public club memberships. https://www.chess.com/news/view/published-data-api')]
    public function playerClubs(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/clubs'
        );
    }

    /**
     * List public team match participation.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List public team match participation. https://www.chess.com/news/view/published-data-api')]
    public function playerMatches(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/matches'
        );
    }

    /**
     * List public tournament participation.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List public tournament participation. https://www.chess.com/news/view/published-data-api')]
    public function playerTournaments(string $username): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/player/' . $this->client->segment(strtolower($username)) . '/tournaments'
        );
    }

    /**
     * Read a public club profile.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a public club profile. https://www.chess.com/news/view/published-data-api')]
    public function club(string $clubId): array
    {
        return $this->client->request(method: 'GET', path: '/club/' . $this->client->segment($clubId));
    }

    /**
     * Read club members grouped by activity.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read club members grouped by activity. https://www.chess.com/news/view/published-data-api')]
    public function clubMembers(string $clubId): array
    {
        return $this->client->request(method: 'GET', path: '/club/' . $this->client->segment($clubId) . '/members');
    }

    /**
     * Read club team matches.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read club team matches. https://www.chess.com/news/view/published-data-api')]
    public function clubMatches(string $clubId): array
    {
        return $this->client->request(method: 'GET', path: '/club/' . $this->client->segment($clubId) . '/matches');
    }

    /**
     * Read a public tournament.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a public tournament. https://www.chess.com/news/view/published-data-api')]
    public function tournament(string $tournamentId): array
    {
        return $this->client->request(method: 'GET', path: '/tournament/' . $this->client->segment($tournamentId));
    }

    /**
     * Read a tournament round.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a tournament round. https://www.chess.com/news/view/published-data-api')]
    public function tournamentRound(string $tournamentId, int $round): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/tournament/' . $this->client->segment($tournamentId) . '/' . $this->client->segment((string) $round)
        );
    }

    /**
     * Read a tournament round group.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a tournament round group. https://www.chess.com/news/view/published-data-api')]
    public function tournamentGroup(string $tournamentId, int $round, int $group): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/tournament/' .
                $this->client->segment($tournamentId) .
                '/' .
                $this->client->segment((string) $round) .
                '/' .
                $this->client->segment((string) $group)
        );
    }

    /**
     * Read a daily team match.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a daily team match. https://www.chess.com/news/view/published-data-api')]
    public function match(int $matchId): array
    {
        return $this->client->request(method: 'GET', path: '/match/' . $this->client->segment((string) $matchId));
    }

    /**
     * Read one board of a daily team match.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read one board of a daily team match. https://www.chess.com/news/view/published-data-api')]
    public function matchBoard(int $matchId, int $board): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/match/' . $this->client->segment((string) $matchId) . '/' . $this->client->segment((string) $board)
        );
    }

    /**
     * Read a live team match.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a live team match. https://www.chess.com/news/view/published-data-api')]
    public function liveMatch(int $matchId): array
    {
        return $this->client->request(method: 'GET', path: '/match/live/' . $this->client->segment((string) $matchId));
    }

    /**
     * Read one board of a live team match.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read one board of a live team match. https://www.chess.com/news/view/published-data-api')]
    public function liveMatchBoard(int $matchId, int $board): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/match/live/' .
                $this->client->segment((string) $matchId) .
                '/' .
                $this->client->segment((string) $board)
        );
    }

    /**
     * Read country metadata.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read country metadata. https://www.chess.com/news/view/published-data-api')]
    public function country(string $country): array
    {
        return $this->client->request(method: 'GET', path: '/country/' . $this->client->segment(strtoupper($country)));
    }

    /**
     * List active players in a country.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List active players in a country. https://www.chess.com/news/view/published-data-api')]
    public function countryPlayers(string $country): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/country/' . $this->client->segment(strtoupper($country)) . '/players'
        );
    }

    /**
     * List clubs in a country.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List clubs in a country. https://www.chess.com/news/view/published-data-api')]
    public function countryClubs(string $country): array
    {
        return $this->client->request(
            method: 'GET',
            path: '/country/' . $this->client->segment(strtoupper($country)) . '/clubs'
        );
    }

    /**
     * Read the daily puzzle and PGN.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read the daily puzzle and PGN. https://www.chess.com/news/view/published-data-api')]
    public function dailyPuzzle(): array
    {
        return $this->client->request(method: 'GET', path: '/puzzle');
    }

    /**
     * Read a random previous daily puzzle.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read a random previous daily puzzle. https://www.chess.com/news/view/published-data-api')]
    public function randomPuzzle(): array
    {
        return $this->client->request(method: 'GET', path: '/puzzle/random');
    }

    /**
     * List public chess streamers.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'List public chess streamers. https://www.chess.com/news/view/published-data-api')]
    public function streamers(): array
    {
        return $this->client->request(method: 'GET', path: '/streamers');
    }

    /**
     * Read public leaderboards.
     *
     * @return array<mixed>
     */
    #[McpTool(description: 'Read public leaderboards. https://www.chess.com/news/view/published-data-api')]
    public function leaderboards(): array
    {
        return $this->client->request(method: 'GET', path: '/leaderboards');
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
