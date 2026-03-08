# MCP Redis Server

> 🇧🇷 [Leia em Português](README.pt-BR.md)

An MCP (Model Context Protocol) server for executing Redis commands.

The Model Context Protocol allows AI applications to connect to external servers to access tools and resources. This server exposes a tool to safely execute Redis commands, with validations to prevent dangerous operations.

## Features

- Execute any Redis command (GET, SET, HGETALL, LPUSH, etc.).
- Automatic validation to block dangerous commands (e.g. FLUSHALL, FLUSHDB, CONFIG).
- Support for arguments with spaces via single or double quotes.
- Configuration via environment variables.
- All operations are logged to `var/logs/mcp.log`.

## Installation

```bash
composer install
```

## Configuration

Environment variables (set directly or via your MCP client's `env` block):

| Variable | Default | Description |
|---|---|---|
| `REDIS_HOST` | `127.0.0.1` | Redis server host |
| `REDIS_PORT` | `6379` | Redis server port |
| `REDIS_PASS` | _(empty)_ | Redis password (leave blank if none) |
| `REDIS_DB` | `0` | Redis database index |
| `REDIS_BLOCKED_COMMANDS` | `flushall,flushdb,config,debug,`<br>`shutdown,slaveof,replicaof,`<br>`bgrewriteaof,bgsave,save` | Comma-separated list of blocked commands |

## Running

```bash
php server.php
```

The server runs over STDIO, waiting for MCP connections.

## Available Tool

### `exec`

Executes a Redis command on the configured server.

**Parameters:**
- `command` (string, required) — The Redis command to execute (e.g. `"SET mykey myvalue"`, `"GET mykey"`, `"HGETALL myhash"`).

**Returns:**
- For commands returning a scalar value: `{ "result": "value" }`.
- For commands returning lists or hashes: an array of values.

**Examples:**
```
SET counter 42
GET counter
INCR counter
HSET user:1 name "John" age 30
HGETALL user:1
LPUSH mylist a b c
LRANGE mylist 0 -1
KEYS *
TTL mykey
```

## VS Code Integration

To use this MCP server in VS Code with GitHub Copilot, add the following to your `settings.json`:

```json
{
  "github.copilot.chat.mcp.servers": {
    "redis": {
      "command": "php",
      "args": ["server.php"],
      "cwd": "/absolute/path/to/project",
      "env": {
        "REDIS_HOST": "127.0.0.1",
        "REDIS_PORT": "6379",
        "REDIS_PASS": "",
        "REDIS_DB": "0",
        "REDIS_BLOCKED_COMMANDS": "flushall,flushdb,config,debug,shutdown,slaveof,replicaof,bgrewriteaof,bgsave,save"
      }
    }
  }
}
```

Replace `/absolute/path/to/project` with the actual path to the project directory and adjust the environment variables as needed.

## Security

- Dangerous commands are blocked before execution.
- The `.env` file should never be committed to the repository.

## Logs

Os logs são gravados em `var/logs/mcp.log`.
