<!-- resources/views/admin/properties/index.blade.php -->
@extends('layouts.app')

@section('title', 'Manage Properties - Admin')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="bg-gradient-to-r from-primary to-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-serif font-bold text-white mb-2">Properties Management</h1>
                    <p class="text-gray-300">Kelola semua properti</p>
                </div>
                <a href="{{ route('admin.properties.create') }}" class="btn-primary">
                    + Add Property
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($properties->count() > 0)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($properties as $property)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img class="h-16 w-16 rounded-lg object-cover"
                                         src="{{ $property->main_image ? asset('storage/' . $property->main_image) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=200' }}"
                                         alt="{{ $property->title }}">
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-primary">{{ $property->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $property->location }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-accent/10 text-accent">
                                    {{ ucfirst($property->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-accent">{{ $property->formatted_price }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                    {{ $property->status === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($property->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <a href="{{ route('properties.show', $property->slug) }}" class="text-blue-600 hover:text-blue-900" target="_blank">View</a>
                                <a href="{{ route('admin.properties.edit', $property->id) }}" class="text-accent hover:text-gold">Edit</a>
                                <form action="{{ route('admin.properties.destroy', $property->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $properties->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <div class="text-gray-400 text-xl mb-4">Belum ada properti</div>
                <a href="{{ route('admin.properties.create') }}" class="btn-primary inline-block">Tambah Property Pertama</a>
            </div>
        @endif
    </div>
</div>
@endsection

<!-- resources/views/admin/properties/create.blade.php -->
@extends('layouts.app')

@section('title', 'Add New Property - Admin')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-accent to-gold p-6">
                <h1 class="text-3xl font-serif font-bold text-white">Add New Property</h1>
                <p class="text-white/80 mt-2">Tambahkan properti baru ke sistem</p>
            </div>

            <form action="{{ route('admin.properties.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf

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
                        <input type="text" name="title" required value="{{ old('title') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Description *</label>
                        <textarea name="description" rows="5" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">{{ old('description') }}</textarea>
                    </div>

                    <!-- Type & Price -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Property Type *</label>
                            <select name="type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                                <option value="">Select Type</option>
                                <option value="house" {{ old('type') === 'house' ? 'selected' : '' }}>House</option>
                                <option value="apartment" {{ old('type') === 'apartment' ? 'selected' : '' }}>Apartment</option>
                                <option value="villa" {{ old('type') === 'villa' ? 'selected' : '' }}>Villa</option>
                                <option value="townhouse" {{ old('type') === 'townhouse' ? 'selected' : '' }}>Townhouse</option>
                                <option value="land" {{ old('type') === 'land' ? 'selected' : '' }}>Land</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Price (Rp) *</label>
                            <input type="number" name="price" required value="{{ old('price') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Location/City *</label>
                            <input type="text" name="location" required value="{{ old('location') }}"
                                   placeholder="e.g. Malang"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Address *</label>
                            <input type="text" name="address" required value="{{ old('address') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Specifications -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bedrooms *</label>
                            <input type="number" name="bedrooms" required value="{{ old('bedrooms', 0) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bathrooms *</label>
                            <input type="number" name="bathrooms" required value="{{ old('bathrooms', 0) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Land Size (m²)</label>
                            <input type="number" name="land_size" value="{{ old('land_size') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Building (m²)</label>
                            <input type="number" name="building_size" value="{{ old('building_size') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Images -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Main Image *</label>
                        <input type="file" name="main_image" required accept="image/*"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        <p class="text-xs text-gray-500 mt-1">Max size: 2MB (JPG, PNG)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Additional Images</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent">
                        <p class="text-xs text-gray-500 mt-1">Upload multiple images</p>
                    </div>

                    <!-- Facilities -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Facilities</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3" id="facilities-container">
                            @php
                            $defaultFacilities = ['Swimming Pool', 'Gym', 'Parking', 'Garden', 'Security 24/7', 'WiFi', 'Air Conditioning', 'Balcony'];
                            @endphp
                            @foreach($defaultFacilities as $facility)
                            <label class="flex items-center p-3 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}" class="mr-2">
                                <span class="text-sm">{{ $facility }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Featured -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" class="mr-2">
                            <span class="text-sm font-semibold text-gray-700">Mark as Featured Property</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit" class="flex-1 btn-primary">
                            Save Property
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
@endsection
