<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $stores = Store::where('user_id', auth()->id())->latest()->get();
        return view('employee.dashboard', compact('stores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => 'required|string|max:500',
            'city' => 'nullable|string|max:255',
            'ward' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
        ]);

        // Verify that coordinates are valid (not 0,0 which might indicate location not available)
        if ($request->latitude == 0 && $request->longitude == 0) {
            return back()->with('error', 'Location not available. Please ensure location services are enabled.');
        }

        $store = Store::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'city' => $request->city,
            'ward' => $request->ward,
            'state' => $request->state,
        ]);

        return redirect()->route('employee.dashboard')
            ->with('success', 'Store geocoded and saved successfully!');
    }

    public function reverseGeocode(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $locationData = $this->reverseGeocodeCoordinates($request->latitude, $request->longitude);

        if ($locationData) {
            return response()->json([
                'success' => true,
                'data' => $locationData
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Could not reverse geocode the coordinates.'
        ], 400);
    }

    private function reverseGeocodeCoordinates($latitude, $longitude)
    {
        $apiKey = config('services.locationiq.api_key');
        
        $response = Http::get('https://api.locationiq.com/v1/reverse', [
            'key' => $apiKey,
            'lat' => $latitude,
            'lon' => $longitude,
            'format' => 'json'
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            return [
                'address' => $data['display_name'] ?? 'Unknown location',
                'city' => $data['address']['city'] ?? $data['address']['town'] ?? $data['address']['village'] ?? null,
                'ward' => $data['address']['county'] ?? $data['address']['suburb'] ?? null,
                'state' => $data['address']['state'] ?? null
            ];
        }

        return null;
    }

    public function validateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        // Basic validation to ensure coordinates are within Nigeria roughly
        $isInNigeria = ($request->latitude >= 4 && $request->latitude <= 14) && 
                       ($request->longitude >= 3 && $request->longitude <= 15);

        return response()->json([
            'valid' => $isInNigeria,
            'message' => $isInNigeria ? 'Location is valid' : 'Location appears to be outside Nigeria'
        ]);
    }
}