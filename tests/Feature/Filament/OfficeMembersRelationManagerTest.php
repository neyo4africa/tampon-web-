<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\OfficeResource;
use App\Filament\Resources\OfficeResource\RelationManagers\MembersRelationManager;
use App\Models\Office;
use Filament\Tables\Table;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OfficeMembersRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_office_page_exposes_member_attach_and_detach_actions(): void
    {
        $this->assertContains(MembersRelationManager::class, OfficeResource::getRelations());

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

        $office = Office::query()->create(['title' => 'National President']);
        $memberId = DB::table('members')->insertGetId([
            'name' => 'Amina Balogun',
            'email' => 'amina@example.test',
        ]);

        $office->members()->attach($memberId);

        $this->assertDatabaseHas('member_office', [
            'office_id' => $office->id,
            'member_id' => $memberId,
        ]);

        $office->members()->detach($memberId);

        $this->assertDatabaseMissing('member_office', [
            'office_id' => $office->id,
            'member_id' => $memberId,
        ]);
        $this->assertDatabaseHas('members', ['id' => $memberId]);
    }
}
