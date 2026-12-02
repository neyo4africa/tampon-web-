<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Member;
use App\Models\Country;
use App\Models\State;
use App\Models\Lga;
use Livewire\WithFileUploads;

class MemberManagement extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $country_id, $state_id, $lga_id, $name, $status, $phone, $avatar, $gender, $kin, $blood_group, $address, $guilds, $year_of_registration;
    public $selectedId;

    protected $rules = [
        'country_id' => 'required',
        'state_id' => 'required',
        'lga_id' => 'required',
        'name' => 'required|max:255',
        'status' => 'required|boolean',
        'phone' => 'nullable|max:255',
        'avatar' => 'nullable|image|max:1024',
        'gender' => 'nullable',
        'kin' => 'nullable|max:255',
        'blood_group' => 'nullable|max:255',
        'address' => 'nullable|max:255',
        'guilds' => 'nullable|array',
        'year_of_registration' => 'nullable|date',
    ];

    public function render()
    {
        $query = Member::query()
            ->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('phone', 'like', '%' . $this->search . '%');

        return view('livewire.member-management', [
            'records' => $query->paginate(20),
            'countries' => Country::all(),
            'states' => State::all(),
            'lgas' => Lga::all(),
        ]);
    }
    
    public function updatedSearch()
    {
        // This method is triggered whenever the search input is updated
        $this->resetPage(); // Resets pagination when the search query changes
    }

    public function create()
    {
        $this->validate();
        if ($this->avatar) {
            $this->avatar = $this->avatar->store('avatars', 'public');
        }
        Member::create($this->validate());
        $this->resetInputFields();
        session()->flash('message', 'Record created successfully.');
    }

    public function edit($id)
    {
        $record = Member::findOrFail($id);
        $this->selectedId = $id;
        $this->fill($record->toArray());
    }

    public function update()
    {
        $this->validate();
        $member = Member::find($this->selectedId);
        if ($this->avatar) {
            $this->avatar = $this->avatar->store('avatars', 'public');
        }
        $member->update($this->validate());
        $this->resetInputFields();
        session()->flash('message', 'Record updated successfully.');
    }

    public function delete($id)
    {
        Member::find($id)->delete();
        session()->flash('message', 'Record deleted successfully.');
    }

    private function resetInputFields()
    {
        $this->country_id = null;
        $this->state_id = null;
        $this->lga_id = null;
        $this->name = null;
        $this->status = null;
        $this->phone = null;
        $this->avatar = null;
        $this->gender = null;
        $this->kin = null;
        $this->blood_group = null;
        $this->address = null;
        $this->guilds = null;
        $this->year_of_registration = null;
        $this->selectedId = null;
    }
}
