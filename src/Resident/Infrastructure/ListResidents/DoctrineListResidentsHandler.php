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
            ->select('id', 'town_id', 'address')
            ->from('resident')
            ->orderBy('address')
            ->addOrderBy('id')
            ->setFirstResult($query->pagination->offset())
            ->setMaxResults($query->pagination->limit);

        if ($query->townId !== null) {
            $builder
                ->where('town_id = :townId')
                ->setParameter('townId', $query->townId, ParameterType::INTEGER);
        }

        $residents = [];
        /** @var array{id: string, town_id: int|string, address: string} $row */
        foreach ($builder->executeQuery()->iterateAssociative() as $row) {
            $residents[] = new ResidentView(
                $row['id'],
                (int) $row['town_id'],
                $row['address'],
            );
        }

        return $residents;
    }
}
