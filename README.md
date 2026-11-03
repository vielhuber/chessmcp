# ♟️chessmcp♟️

your [chess.com](https://www.chess.com/news/view/published-data-api), ready for php and ai.

## functions

```text
profile(), titledPlayers(), stats(), online(), games(), gamesToMove(), archives(), monthlyGames(),
liveGames(), gamesPgn(), playerClubs(), playerMatches(), playerTournaments(), club(), clubMembers(),
clubMatches(), tournament(), tournamentRound(), tournamentGroup(), match(), matchBoard(), liveMatch(),
liveMatchBoard(), country(), countryPlayers(), countryClubs(), dailyPuzzle(), randomPuzzle(), streamers(),
leaderboards(), recentGames()
```

## installation

```sh
composer require vielhuber/chessmcp
```

## php

```php
use vielhuber\chessmcp\chessmcp;

$chess = new chessmcp();
$chess->profile('hikaru');
$chess->recentGames('hikaru', limit: 10);
$chess->monthlyGames('hikaru', year: 2026, month: 10);
$chess->gamesPgn('hikaru', year: 2026, month: 10);
```

no account or token needed. optionally set `CHESS_USER_AGENT` to identify your application and contact address. all 30 documented published-data endpoints are covered; `recentGames()` also reads across monthly archives. the api is read-only and may serve delayed data. no moves, private chats or engine analysis. documented endpoints may themselves be unavailable or retired.

## mcp

the same api functions are tools (snake_case names). configure your client:

```json
{
    "mcpServers": {
        "chess": {
            "command": "php",
            "args": ["/absolute/path/to/vendor/bin/mcp-server.php"]
        }
    }
}
```

stdio needs no mcp token. for http, set a separate `MCP_TOKEN` in `.env`, require https and deny direct access to `.env`. never expose the server without authentication.

api failures are surfaced without automatic retries. after an uncertain write, read the current state before repeating it. credentials are never included in error messages.

## development

```sh
composer install
npm install
composer generate
composer lint
npm run format:check
```

endpoint metadata lives in `resources/endpoints.json`; `composer generate` rebuilds the php tools from it.
