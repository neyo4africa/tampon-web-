<div class="container">
    <div class="mb-2">
        <input type="text" wire:model.defer="search" placeholder="Search..." class="form-control mb-2">

    </div>

    <button type="button" class="btn btn-primary mb-2" data-toggle="modal" data-target="#createModal">
        Add New Record
    </button>

    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <table class="table table-hover">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
                <tr>
                    <td>{{ $record->name }}</td>
                    <td>{{ $record->phone }}</td>
                    <td>{{ $record->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <button wire:click="edit({{ $record->id }})" class="btn btn-info" data-toggle="modal" data-target="#editModal">Edit</button>
                        <!--<button wire:click="delete({{ $record->id }})" class="btn btn-danger">Delete</button>-->
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    {{ $records->links() }}

    <!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="createModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModalLabel">Create Record</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="create">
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
                        <label for="name">Name</label>
                        <input type="text" wire:model="name" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" wire:model="phone" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <input type="checkbox" wire:model="status">
                    </div>



                <!-- Preview and Cropper Modal -->
                <div class="form-group">
                <label for="avatar">Avatar</label>
                <input type="file" id="avatarInput" class="form-control" wire:model="avatar" accept="image/*">
            
                <!-- Preview and Cropper Modal -->
                <div class="modal fade" id="avatarModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Crop Your Avatar</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="img-container">
                                    <img id="avatarPreview" src="">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" id="cropAvatar">Crop & Save</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- Avatar Preview -->
                    @if ($avatar)
                        <div class="mt-3">
                            <label>Avatar Preview:</label>
                            <img id="croppedAvatarPreview" src="{{ $avatar->temporaryUrl() }}" alt="Avatar Preview" style="max-width: 100px; max-height: 100px;">
                        </div>
                
                        <!-- Filter Controls -->
                        <div class="mt-3">
                            <label for="brightness">Brightness:</label>
                            <input type="range" id="brightness" min="0.5" max="2" step="0.1" value="1">
                
                            <label for="contrast">Contrast:</label>
                            <input type="range" id="contrast" min="0.5" max="2" step="0.1" value="1">
                
                            <label for="grayscale">Grayscale:</label>
                            <input type="range" id="grayscale" min="0" max="1" step="0.1" value="0">
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select wire:model="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                    <div class="form-group">
                        <label for="kin">Next of Kin</label>
                        <input type="text" wire:model="kin" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="blood_group">Blood Group</label>
                        <input type="text" wire:model="blood_group" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" wire:model="address" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="guilds">Guilds</label>
                        <select wire:model="guilds" class="form-control" multiple>
                            <!-- List of Guilds -->
                           
                                <option value="">guild 1</option>
                                <option value="">guild 2</option>
                           
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="year_of_registration">Year of Registration</label>
                        <input type="date" wire:model="year_of_registration" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

    <!-- Edit Modal -->
<div class="modal fade" id="editModal" wire:ignore.self tabindex="-1" role="dialog" aria-labelledby="editModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Record</h5> <!-- Corrected label id -->
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="update">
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
                        <label for="name">Name</label>
                        <input type="text" wire:model="name" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" wire:model="phone" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <input type="checkbox" wire:model="status">
                    </div>



                <!-- Avatar Cropper Modal -->
                <div class="modal fade" id="avatarModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Crop Your Avatar</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="img-container">
                                    <img id="avatarPreview" src="" class="img-fluid" style="max-width: 100%; height: auto;">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" id="cropAvatar">Crop & Save</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </div>


                    <!-- Avatar Preview -->
                    @if ($avatar)
                        <div class="mt-3">
                            <label>Avatar Preview:</label>
                            <img id="croppedAvatarPreview" src="{{ $avatar->temporaryUrl() }}" alt="Avatar Preview" class="img-fluid" style="max-width: 100%; height: auto;">
                        </div>
                    
                        <!-- Filter Controls -->
                        <div class="mt-3">
                            <label for="brightness">Brightness:</label>
                            <input type="range" id="brightness" min="0.5" max="2" step="0.1" value="1">
                            
                            <label for="contrast">Contrast:</label>
                            <input type="range" id="contrast" min="0.5" max="2" step="0.1" value="1">
                            
                            <label for="grayscale">Grayscale:</label>
                            <input type="range" id="grayscale" min="0" max="1" step="0.1" value="0">
                        </div>
                    @endif

                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select wire:model="gender" class="form-control">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                    <div class="form-group">
                        <label for="kin">Next of Kin</label>
                        <input type="text" wire:model="kin" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="blood_group">Blood Group</label>
                        <input type="text" wire:model="blood_group" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" wire:model="address" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="guilds">Guilds</label>
                        <select wire:model="guilds" class="form-control" multiple>
                            <!-- List of Guilds -->
                           
                                <option value="">guild 1</option>
                                <option value="">guild 2</option>
                           
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="year_of_registration">Year of Registration</label>
                        <input type="date" wire:model="year_of_registration" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

    
    <script>
    let cropper;
    const brightnessSlider = document.getElementById('brightness');
    const contrastSlider = document.getElementById('contrast');
    const grayscaleSlider = document.getElementById('grayscale');
    const croppedAvatarPreview = document.getElementById('croppedAvatarPreview');

    document.getElementById('avatarInput').addEventListener('change', function (event) {
        let files = event.target.files;
        if (files && files.length > 0) {
            let reader = new FileReader();
            reader.onload = function (e) {
                let avatarPreview = document.getElementById('avatarPreview');
                avatarPreview.src = e.target.result;
                $('#avatarModal').modal('show');

                if (cropper) {
                    cropper.destroy();
                }
                cropper = new Cropper(avatarPreview, {
                    aspectRatio: 1,
                    viewMode: 1,
                    background: false,
                    autoCropArea: 1,
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    document.getElementById('cropAvatar').addEventListener('click', function () {
        let canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
        });
        canvas.toBlob(function (blob) {
            let fileInputElement = document.getElementById('avatarInput');
            let file = new File([blob], 'cropped-avatar.png', { type: 'image/png' });
            let dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInputElement.files = dataTransfer.files;
            $('#avatarModal').modal('hide');

            // Show the cropped image in the preview
            croppedAvatarPreview.src = canvas.toDataURL('image/png');
        });
    });

    // Function to apply filters dynamically
    function applyFilters() {
        let brightness = brightnessSlider.value;
        let contrast = contrastSlider.value;
        let grayscale = grayscaleSlider.value;

        croppedAvatarPreview.style.filter = `brightness(${brightness}) contrast(${contrast}) grayscale(${grayscale})`;
    }

    // Event listeners for the filter sliders
    brightnessSlider.addEventListener('input', applyFilters);
    contrastSlider.addEventListener('input', applyFilters);
    grayscaleSlider.addEventListener('input', applyFilters);
    
    
    document.addEventListener('livewire:load', function () {
    Livewire.hook('message.processed', (message, component) => {
        $('#editModal').modal('show');  // Force open the modal when the Livewire component updates
        });
    });
</script>



    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>

</div>
