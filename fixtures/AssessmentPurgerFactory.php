<?php

declare(strict_types=1);

namespace App\Fixtures;

use Doctrine\Bundle\FixturesBundle\Purger\PurgerFactory;
use Doctrine\Common\DataFixtures\Purger\ORMPurgerInterface;
use Doctrine\ORM\EntityManagerInterface;

/** @implements PurgerFactory<ORMPurgerInterface> */
final class AssessmentPurgerFactory implements PurgerFactory
{
    public function createForEntityManager(
        ?string $emName,
        EntityManagerInterface $em,
        array $excluded = [],
        bool $purgeWithTruncate = false,
    ): ORMPurgerInterface {
        return new class ($em, $excluded) implements ORMPurgerInterface {
            /** @param list<string> $excluded */
            public function __construct(private EntityManagerInterface $em, private readonly array $excluded)
            {
            }

            public function setEntityManager(EntityManagerInterface $em): void
            {
                $this->em = $em;
            }

            public function purge(): void
            {
                // Doctrine's association graph omits foreign keys between modules.
                $tables = ['ride', 'decision_budget', 'decision', 'resident', 'address', 'zone', 'city', 'municipality', 'taxi_company'];
                foreach (array_diff($tables, $this->excluded) as $table) {
                    $this->em->getConnection()->executeStatement('DELETE FROM ' . $table);
                }
            }
        };
    }
}
