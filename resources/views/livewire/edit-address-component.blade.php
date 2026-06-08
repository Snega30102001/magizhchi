<div>
    {{-- The Master doesn't talk, he acts. --}}
    <div class="container-fluid py-5 px-3 px-lg-0 bg-f6">
        <div class="container d-flex justify-content-center">
            <div class="col-lg-8 bg-w p-3 p-lg-4">
                <h5 class="mb-3 border-bottom pb-3 fw-bold">Delivery Address Info</h5>
                <!-- Livewire Form Component -->
                    <form wire:submit.prevent="edit" class="row g-3">
                        @csrf
                        <!-- Full Name Input -->
                        <div class="col-md-4">
                            <label for="validationCustom01" class="form-label">Full Name</label>
                            <input wire:model="name" type="text" class="form-control" id="validationCustom01" required>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="invalid-feedback">
                                Please enter your full name.
                            </div>
                        </div>
                        
                        <!-- Phone Number Input -->
                        <div class="col-md-4">
                            <label for="validationCustom02" class="form-label">Phone Number</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text" id="inputGroupPrepend">+91</span>
                                <input wire:model="phoneno" type="tel" class="form-control" id="validationCustom02" aria-describedby="inputGroupPrepend" required>
                                @error('phoneno') <span class="text-danger">{{ $message }}</span> @enderror
                                <div class="invalid-feedback">
                                    Please enter your phone number.
                                </div>
                            </div>
                        </div>

                        <!-- Alternate Phone Number Input -->
                        <div class="col-md-4">
                            <label for="validationCustom03" class="form-label">Alternate No (Optional)</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text" id="inputGroupPrepend">+91</span>
                                <input wire:model="alt_phoneno" type="tel" class="form-control" id="validationCustom03" aria-describedby="inputGroupPrepend">
                                @error('alt_phoneno') <span class="text-danger">{{ $message }}</span> @enderror
                                <div class="invalid-feedback">
                                    Please enter your phone number.
                                </div>
                            </div>
                        </div>


                        <!-- Address Input -->
                        <div class="col-md-12">
                            <label for="validationCustom05" class="form-label">Address</label>
                            <textarea wire:model="address" class="form-control" id="validationCustom05" required></textarea>
                            @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="invalid-feedback">
                                Please enter your Address.
                            </div>
                        </div>

                        <!-- Town Input -->
                        <div class="col-md-6">
                            <label for="validationCustom06" class="form-label">Locality/Town</label>
                            <input wire:model="town" type="text" class="form-control" id="validationCustom06" required>
                            @error('town') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="invalid-feedback">
                                Please enter your Locality/Town.
                            </div>
                        </div>

                        <!-- City Input -->
                        <div class="col-md-6">
                            <label for="validationCustom07" class="form-label">City</label>
                            <input wire:model="city" type="text" class="form-control" id="validationCustom07" required>
                            @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="invalid-feedback">
                                Please enter your city.
                            </div>
                        </div>

                        <!-- State Input -->
                        <div class="col-md-6">
                            <label for="validationCustom08" class="form-label">State</label>
                                <select name="state" wire:model="state" class="text_color bg-white form-control" required>
                                    @if($states)
                                        @foreach($states as $state)
                                            <option value="{{ $state->state_name }}">{{ $state->state_name }}</option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>Loading...</option>
                                    @endif
                                </select>
                                @error('state') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="invalid-feedback">
                                Please enter your state.
                            </div>
                        </div>

                        <!-- Pin Code Input -->
                        <div class="col-md-6">
                            <label for="validationCustom04" class="form-label">Pin Code</label>
                            <input wire:model="pincode" type="number" class="form-control" id="validationCustom04" required>
                            @error('pincode') <span class="text-danger">{{ $message }}</span> @enderror
                            <div class="invalid-feedback">
                                Please provide a valid pin code.
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12 text-center mt-4">
                            <button class="btn btn-success col-6 col-lg-3" type="submit">Save</button>
                        </div>
                    </form>
            </div>
        </div>
  </div>
</div>
@push('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        Livewire.on('refreshComponent', function (message) {
            // Show Toastr message
            toastr.success(message);
            
            // Refresh the Livewire component
            Livewire.emit('refresh');
        });
    });
</script>
@endpush