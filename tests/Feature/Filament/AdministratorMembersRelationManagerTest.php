<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\AdministratorResource;
use App\Filament\Resources\AdministratorResource\RelationManagers\MembersRelationManager;
use App\Models\Administrator;
use Filament\Tables\Table;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdministratorMembersRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_page_exposes_member_attach_and_detach_actions(): void
    {
        $this->assertContains(MembersRelationManager::class, AdministratorResource::getRelations());

        $relationManager = new MembersRelationManager();
        $table = $relationManager->table(Table::make($relationManager));

        $headerActionNames = array_map(
            fn ($action) => $action->getName(),
            $table->getHeaderActions(),
        );
        $recordActionNames = array_map(
            fn ($action) => $action->getName(),
            $table->getRecordActions(),
        );

        $this->assertContains('attach', $headerActionNames);
        $this->assertContains('detach', $recordActionNames);

        $administrator = Administrator::query()->create(['name' => 'National Excos']);
        $memberId = DB::table('members')->insertGetId([
            'name' => 'Amina Balogun',
            'email' => 'amina@example.test',
        ]);

        $administrator->members()->attach($memberId);

        $this->assertDatabaseHas('administrator_member', [
            'administrator_id' => $administrator->id,
            'member_id' => $memberId,
        ]);

        $administrator->members()->detach($memberId);

        $this->assertDatabaseMissing('administrator_member', [
            'administrator_id' => $administrator->id,
            'member_id' => $memberId,
        ]);
        $this->assertDatabaseHas('members', ['id' => $memberId]);
    }
}
