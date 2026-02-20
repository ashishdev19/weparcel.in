<?php

namespace App\Http\Controllers\Backend\HubPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\HubPanel\HubPanelParcel;
use App\Models\Backend\Hub;
use Illuminate\Support\Facades\Auth;
use App\Models\Pincode;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class HubPanelParcelController extends Controller
{
    public function index(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $parcels = HubPanelParcel::where('hub_id', $hub_id)->latest()->paginate(20);
        return view('backend.hub_panel.parcel.index', compact('parcels', 'request'));
    }

    public function create()
    {
        $hub_id = Auth::user()->hub_id;
        $hub = Hub::find($hub_id);
        // You may want to fetch categories, packagings, etc. here as well
        $deliveryCategories = \App\Models\Backend\Deliverycategory::all();
        return view('backend.hub_panel.parcel.create', compact('hub', 'deliveryCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pickup_phone' => 'required',
            'pickup_address' => 'required',
            'category_id' => 'required|exists:deliverycategories,id',
            'weight' => 'required|numeric',
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'customer_address' => 'required',
            'parcel_payment_method' => 'required',
        ]);
        $data = $request->all();
        $data['hub_id'] = Auth::user()->hub_id;
        $data['fragile_liquid'] = $request->has('fragileLiquid');
        $parcel = HubPanelParcel::create($data);
        return redirect()->route('hub-panel.parcel.index')->with('success', 'Parcel created successfully.');
    }

    public function getPincodeCity(Request $request)
    {
        try {
            $pincode = $request->input('pincode');
            
            if (!$pincode) {
                return response()->json(['error' => 'Pincode is required'], 400);
            }

            // First try to get from database
            $pincodeData = Pincode::where('pincode', $pincode)->first();
            
            if ($pincodeData) {
                // If city is empty, use post_office_name as fallback
                $cityName = !empty($pincodeData->city) ? $pincodeData->city : $pincodeData->post_office_name;
                
                return response()->json([
                    'success' => true,
                    'city' => $cityName,
                    'post_office_name' => $pincodeData->post_office_name,
                    'district' => $pincodeData->district,
                    'state' => $pincodeData->state,
                    'source' => 'database'
                ]);
            }

            // If not found in database, try Excel file
            try {
                $excelPath = public_path('pincode.xlsx');
                if (file_exists($excelPath)) {
                    $data = Excel::toArray([], $excelPath);
                    
                    if (!empty($data) && !empty($data[0])) {
                        foreach ($data[0] as $row) {
                            if (isset($row[0]) && $row[0] == $pincode) {
                                // Assuming columns: pincode, post_office_name, city, district, state
                                $postOfficeName = $row[1] ?? '';
                                $cityFromExcel = $row[2] ?? '';
                                $district = $row[3] ?? '';
                                $state = $row[4] ?? '';
                                
                                // If city is empty, use post_office_name as fallback
                                $cityName = !empty($cityFromExcel) ? $cityFromExcel : $postOfficeName;
                                
                                return response()->json([
                                    'success' => true,
                                    'city' => $cityName,
                                    'post_office_name' => $postOfficeName,
                                    'district' => $district,
                                    'state' => $state,
                                    'source' => 'excel'
                                ]);
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Excel lookup failed: ' . $e->getMessage());
            }

            return response()->json(['error' => 'Pincode not found'], 404);
            
        } catch (\Exception $e) {
            Log::error('Pincode lookup error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function edit($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcel = HubPanelParcel::where('hub_id', $hub_id)->findOrFail($id);
        $deliveryCategories = \App\Models\Backend\Deliverycategory::all();
        return view('backend.hub_panel.parcel.edit', compact('parcel', 'deliveryCategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pickup_phone' => 'required',
            'pickup_address' => 'required',
            'category_id' => 'required|exists:deliverycategories,id',
            'weight' => 'required|numeric',
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'customer_address' => 'required',
        ]);

        $hub_id = Auth::user()->hub_id;
        $parcel = HubPanelParcel::where('hub_id', $hub_id)->findOrFail($id);
        
        $data = $request->all();
        $data['fragile_liquid'] = $request->has('fragileLiquid');
        
        $parcel->update($data);
        
        return redirect()->route('hub-panel.parcel.index')->with('success', 'Parcel updated successfully.');
    }

    public function destroy($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcel = HubPanelParcel::where('hub_id', $hub_id)->findOrFail($id);
        $parcel->delete();
        
        return redirect()->route('hub-panel.parcel.index')->with('success', 'Parcel deleted successfully.');
    }

    public function getDeliveryCharge(Request $request)
    {
        try {
            $categoryId = $request->input('category_id');
            $weight = $request->input('weight');
            
            if (!$categoryId || !$weight) {
                return response()->json(['error' => 'Category and weight are required'], 400);
            }

            // Calculate delivery charge based on category and weight
            // This is a basic calculation - you may need to adjust based on your business logic
            $category = \App\Models\Backend\Deliverycategory::find($categoryId);
            if (!$category) {
                return response()->json(['error' => 'Category not found'], 404);
            }

            // Basic calculation (you may have more complex logic)
            $baseCharge = $category->price ?? 50; // Default base charge
            $deliveryCharge = $baseCharge + ($weight * 10); // Add 10 per kg

            return response()->json([
                'success' => true,
                'delivery_charge' => $deliveryCharge,
                'category' => $category->title,
                'weight' => $weight
            ]);
            
        } catch (\Exception $e) {
            Log::error('Delivery charge calculation error: ' . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }
} 