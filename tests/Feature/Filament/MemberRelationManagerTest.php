<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\MemberResource\RelationManagers\AdminsRelationManager;
use App\Filament\Resources\MemberResource\RelationManagers\GuildsRelationManager;
use App\Filament\Resources\MemberResource\RelationManagers\OfficesRelationManager;
use Filament\Tables\Table;
use Tests\TestCase;

class MemberRelationManagerTest extends TestCase
{
    public function test_member_many_to_many_relations_expose_attach_and_detach_actions(): void
    {
        foreach ([
            OfficesRelationManager::class,
            GuildsRelationManager::class,
            AdminsRelationManager::class,
        ] as $relationManagerClass) {
            $relationManager = new $relationManagerClass();
            $table = $relationManager->table(Table::make($relationManager));

            $headerActionNames = array_map(
                fn ($action) => $action->getName(),
                $table->getHeaderActions(),
            );
            $recordActionNames = array_map(
                fn ($action) => $action->getName(),
                $table->getRecordActions(),
            );

            $this->assertContains('attach', $headerActionNames, $relationManagerClass);
            $this->assertContains('detach', $recordActionNames, $relationManagerClass);
        }
    }
}
