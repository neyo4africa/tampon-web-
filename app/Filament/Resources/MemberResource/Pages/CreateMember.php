<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Livewire\WithFileUploads;

class CreateMember extends CreateRecord
{
    use WithFileUploads;
    
    protected static string $resource = MemberResource::class;
    
    
}
