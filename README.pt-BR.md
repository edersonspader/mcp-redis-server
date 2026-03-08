# MCP Redis Server

> 🇺🇸 [Read in English](README.md)

Servidor MCP (Model Context Protocol) para execução de comandos Redis.

O Model Context Protocol permite que aplicações de IA se conectem a servidores externos para acessar ferramentas e recursos. Este servidor expõe uma ferramenta para executar comandos Redis de forma segura, com validações para prevenir operações perigosas.

## Funcionalidades

- Execução de qualquer comando Redis (GET, SET, HGETALL, LPUSH, etc.).
- Validação automática para bloquear comandos perigosos (ex: FLUSHALL, FLUSHDB, CONFIG).
- Suporte a argumentos com espaços via aspas simples ou duplas.
- Configuração via variáveis de ambiente.
- Todas as operações são registradas em `var/logs/mcp.log`.

## Instalação

```bash
composer install
```

## Configuração

Variáveis de ambiente (defina diretamente ou via bloco `env` do seu cliente MCP):

| Variável | Padrão | Descrição |
|---|---|---|
| `REDIS_HOST` | `127.0.0.1` | Host do servidor Redis |
| `REDIS_PORT` | `6379` | Porta do servidor Redis |
| `REDIS_PASS` | _(vazio)_ | Senha do Redis (deixe em branco se não houver) |
| `REDIS_DB` | `0` | Índice do banco de dados Redis |
| `REDIS_BLOCKED_COMMANDS` | `flushall,flushdb,config,debug,`<br>`shutdown,slaveof,replicaof,`<br>`bgrewriteaof,bgsave,save` | Lista de comandos bloqueados, separados por vírgula |

## Execução

```bash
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

Para usar este servidor MCP no VS Code com o GitHub Copilot, adicione o seguinte ao seu `settings.json`:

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
