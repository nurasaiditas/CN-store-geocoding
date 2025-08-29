<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Employee Dashboard - Store Geocoding
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Add Store Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium mb-4">Add New Store</h3>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="storeForm" action="{{ route('employee.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer Name *</label>
                                <input type="text" name="customer_name" id="customer_name" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter customer name">
                            </div>
                            
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number *</label>
                                <input type="text" name="phone_number" id="phone_number" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter phone number">
                            </div>
                        </div>
                        
                        <!-- Hidden fields for coordinates and location data -->
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                        <input type="hidden" name="address" id="address">
                        <input type="hidden" name="city" id="city">
                        <input type="hidden" name="ward" id="ward">
                        <input type="hidden" name="state" id="state">
                        
                        <div class="mt-4">
                            <button type="button" id="geocodeBtn" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg text-base">
                                📍 Geocode Current Location
                            </button>
                            
                            <div id="geocodeStatus" class="mt-4 p-4 border rounded-md hidden">
                                <div class="flex items-center justify-between mb-2">
                                    <span id="statusText" class="text-sm font-medium">Getting your location...</span>
                                    <span id="progressPercent" class="text-sm text-gray-500">0%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div id="progressBar" class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                                </div>
                                <div id="locationInfo" class="mt-3 text-sm text-gray-600 hidden">
                                    <p>Coordinates: <span id="displayCoordinates">-</span></p>
                                    <p>Location: <span id="displayLocation">-</span></p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stores List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium mb-4">Your Geocoded Stores</h3>
                    
                    @if($stores->isEmpty())
                        <p class="text-gray-500">No stores geocoded yet. Add your first store above.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Customer
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Phone
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Coordinates
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Location
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Date Added
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($stores as $store)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $store->customer_name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $store->phone_number }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($store->latitude && $store->longitude)
                                                    {{ number_format($store->latitude, 6) }}, {{ number_format($store->longitude, 6) }}
                                                @else
                                                    <span class="text-red-500">Not geocoded</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($store->city && $store->state)
                                                    {{ $store->city }}, {{ $store->state }}
                                                @elseif($store->address)
                                                    {{ Str::limit($store->address, 30) }}
                                                @else
                                                    <span class="text-gray-400">No location data</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $store->created_at->format('M j, Y H:i') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        #displayLocation button {
            margin-left: 0.5rem;
            padding: 0.1rem 0.3rem;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 0.25rem;
            font-size: 0.75rem;
        }
        #displayLocation button:hover {
            background: #e5e7eb;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const geocodeBtn = document.getElementById('geocodeBtn');
            const geocodeStatus = document.getElementById('geocodeStatus');
            const statusText = document.getElementById('statusText');
            const progressBar = document.getElementById('progressBar');
            const progressPercent = document.getElementById('progressPercent');
            const locationInfo = document.getElementById('locationInfo');
            const displayCoordinates = document.getElementById('displayCoordinates');
            const displayLocation = document.getElementById('displayLocation');
            const form = document.getElementById('storeForm');
            
            let isGeocoding = false;

            geocodeBtn.addEventListener('click', function() {
                if (isGeocoding) return;
                
                const customerName = document.getElementById('customer_name').value;
                const phoneNumber = document.getElementById('phone_number').value;
                
                if (!customerName || !phoneNumber) {
                    alert('Please enter customer name and phone number first');
                    return;
                }

                startGeocoding();
            });

            function startGeocoding() {
                isGeocoding = true;
                geocodeStatus.classList.remove('hidden');
                locationInfo.classList.add('hidden');
                statusText.textContent = 'Getting precise location...';
                updateProgress(10);

                if (!navigator.geolocation) {
                    showError('Geolocation is not supported by your browser. Please use Chrome, Firefox, or Safari.');
                    return;
                }

                const options = {
                    enableHighAccuracy: true,
                    timeout: 20000,
                    maximumAge: 0
                };

                // First try to get high accuracy position
                navigator.geolocation.getCurrentPosition(
                    async function(position) {
                        const { latitude, longitude, accuracy } = position.coords;
                        
                        // Check if accuracy is good enough (within 100 meters)
                        if (accuracy > 100) {
                            statusText.textContent = 'Low accuracy detected. Trying to get better location...';
                            updateProgress(30);
                            
                            // Try again with longer timeout for better accuracy
                            setTimeout(() => {
                                navigator.geolocation.getCurrentPosition(
                                    processSuccessfulGeolocation,
                                    handleGeolocationError,
                                    { enableHighAccuracy: true, timeout: 25000, maximumAge: 0 }
                                );
                            }, 2000);
                            return;
                        }
                        
                        processSuccessfulGeolocation(position);
                    },
                    handleGeolocationError,
                    options
                );
            }

            async function processSuccessfulGeolocation(position) {
                updateProgress(60);
                statusText.textContent = 'Precise location acquired! Getting address details...';
                
                const { latitude, longitude, accuracy } = position.coords;
                
                // Store coordinates in hidden fields
                document.getElementById('latitude').value = latitude;
                document.getElementById('longitude').value = longitude;
                
                // Display coordinates with accuracy info
                displayCoordinates.textContent = `${latitude.toFixed(6)}, ${longitude.toFixed(6)} (Accuracy: ${Math.round(accuracy)}m)`;
                
                try {
                    // Reverse geocode to get address details
                    const reverseResponse = await fetch('{{ route("employee.reverse-geocode") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ latitude, longitude })
                    });
                    
                    const reverseData = await reverseResponse.json();
                    
                    if (reverseData.success) {
                        const locationData = reverseData.data;
                        
                        document.getElementById('address').value = locationData.address;
                        document.getElementById('city').value = locationData.city;
                        document.getElementById('ward').value = locationData.ward;
                        document.getElementById('state').value = locationData.state;
                        
                        // Display location to user with option to edit if wrong
                        let locationText = '';
                        if (locationData.city && locationData.state) {
                            locationText = `${locationData.city}, ${locationData.state}`;
                        } else {
                            locationText = locationData.address;
                        }
                        
                        displayLocation.innerHTML = `${locationText} <button type="button" onclick="manualLocationEdit()" class="text-blue-600 underline">Edit if wrong</button>`;
                        
                        updateProgress(100);
                        statusText.textContent = '✓ Location captured! Submitting...';
                        locationInfo.classList.remove('hidden');
                        
                        // Auto-submit the form after 3 seconds to allow for manual editing
                        setTimeout(() => {
                            if (isGeocoding) { // Only submit if not manually editing
                                form.submit();
                            }
                        }, 3000);
                        
                    } else {
                        showError('Could not get address details. Please try again.');
                    }
                    
                } catch (error) {
                    console.error('Reverse geocoding failed:', error);
                    showError('Failed to get address details. Please check your connection and try again.');
                }
            }

            function handleGeolocationError(error) {
                let errorMessage;
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMessage = 'Location access denied. Please enable location services in your device settings and browser permissions.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMessage = 'Location unavailable. Please check your device location settings and ensure GPS is enabled.';
                        break;
                    case error.TIMEOUT:
                        errorMessage = 'Location request timeout. Please ensure you have good GPS signal and try again.';
                        break;
                    default:
                        errorMessage = 'Unable to get location. Please try again.';
                }
                showError(errorMessage);
            }

            // Function to allow manual location editing
            window.manualLocationEdit = function() {
                isGeocoding = false; // Prevent auto-submit
                const currentAddress = document.getElementById('address').value;
                const newAddress = prompt('Please enter the correct location address:', currentAddress);
                
                if (newAddress !== null && newAddress.trim() !== '') {
                    document.getElementById('address').value = newAddress;
                    
                    // Clear city/ward/state since we're using manual address
                    document.getElementById('city').value = '';
                    document.getElementById('ward').value = '';
                    document.getElementById('state').value = '';
                    
                    displayLocation.textContent = newAddress;
                    statusText.textContent = '✓ Location updated manually! Submitting...';
                    
                    // Submit the form immediately after manual edit
                    setTimeout(() => {
                        form.submit();
                    }, 1000);
                }
            }

            function updateProgress(percent) {
                progressBar.style.width = percent + '%';
                progressPercent.textContent = percent + '%';
            }

            function showError(message) {
                statusText.textContent = message;
                statusText.classList.add('text-red-600');
                updateProgress(0);
                isGeocoding = false;
                
                // Reset after 8 seconds
                setTimeout(() => {
                    geocodeStatus.classList.add('hidden');
                    statusText.classList.remove('text-red-600');
                }, 8000);
            }

            // Auto-focus on customer name field for quick entry
            document.getElementById('customer_name').focus();
            
            // Clear form after submission if coming back with success
            @if(session('success'))
                document.getElementById('customer_name').value = '';
                document.getElementById('phone_number').value = '';
                document.getElementById('customer_name').focus();
            @endif
        });
    </script>
</x-app-layout>