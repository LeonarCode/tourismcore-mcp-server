<?php

declare(strict_types=1);

require __DIR__ . '/config/database.php';

db()->exec('CREATE TABLE IF NOT EXISTS migrations (name TEXT PRIMARY KEY)');

foreach (glob(__DIR__ . '/databases/*.sql') as $file) {
    $name = basename($file);

    $check = db()->prepare('SELECT COUNT(*) FROM migrations WHERE name = ?');
    $check->execute([$name]);

    if ($check->fetchColumn() > 0) {
        continue; // tapos na ito
    }

    db()->beginTransaction();
    db()->exec(file_get_contents($file));
    db()->prepare('INSERT INTO migrations (name) VALUES (?)')->execute([$name]);
    db()->commit();

    echo "Migrated: $name" . PHP_EOL;
}

echo 'Done.' . PHP_EOL;