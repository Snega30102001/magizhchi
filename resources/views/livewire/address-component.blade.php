<div style="min-height:60vh;">
    {{-- Be like water. --}}
    <div class="container px-4 px-lg-0 my-5 height-full">
        <div class="d-flex justify-content-between">
                <h6 class="fw-bold">
                    <a href="{{route('add_new_address')}}" class="text-dark border-2">+ Add Address</a>
                </h6>
                <h6 class="fw-bold">
                    <a href="{{route('product.checkout')}}" class="text-dark border-2"><i class="fa-solid fa-bag-shopping"></i> Place Order</a>
                </h6>
        </div>
        <div class="row mt-4">
            @foreach($address as $address)
                <div class="col-lg-4 p-2">
                    <div class="adress-card border p-3">
                        <div class="row align-items-center def-div border-bottom pb-2">
                            <div class="col-6 d-flex">
                                <!-- Add radio button here -->
                                @if($address->is_updated == '1')
                                <input type="radio" name="selected_address" wire:click="selectAddress({{ $address->id }})" checked>
                                @else
                                <input type="radio" name="selected_address" wire:click="selectAddress({{ $address->id }})">
                                @endif
                                <p class="fw-medium m-0 px-2">{{$address->name}}</p>
                            </div>
                            @if($address->is_updated == '1')
                                <div class="col-6 d-flex justify-content-end">
                                    <div class="def-bx p-2">
                                        <p class="mb-0 small">Default</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col-12 mt-3">
                            <p class="mb-3">
                                {{$address->address}},
                                {{$address->town}},
                                {{$address->city}},
                                {{$address->state}} - {{$address->pincode}}.
                            </p>
                            <p class="mb-0">
                                <span>Contact Number:</span> <span>{{$address->phoneno}}</span>
                            </p>
                        </div>
                        <div class="row align-items-center border-top pt-2 mt-3">
                            <div class="col-6">
                                <p class="fw-medium m-0">
                                    <a href="{{ route('address.edit', ['id' => $address->id]) }}" class="text-dark"><i class="fa-solid fa-pen-to-square c1"></i> Edit</a>
                                </p>
                            </div>
                            <div class="col-6 d-flex justify-content-end">
                                <button wire:click="deleteAddress({{ $address->id }})" class="btn text-danger">
                                    <i class="fa-regular fa-trash-can c1"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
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