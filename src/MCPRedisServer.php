<?php

namespace App;

use Predis\Client;

class MCPRedisServer
{
	private Client $redis;

	public function __construct(
		private readonly Config $config
	) {
		$this->initRedis();
	}

	private function initRedis(): void
	{
		$params = [
			'scheme'   => 'tcp',
			'host'     => $this->config->redisHost,
			'port'     => (int) $this->config->redisPort,
			'database' => $this->config->redisDb,
		];

		if ($this->config->redisPass !== '') {
			$params['password'] = $this->config->redisPass;
		}

		$this->redis = new Client($params);
	}

	/**
	 * Tokenize a Redis command string into an array of arguments,
	 * respecting single- and double-quoted tokens.
	 *
	 * @return string[]
	 */
	private function tokenize(string $command): array
	{
		$tokens = [];
		$current = '';
		$inQuote = null;
		$len = strlen($command);

		for ($i = 0; $i < $len; $i++) {
			$char = $command[$i];

			if ($inQuote !== null) {
				if ($char === $inQuote) {
					$inQuote = null;
				} else {
					$current .= $char;
				}
			} elseif ($char === '"' || $char === "'") {
				$inQuote = $char;
			} elseif ($char === ' ' || $char === "\t") {
				if ($current !== '') {
					$tokens[] = $current;
					$current = '';
				}
			} else {
				$current .= $char;
			}
		}

		if ($current !== '') {
			$tokens[] = $current;
		}

		return $tokens;
	}

	protected function guard(string $commandName): void
	{
		if (in_array(strtolower($commandName), $this->config->blockedCommands, true)) {
			throw new \InvalidArgumentException('Blocked Redis command: ' . strtoupper($commandName));
		}
	}

	public function exec(string $command): mixed
	{
		$parts = $this->tokenize($command);

		if (empty($parts)) {
			throw new \InvalidArgumentException('Empty command.');
		}

		$this->guard($parts[0]);

		try {
			$result = $this->redis->executeRaw($parts);

			if ($result === null) {
				return ['result' => null];
			}

			if (is_array($result)) {
				return $result;
			}

			return ['result' => $result];
		} catch (\Predis\Response\ServerException $e) {
			throw new \RuntimeException('Redis error: ' . $e->getMessage());
		}
	}
}
