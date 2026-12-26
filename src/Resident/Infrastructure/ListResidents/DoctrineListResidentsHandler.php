<?php

declare(strict_types=1);

namespace App\Resident\Infrastructure\ListResidents;

use App\Resident\Application\ListResidents\ListResidentsHandler;
use App\Resident\Application\ListResidents\ListResidentsQuery;
use App\Resident\Application\ResidentView;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Doctrine\DBAL\ParameterType;

final readonly class DoctrineListResidentsHandler implements ListResidentsHandler
{
    public function __construct(private Connection $connection)
    {
    }

    /** @throws Exception */
    public function __invoke(ListResidentsQuery $query): array
    {
        $builder = $this->connection
            ->createQueryBuilder()
            ->select('r.id', 'c.municipality_id', 'r.address')
            ->from('resident', 'r')
            ->innerJoin('r', 'city', 'c', 'c.id = r.city_id')
            ->orderBy('r.address')
            ->addOrderBy('r.id')
            ->setFirstResult($query->pagination->offset())
            ->setMaxResults($query->pagination->limit);

        if ($query->municipalityId !== null) {
            $builder
                ->where('c.municipality_id = :municipalityId')
                ->setParameter('municipalityId', $query->municipalityId, ParameterType::STRING);
        }

        $residents = [];
        /** @var array{id: string, municipality_id: string, address: string} $row */
        foreach ($builder->executeQuery()->iterateAssociative() as $row) {
            $residents[] = new ResidentView(
                $row['id'],
                $row['municipality_id'],
                $row['address'],
            );
        }

        return $residents;
    }
}
