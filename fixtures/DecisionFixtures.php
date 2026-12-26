<?php

declare(strict_types=1);

namespace App\Fixtures;

use App\Decision\Domain\Model\Decision;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

final class DecisionFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [ResidentFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $today = new DateTimeImmutable('today');
        $start = $today->modify('-1 week');
        $end = $today->modify('+1 year');
        $previous = $today->modify('-1 year');
        $expired = $today->modify('-1 month');

        // E has no decision. F has a valid decision but no company in its zone.
        foreach (['A' => 100, 'B' => 10, 'F' => 100, 'G' => 25, 'H' => 100] as $scenario => $budget) {
            $manager->persist(new Decision(ResidentFixtures::id($scenario), $budget, $start, $end));
        }
        $manager->persist(new Decision(ResidentFixtures::id('C'), 100, $previous, $expired));
        $manager->persist(new Decision(ResidentFixtures::id('D'), 100, $start, $end, $today->modify('-1 day')));
        $manager->persist(new Decision(ResidentFixtures::id('H'), 10, $previous, $expired));
        $manager->flush();
    }
}
