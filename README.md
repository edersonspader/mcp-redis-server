# MCP Redis Server

Servidor MCP (Model Context Protocol) para execução de comandos Redis.

O Model Context Protocol (MCP) permite que aplicações de IA se conectem a servidores externos para acessar ferramentas e recursos. Este servidor expõe uma ferramenta para executar comandos Redis de forma segura, com validações para prevenir operações perigosas.

## Funcionalidades

- Execução de qualquer comando Redis (GET, SET, HGETALL, LPUSH, etc.).
- Validação automática para bloquear comandos perigosos (ex: FLUSHALL, FLUSHDB, CONFIG).
- Suporte a argumentos com espaços via aspas simples ou duplas.
- Configuração via variáveis de ambiente.
- Logging de todas as operações em `var/logs/mcp.log`.

## Instalação

```bash
composer install
```

## Configuração

Copie o arquivo `.env.example` para `.env` e ajuste as variáveis conforme necessário:

```bash
cp .env.example .env
```

Variáveis de ambiente:
- `REDIS_HOST` (padrão: 127.0.0.1) - Host do servidor Redis
- `REDIS_PORT` (padrão: 6379) - Porta do servidor Redis
- `REDIS_PASS` (padrão: vazio) - Senha do Redis (deixe em branco se não houver)
- `REDIS_DB` (padrão: 0) - Índice do banco de dados Redis
- `REDIS_BLOCKED_COMMANDS` (padrão: flushall,flushdb,config,debug,shutdown,slaveof,replicaof,bgrewriteaof,bgsave,save) - Comandos bloqueados, separados por vírgula

## Execução

```bash
composer serve
# ou
php server.php
```

O servidor é executado via STDIO, aguardando conexões MCP.

## Ferramenta disponível

### `exec`

Executa um comando Redis no servidor configurado.

**Parâmetros:**
- `command` (string, obrigatório) — O comando Redis a executar (ex: `"SET mykey myvalue"`, `"GET mykey"`, `"HGETALL myhash"`).

**Retorno:**
- Para comandos que retornam um valor simples: `{ "result": "valor" }`.
- Para comandos que retornam listas ou hashes: array com os valores.

**Exemplos:**
```
SET counter 42
GET counter
INCR counter
HSET user:1 name "João" age 30
HGETALL user:1
LPUSH mylist a b c
LRANGE mylist 0 -1
KEYS *
TTL mykey
```

## Integração com VS Code

Para usar este servidor MCP no VS Code com o GitHub Copilot, edite o `settings.json` e adicione:

```json
{
  "github.copilot.chat.mcp.servers": {
    "redis": {
      "command": "php",
      "args": ["server.php"],
      "cwd": "/caminho/absoluto/para/o/projeto",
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

Substitua `/caminho/absoluto/para/o/projeto` pelo caminho real do diretório do projeto e ajuste as variáveis de ambiente conforme necessário.

## Segurança

- Comandos perigosos são bloqueados antes da execução.
- O arquivo `.env` nunca deve ser commitado no repositório.

## Logs

Os logs são gravados em `var/logs/mcp.log`.
