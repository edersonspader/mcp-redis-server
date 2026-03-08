<?php

require __DIR__ . "/vendor/autoload.php";

use App\Config;
use App\MCPRedisServer;
use Mcp\Server;
use Mcp\Server\Transport\StdioTransport;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

$config = new Config();

$logger = new Logger('mcp');
$logger->pushHandler(new StreamHandler(__DIR__ . '/var/logs/mcp.log', Level::Debug));

$serverInstance = new MCPRedisServer($config);

$server = Server::builder()
	->setServerInfo('redis-mcp', '1.0')
	->setLogger($logger)
	->addTool(
		fn(string $command) => $serverInstance->exec($command),
		'exec',
		'Execute a Redis command',
		null,
		[
			'type' => 'object',
			'properties' => [
				'command' => [
					'type' => 'string',
					'description' => 'The Redis command to execute (e.g. "SET mykey myvalue", "GET mykey", "HGETALL myhash")'
				]
			],
			'required' => ['command']
		]
	)
	->build();

$server->run(new StdioTransport());
