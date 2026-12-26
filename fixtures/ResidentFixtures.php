<?php

declare(strict_types=1);

namespace App\Fixtures;

use App\Geography\Domain\Model\Address;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\DBAL\Connection;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Uid\UuidV7;

final class ResidentFixtures extends Fixture implements DependentFixtureInterface
{
    private const array RESIDENTS = [
        'A' => '019b5b00-1234-7890-abcd-000000000001',
        'B' => '019b5b00-1234-7890-abcd-000000000002',
        'C' => '019b5b00-1234-7890-abcd-000000000003',
        'D' => '019b5b00-1234-7890-abcd-000000000004',
        'E' => '019b5b00-1234-7890-abcd-000000000005',
        'F' => '019b5b00-1234-7890-abcd-000000000006',
        'G' => '019b5b00-1234-7890-abcd-000000000007',
        'H' => '019b5b00-1234-7890-abcd-000000000008',
    ];

    public function __construct(private readonly Connection $connection)
    {
    }

    public function getDependencies(): array
    {
        return [GeographyFixtures::class];
    }

    public static function id(string $scenario): UuidV7
    {
        return UuidV7::fromString(self::RESIDENTS[$scenario]);
    }

    public function load(ObjectManager $manager): void
    {
        // The domain generates new IDs. Keep the README's resident IDs stable across resets.
        foreach (self::RESIDENTS as $scenario => $id) {
            $address = $this->getReference($scenario, Address::class);
            $this->connection->insert('resident', [
                'id' => $id,
                'address_id' => (string) $address->id(),
            ]);
        }
    }
}
