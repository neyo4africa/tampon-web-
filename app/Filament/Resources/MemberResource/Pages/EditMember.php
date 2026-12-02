<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Livewire\WithFileUploads;

class EditMember extends EditRecord
{
    use WithFileUploads;
    
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Validate the uploaded avatar before proceeding
        $this->validate([
            'avatar' => 'required|file|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        if (isset($data['avatar'])) {
            // Save the processed avatar image file
            $data['avatar'] = $this->saveAvatar($data['avatar']);
        }
    
        return $data;
    }
    
    protected function saveAvatar($file)
    {
        // Ensure the image is processed and saved correctly.
        $imagePath = $file->store('tampan-google', 'public');  
        return $imagePath;
    }
}
