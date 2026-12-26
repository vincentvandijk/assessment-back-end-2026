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
            ->select('r.id', 'c.municipality_id', 'a.street', 'a.house_number', 'a.house_number_addition', 'a.postal_code')
            ->from('resident', 'r')
            ->innerJoin('r', 'address', 'a', 'a.id = r.address_id')
            ->innerJoin('a', 'zone', 'z', 'z.id = a.zone_id')
            ->innerJoin('z', 'city', 'c', 'c.id = z.city_id')
            ->orderBy('a.street')
            ->addOrderBy('a.house_number')
            ->addOrderBy('a.house_number_addition')
            ->addOrderBy('r.id')
            ->setFirstResult($query->pagination->offset())
            ->setMaxResults($query->pagination->limit);

        if ($query->municipalityId !== null) {
            $builder
                ->where('c.municipality_id = :municipalityId')
                ->setParameter('municipalityId', $query->municipalityId, ParameterType::STRING);
        }

        $residents = [];
        /** @var array{
         *     id: string, municipality_id: string, street: string, house_number: int|string,
         *     house_number_addition: ?string, postal_code: string
         * } $row */
        foreach ($builder->executeQuery()->iterateAssociative() as $row) {
            $residents[] = new ResidentView(
                $row['id'],
                $row['municipality_id'],
                sprintf(
                    '%s %s%s, %s',
                    $row['street'],
                    $row['house_number'],
                    $row['house_number_addition'] ?? '',
                    $row['postal_code'],
                ),
            );
        }

        return $residents;
    }
}
