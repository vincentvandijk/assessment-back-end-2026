<?php

declare(strict_types=1);

namespace App\Resident\Infrastructure\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\DBAL\Schema\ForeignKeyConstraint;
use Doctrine\DBAL\Schema\TableEditor;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

#[AsDoctrineListener(event: ToolEvents::postGenerateSchema)]
final class ResidentAddressForeignKey
{
    public function postGenerateSchema(GenerateSchemaEventArgs $event): void
    {
        $schema = $event->getSchema();
        if (!$schema->hasTable('resident') || !$schema->hasTable('address')) {
            return;
        }

        $editor = $schema->edit();
        $editor->modifyTableByUnquotedName('resident', static function (TableEditor $table): void {
            $table->addForeignKeyConstraint(
                ForeignKeyConstraint::editor()
                    ->setUnquotedName('FK_1D03DA06F5B7AF75')
                    ->setUnquotedReferencingColumnNames('address_id')
                    ->setUnquotedReferencedTableName('address')
                    ->setUnquotedReferencedColumnNames('id')
                    ->create()
            );
        });

        $event->setSchema($editor->create());
    }
}
