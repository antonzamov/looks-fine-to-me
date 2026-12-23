<?php

declare(strict_types=1);

namespace Lab;

/** What attack.php in the folder of a case returns. */
final readonly class Scenario
{
    /**
     * @param \Closure(Visitor): bool    $normalUse whether the page does its job
     * @param \Closure(Visitor): ?string $attack    what the attacker got, or null for nothing
     */
    public function __construct(
        public string $title,
        public \Closure $normalUse,
        public \Closure $attack,
    ) {}

    /** @return array<string, self> by the name of the folder */
    public static function all(): array
    {
        $scenarios = [];
        foreach (glob(dirname(__DIR__) . '/cases/*/attack.php') ?: [] as $file) {
            $scenarios[basename(dirname($file))] = require $file;
        }

        return $scenarios;
    }
}
