<?php

namespace App;

class Config
{
	public function __construct(
		public string $redisHost = '',
		public string $redisPort = '',
		public string $redisPass = '',
		public int $redisDb = 0,
		public array $blockedCommands = [],
	) {
		$this->redisHost = $this->redisHost ?: getenv('REDIS_HOST') ?: '127.0.0.1';
		$this->redisPort = $this->redisPort ?: getenv('REDIS_PORT') ?: '6379';
		$this->redisPass = $this->redisPass ?: getenv('REDIS_PASS') ?: '';
		$this->redisDb   = $this->redisDb ?: (int) (getenv('REDIS_DB') ?: 0);
		$this->blockedCommands = $this->blockedCommands ?: array_map('strtolower', array_map('trim', explode(
			',',
			getenv('REDIS_BLOCKED_COMMANDS') ?: 'flushall,flushdb,config,debug,shutdown,slaveof,replicaof,bgrewriteaof,bgsave,save'
		)));
	}
}
