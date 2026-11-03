# ♟️chessmcp♟️

## php

```sh
composer require vielhuber/chessmcp
```

```php
use vielhuber\chessmcp\chessmcp;

$chess = new chessmcp();
$chess->profile(username: 'hikaru');
$chess->stats(username: 'hikaru');
$chess->games(username: 'hikaru');
$chess->archives(username: 'hikaru');
$chess->monthlyGames(username: 'hikaru', year: 2026, month: 10);
$chess->gamesPgn(username: 'hikaru', year: 2026, month: 10);
$chess->recentGames('hikaru', limit: 10);
```

read-only; no authentication.

## mcp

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

stdio is private. http requires https and `MCP_TOKEN`.

[api documentation](https://www.chess.com/news/view/published-data-api)
