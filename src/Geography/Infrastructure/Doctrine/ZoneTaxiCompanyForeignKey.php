<?php

declare(strict_types=1);

namespace App\Geography\Infrastructure\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\DBAL\Schema\ForeignKeyConstraint;
use Doctrine\DBAL\Schema\TableEditor;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

#[AsDoctrineListener(event: ToolEvents::postGenerateSchema)]
final class ZoneTaxiCompanyForeignKey
{
    public function postGenerateSchema(GenerateSchemaEventArgs $event): void
    {
        $schema = $event->getSchema();
        if (!$schema->hasTable('zone') || !$schema->hasTable('taxi_company')) {
            return;
        }

        $editor = $schema->edit();
        $editor->modifyTableByUnquotedName('zone', static function (TableEditor $table): void {
            $table->addForeignKeyConstraint(
                ForeignKeyConstraint::editor()
                    ->setUnquotedName('FK_ZONE_TAXI_COMPANY')
                    ->setUnquotedReferencingColumnNames('taxi_company_id')
                    ->setUnquotedReferencedTableName('taxi_company')
                    ->setUnquotedReferencedColumnNames('id')
                    ->create()
            );
        });

        $event->setSchema($editor->create());
    }
}
