<?php

declare(strict_types=1);

// STDOUT ay para lang sa MCP. Huwag mag-echo o var_dump dito.
ini_set('display_errors', 'stderr');

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/../../config/database.php';
require __DIR__ . '/../services/ContentService.php';

use Mcp\Schema\ToolAnnotations;
use Mcp\Server\Server;
use Mcp\Server\Transport\StdioTransport;

$read   = new ToolAnnotations(readOnlyHint: true);
$create = new ToolAnnotations(readOnlyHint: false, destructiveHint: false);
$update = new ToolAnnotations(readOnlyHint: false, destructiveHint: true);

// [tool name, method, description, annotations]
$tools = [
    ['list_destinations', 'listDestinations', 'List tourist destinations.', $read],
    ['get_destination', 'getDestination', 'Get one destination.', $read],
    ['list_posts', 'listPosts', 'List content posts, optionally by status.', $read],
    ['get_post', 'getPost', 'Get one post including its status.', $read],
    ['create_draft', 'createDraft', 'Create a new draft post for a destination.', $create],
    ['update_draft', 'updateDraft', 'Update the title or content of a draft.', $update],
];

$builder = Server::builder()->setServerInfo('tourismcore', '1.0.0');

foreach ($tools as [$name, $method, $description, $annotations]) {
    $builder->addTool(
        [ContentService::class, $method],
        name: $name,
        description: $description,
        annotations: $annotations,
    );
}

$builder->build()->run(new StdioTransport());