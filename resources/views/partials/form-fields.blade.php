<div class="form-group">
    <label for="country_id">Country</label>
    <select wire:model="country_id" class="form-control">
        <option value="">Select Country</option>
        @foreach($countries as $country)
            <option value="{{ $country->id }}">{{ $country->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="state_id">State</label>
    <select wire:model="state_id" class="form-control">
        <option value="">Select State</option>
        @foreach($states as $state)
            <option value="{{ $state->id }}">{{ $state->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="lga_id">LGA</label>
    <select wire:model="lga_id" class="form-control">
        <option value="">Select LGA</option>
        @foreach($lgas as $lga)
            <option value="{{ $lga->id }}">{{ $lga->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Name</label>
    <input type="text" wire:model="name" class="form-control">
</div>

<div class="form-group">
    <label>Phone</
