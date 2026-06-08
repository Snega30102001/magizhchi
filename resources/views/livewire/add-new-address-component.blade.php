<div>
    <div class="container-fluid py-5 px-3 px-lg-0 bg-f6">
        <div class="container d-flex justify-content-center">
            <div class="col-lg-8 bg-w p-3 p-lg-4">
                <h5 class="mb-3 border-bottom pb-3 fw-bold">Delivery Address Info</h5>

                <form wire:submit.prevent="save" class="row g-3" novalidate>
                    {{-- Full Name --}}
                    <div class="col-md-4">
                        <label for="addr_fullname" class="form-label">Full Name</label>
                        <input
                            wire:model.defer="name"
                            type="text"
                            class="form-control"
                            id="addr_fullname"
                            required
                            autocomplete="name"
                            placeholder="Your full name">
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Phone Number --}}
                    <div class="col-md-4">
                        <label for="addr_phone" class="form-label">Phone Number</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">+91</span>
                            <input
                                wire:model.defer="phoneno"
                                type="tel"
                                class="form-control"
                                id="addr_phone"
                                inputmode="numeric"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                autocomplete="tel"
                                placeholder="10-digit number"
                                required>
                        </div>
                        @error('phoneno') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Alternate Phone (optional) --}}
                    <div class="col-md-4">
                        <label for="addr_alt_phone" class="form-label">Alternate No (Optional)</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">+91</span>
                            <input
                                wire:model.defer="alt_phoneno"
                                type="tel"
                                class="form-control"
                                id="addr_alt_phone"
                                inputmode="numeric"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                autocomplete="tel"
                                placeholder="Alternate number">
                        </div>
                        @error('alt_phoneno') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Address --}}
                    <div class="col-md-12">
                        <label for="addr_line1" class="form-label">Address</label>
                        <textarea
                            wire:model.defer="address"
                            class="form-control"
                            id="addr_line1"
                            rows="3"
                            autocomplete="address-line1"
                            placeholder="House/Flat, Street, Area"
                            required></textarea>
                        @error('address') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Locality/Town --}}
                    <div class="col-md-6">
                        <label for="addr_town" class="form-label">Locality/Town</label>
                        <input
                            wire:model.defer="town"
                            type="text"
                            class="form-control"
                            id="addr_town"
                            autocomplete="address-level3"
                            placeholder="Locality / Town"
                            required>
                        @error('town') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- City --}}
                    <div class="col-md-6">
                        <label for="addr_city" class="form-label">City</label>
                        <input
                            wire:model.defer="city"
                            type="text"
                            class="form-control"
                            id="addr_city"
                            autocomplete="address-level2"
                            placeholder="City"
                            required>
                        @error('city') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- State --}}
                    <div class="col-md-6">
                        <label for="addr_state" class="form-label">State</label>
                        <select
                            name="state"
                            id="addr_state"
                            wire:model="state" {{-- use immediate update if you calculate shipping on change --}}
                            class="form-control bg-white text_color"
                            autocomplete="address-level1"
                            required>
                            <option value="" disabled selected>Choose state…</option>
                            @foreach($states ?? [] as $s)
                                <option value="{{ $s->state_name }}">{{ $s->state_name }}</option>
                            @endforeach
                        </select>
                        @error('state') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Pin Code --}}
                    <div class="col-md-6">
                        <label for="addr_pincode" class="form-label">Pin Code</label>
                        <input
                            wire:model.defer="pincode"
                            type="text"
                            class="form-control"
                            id="addr_pincode"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            maxlength="6"
                            autocomplete="postal-code"
                            placeholder="6-digit PIN"
                            required>
                        @error('pincode') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="col-12 text-center mt-4">
                        <button class="btn btn-success col-6 col-lg-3"
                                type="submit"
                                wire:loading.attr="disabled"
                                aria-busy="true">
                            <span wire:loading.remove>Save</span>
                            <span wire:loading>
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Saving…
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@pushOnce('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        // Optional toast hook – requires Toastr loaded globally
        Livewire.on('refreshComponent', function (message) {
            if (window.toastr) toastr.success(message);
            Livewire.emit('refresh');
        });
    });
</script>
@endpushOnce
