<?php

declare(strict_types=1);

namespace Lab\Tests;

use Lab\Lab;
use Lab\Scenario;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CasesTest extends TestCase
{
    private Lab $lab;

    protected function setUp(): void
    {
        $this->lab = new Lab();
    }

    /** @return iterable<string, array{string, Scenario}> */
    public static function cases(): iterable
    {
        foreach (Scenario::all() as $folder => $scenario) {
            yield $folder => [$folder, $scenario];
        }
    }

    #[DataProvider('cases')]
    public function testTheAttackWorksOnThePageThatLooksFine(string $folder, Scenario $scenario): void
    {
        self::assertNotNull(($scenario->attack)($this->lab->visit("/cases/$folder/before.php")));
    }

    #[DataProvider('cases')]
    public function testTheAttackFailsAfterTheRepair(string $folder, Scenario $scenario): void
    {
        self::assertNull(($scenario->attack)($this->lab->visit("/cases/$folder/after.php")));
    }

    #[DataProvider('cases')]
    public function testThePageDidItsJobAllAlong(string $folder, Scenario $scenario): void
    {
        self::assertTrue(($scenario->normalUse)($this->lab->visit("/cases/$folder/before.php")));
    }

    /** A page that refuses everybody is safe too, but nobody would call it repaired. */
    #[DataProvider('cases')]
    public function testThePageStillDoesItsJobAfterTheRepair(string $folder, Scenario $scenario): void
    {
        self::assertTrue(($scenario->normalUse)($this->lab->visit("/cases/$folder/after.php")));
    }
}
