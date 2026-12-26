<?php

declare(strict_types=1);

namespace App\Decision\Infrastructure\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\DBAL\Schema\ForeignKeyConstraint;
use Doctrine\DBAL\Schema\TableEditor;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

#[AsDoctrineListener(event: ToolEvents::postGenerateSchema)]
final class DecisionResidentForeignKey
{
    public function postGenerateSchema(GenerateSchemaEventArgs $event): void
    {
        $schema = $event->getSchema();
        if (!$schema->hasTable('decision') || !$schema->hasTable('resident')) {
            return;
        }

        $editor = $schema->edit();
        $editor->modifyTableByUnquotedName('decision', static function (TableEditor $table): void {
            $table->addForeignKeyConstraint(
                ForeignKeyConstraint::editor()
                    ->setUnquotedName('FK_84ACBE488012C5B0')
                    ->setUnquotedReferencingColumnNames('resident_id')
                    ->setUnquotedReferencedTableName('resident')
                    ->setUnquotedReferencedColumnNames('id')
                    ->create()
            );
        });

        $event->setSchema($editor->create());
    }
}
