<?php

$dbFile = __DIR__ . DIRECTORY_SEPARATOR . 'itsm_db';

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "========================================\n";
    echo "   INSPECTION DE LA BASE SQLITE\n";
    echo "========================================\n\n";

    echo "Fichier : $dbFile\n";
    echo "Taille  : " . filesize($dbFile) . " octets\n\n";

    $tables = $pdo->query("
        SELECT name
        FROM sqlite_master
        WHERE type = 'table'
        AND name NOT LIKE 'sqlite_%'
        ORDER BY name
    ")->fetchAll(PDO::FETCH_COLUMN);

    echo "TABLES TROUVEES : " . count($tables) . "\n";
    echo "----------------------------------------\n";

    foreach ($tables as $table) {
        $count = $pdo
            ->query('SELECT COUNT(*) FROM "' . str_replace('"', '""', $table) . '"')
            ->fetchColumn();

        echo sprintf("%-35s %s lignes\n", $table, $count);
    }

    echo "\n========================================\n";
    echo "   STRUCTURE DES TABLES\n";
    echo "========================================\n\n";

    foreach ($tables as $table) {
        echo "\n[" . $table . "]\n";

        $columns = $pdo->query(
            'PRAGMA table_info("' . str_replace('"', '""', $table) . '")'
        )->fetchAll(PDO::FETCH_ASSOC);

        foreach ($columns as $column) {
            echo "  - {$column['name']} : {$column['type']}";

            if ($column['notnull']) {
                echo " NOT NULL";
            }

            if ($column['pk']) {
                echo " PRIMARY KEY";
            }

            if ($column['dflt_value'] !== null) {
                echo " DEFAULT {$column['dflt_value']}";
            }

            echo "\n";
        }
    }

} catch (Throwable $e) {
    echo "\nERREUR : " . $e->getMessage() . "\n";
    exit(1);
}