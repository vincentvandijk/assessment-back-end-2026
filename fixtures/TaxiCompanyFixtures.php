<?php

declare(strict_types=1);

namespace App\Fixtures;

use App\TaxiCompany\Domain\Model\TaxiCompany;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class TaxiCompanyFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach (['Amstel Taxi', 'Domstad Taxi'] as $name) {
            $company = new TaxiCompany($name);
            $manager->persist($company);
            $this->addReference($name, $company);
        }

        $manager->flush();
    }
}
