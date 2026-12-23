<?php

declare(strict_types=1);

// Attacks every page before and after the repair:
//
//     php attack.php           all cases
//     php attack.php 05 08     only these

use Lab\Lab;
use Lab\Scenario;

require __DIR__ . '/lab/autoload.php';

$chosen = array_slice($argv, 1);
$scenarios = array_filter(
    Scenario::all(),
    static fn(string $folder) => $chosen === [] || in_array(substr($folder, 0, 2), $chosen, true),
    ARRAY_FILTER_USE_KEY,
);

$surprises = 0;
foreach ($scenarios as $folder => $scenario) {
    echo substr($folder, 0, 2), '  ', $scenario->title, "\n";

    foreach (['before', 'after'] as $version) {
        $lab = new Lab();
        $loot = ($scenario->attack)($lab->visit("/cases/$folder/$version.php"));
        unset($lab);

        printf("    %-7s %s\n", $version, $loot === null ? 'nothing' : "The attacker gets $loot");
        $surprises += ($loot === null) === ($version === 'before') ? 1 : 0;
    }
}

exit($surprises === 0 ? 0 : 1);
