<?php

declare(strict_types=1);

namespace App\Ride\Infrastructure\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\DBAL\Schema\ForeignKeyConstraint;
use Doctrine\DBAL\Schema\TableEditor;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

#[AsDoctrineListener(event: ToolEvents::postGenerateSchema)]
final class RideForeignKeys
{
    public function postGenerateSchema(GenerateSchemaEventArgs $event): void
    {
        $schema = $event->getSchema();
        if (!$schema->hasTable('ride')) {
            return;
        }

        $editor = $schema->edit();
        $editor->modifyTableByUnquotedName('ride', static function (TableEditor $table) use ($schema): void {
            foreach (['taxi_company', 'decision_budget'] as $target) {
                if (!$schema->hasTable($target)) {
                    continue;
                }

                $table->addForeignKeyConstraint(
                    ForeignKeyConstraint::editor()
                        ->setUnquotedName('FK_RIDE_' . strtoupper($target))
                        ->setUnquotedReferencingColumnNames($target . '_id')
                        ->setUnquotedReferencedTableName($target)
                        ->setUnquotedReferencedColumnNames('id')
                        ->create()
                );
            }
        });

        $event->setSchema($editor->create());
    }
}
