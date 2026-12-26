<?php

declare(strict_types=1);

namespace App\Fixtures;

use App\Geography\Domain\Model\Address;
use App\Geography\Domain\Model\City;
use App\Geography\Domain\Model\Municipality;
use App\Geography\Domain\Model\Zone;
use App\TaxiCompany\Domain\Model\TaxiCompany;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

final class GeographyFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [TaxiCompanyFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $amsterdam = new Municipality('Amsterdam');
        $utrecht = new Municipality('Utrecht');
        $ams = new City($amsterdam, 'Amsterdam');
        $utr = new City($utrecht, 'Utrecht');
        $west = new Zone($ams, 'West', $this->getReference('Amstel Taxi', TaxiCompany::class)->id());
        $centre = new Zone($utr, 'Centrum', $this->getReference('Domstad Taxi', TaxiCompany::class)->id());
        $east = new Zone($utr, 'Oost');

        foreach ([$amsterdam, $utrecht, $ams, $utr, $west, $centre, $east] as $entity) {
            $manager->persist($entity);
        }

        $addresses = [
            'A' => new Address($west, 'Kade', 1, '1051 AA'),
            'B' => new Address($west, 'Kade', 2, '1051 AA'),
            'C' => new Address($west, 'Kade', 3, '1051 AA'),
            'D' => new Address($centre, 'Markt', 4, '3511 BB'),
            'E' => new Address($centre, 'Markt', 5, '3511 BB'),
            'F' => new Address($east, 'Parklaan', 6, '3581 CC'),
            'G' => new Address($centre, 'Markt', 7, '3511 BB', 'A'),
        ];
        foreach ($addresses as $scenario => $address) {
            $manager->persist($address);
            $this->addReference($scenario, $address);
        }
        $this->addReference('H', $addresses['A']);
        $manager->flush();
    }
}
