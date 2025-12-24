<!-- resources/views/admin/properties/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Edit Property - Admin')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-accent to-gold p-6">
                <h1 class="text-3xl font-serif font-bold text-white">Edit Property</h1>
                <p class="text-white/80 mt-2">Update informasi properti</p>
            </div>

            <form action="{{ route('admin.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Property Title *</label>
                        <input type="text" name="title" required value="{{ old('title', $property->title) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Description *</label>
                        <textarea name="description" rows="5" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">{{ old('description', $property->description) }}</textarea>
                    </div>

                    <!-- Type, Status & Price -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Property Type *</label>
                            <select name="type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                                <option value="">Select Type</option>
                                <option value="house" {{ old('type', $property->type) === 'house' ? 'selected' : '' }}>House</option>
                                <option value="apartment" {{ old('type', $property->type) === 'apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="villa" {{ old('type', $property->type) === 'villa' ? 'selected' : '' }}>Villa</option>
                                <option value="townhouse" {{ old('type', $property->type) === 'townhouse' ? 'selected' : '' }}>Townhouse</option>
                                <option value="land" {{ old('type', $property->type) === 'land' ? 'selected' : '' }}>Land</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status *</label>
                            <select name="status" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                                <option value="available" {{ old('status', $property->status) === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="booked" {{ old('status', $property->status) === 'booked' ? 'selected' : '' }}>Booked</option>
                                <option value="sold" {{ old('status', $property->status) === 'sold' ? 'selected' : '' }}>Sold</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Price (Rp) *</label>
                            <input type="number" name="price" required value="{{ old('price', $property->price) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Location/City *</label>
                            <input type="text" name="location" required value="{{ old('location', $property->location) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Address *</label>
                            <input type="text" name="address" required value="{{ old('address', $property->address) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Specifications -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bedrooms *</label>
                            <input type="number" name="bedrooms" required value="{{ old('bedrooms', $property->bedrooms) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bathrooms *</label>
                            <input type="number" name="bathrooms" required value="{{ old('bathrooms', $property->bathrooms) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Land Size (m²)</label>
                            <input type="number" name="land_size" value="{{ old('land_size', $property->land_size) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Building (m²)</label>
                            <input type="number" name="building_size" value="{{ old('building_size', $property->building_size) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Current Main Image -->
                    @if($property->main_image)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Current Main Image</label>
                        <img src="{{ asset('storage/' . $property->main_image) }}" alt="Current image" class="w-48 h-32 object-cover rounded-lg">
                    </div>
                    @endif

                    <!-- Update Main Image -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Update Main Image (Optional)</label>
                        <input type="file" name="main_image" accept="image/*"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                    </div>

                    <!-- Current Additional Images -->
                    @if($property->images->count() > 0)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Current Additional Images</label>
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($property->images as $image)
                            <div class="relative group">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Property image" class="w-full h-24 object-cover rounded-lg">
                                <button type="button" onclick="deleteImage({{ $image->id }})"
                                        class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full opacity-0 group-hover:opacity-100 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Add New Images -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Add New Images (Optional)</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                    </div>

                    <!-- Facilities -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Facilities</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            @php
                            $defaultFacilities = ['Swimming Pool', 'Gym', 'Parking', 'Garden', 'Security 24/7', 'WiFi', 'Air Conditioning', 'Balcony'];
                            $selectedFacilities = $property->facilities ?? [];
                            @endphp
                            @foreach($defaultFacilities as $facility)
                            <label class="flex items-center p-3 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}"
                                       {{ in_array($facility, $selectedFacilities) ? 'checked' : '' }} class="mr-2">
                                <span class="text-sm">{{ $facility }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Featured -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1"
                                   {{ $property->is_featured ? 'checked' : '' }} class="mr-2">
                            <span class="text-sm font-semibold text-gray-700">Mark as Featured Property</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 btn-primary">
                            Update Property
                        </button>
                        <a href="{{ route('admin.properties.index') }}" class="flex-1 btn-secondary text-center">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function deleteImage(imageId) {
    if (confirm('Are you sure want to delete this image?')) {
        fetch(`/admin/property-images/${imageId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    }
}
</script>
@endsection

<!-- resources/views/user/bookings.blade.php -->
@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-r from-primary to-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-4xl font-serif font-bold text-white mb-2">My Bookings</h1>
            <p class="text-gray-300">Lihat semua booking Anda</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($bookings->count() > 0)
            <div class="space-y-6">
                @foreach($bookings as $booking)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="md:flex">
                        <div class="md:w-1/3">
                            <img src="{{ $booking->property->main_image ? asset('storage/' . $booking->property->main_image) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=400' }}"
                                 alt="{{ $booking->property->title }}"
                                 class="w-full h-64 md:h-full object-cover">
                        </div>
                        <div class="md:w-2/3 p-8">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-2xl font-serif font-bold text-primary mb-2">{{ $booking->property->title }}</h3>
                                    <p class="text-gray-600">{{ $booking->property->location }}</p>
                                </div>
                                <span class="px-4 py-2 rounded-lg text-sm font-semibold
                                    @if($booking->status === 'confirmed') bg-green-100 text-green-700
                                    @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($booking->status === 'cancelled') bg-red-100 text-red-700
                                    @else bg-blue-100 text-blue-700
                                    @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                                <div>
                                    <p class="text-gray-600">Booking Code</p>
                                    <p class="font-semibold">{{ $booking->booking_code }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Booking Date</p>
                                    <p class="font-semibold">{{ $booking->booking_date->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Visit Date</p>
                                    <p class="font-semibold">{{ $booking->visit_date->format('d M Y') }}</p>
                                </div>
                                @if($booking->payment)
                                <div>
                                    <p class="text-gray-600">Payment Amount</p>
                                    <p class="font-semibold text-accent">{{ $booking->payment->formatted_amount }}</p>
                                </div>
                                @endif
                            </div>

                            @if($booking->payment)
                                <div class="flex items-center justify-between pt-4 border-t">
                                    <div>
                                        <p class="text-sm text-gray-600">Payment Status</p>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold inline-block mt-1
                                            {{ $booking->payment->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($booking->payment->status) }}
                                        </span>
                                    </div>
                                    @if($booking->payment->status === 'pending')
                                        <a href="{{ route('payment.show', $booking->payment->uuid) }}" class="btn-primary">
                                            Complete Payment
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <p class="text-gray-600 text-xl mb-4">Belum ada booking</p>
                <a href="{{ route('properties.index') }}" class="btn-primary inline-block">
                    Browse Properties
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
