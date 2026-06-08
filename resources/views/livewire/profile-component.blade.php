<div>
    {{-- Nothing in the world is as soft and yielding as water. --}}
    <div class="container-fluid py-5 px-3 px-lg-0 bg-f6 ">
    <div class="container d-flex justify-content-center ">
        <div class="col-lg-8 bg-w p-3">
            <div class="col-12 d-flex flex-column align-items-center mb-4">
              <div class="col-12 d-flex flex-column align-items-center">
                <div class="profile-new mb-4">
                    <h2 class="fw-bold text-white mb-0">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</h2>
                </div>
                <div class="h5 fw-medium fs-4">{{auth()->user()->name}}</div>
            </div>

            </div>

            <form wire:submit.prevent="save" class="row g-3">
              @csrf
              <div class="col-md-12">
                  <label for="validationCustom01" class="form-label">Full Name</label>
                  <input type="text" wire:model="name" class="form-control" id="validationCustom01" required>
                  @error('name') <span class="text-danger">{{ $message }}</span> @enderror
              </div>

              <div class="col-md-12">
                  <label for="validationCustom02" class="form-label">Mail Id</label>
                  <input type="email" wire:model="email" class="form-control" id="validationCustom02" readonly required>
                  @error('email') <span class="text-danger">{{ $message }}</span> @enderror
              </div>

              <div class="col-md-12">
                  <label for="validationCustom03" class="form-label">Phone Number</label>
                  <input type="tel" wire:model="phoneno" class="form-control" id="validationCustom03" required>
                  @error('phoneno') <span class="text-danger">{{ $message }}</span> @enderror
              </div>

              <div class="col-12">
                  <button class="btn btn-success" type="submit">Save Changes</button>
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