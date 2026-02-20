<?php

namespace App\Http\Controllers\Backend\HubPanel;

use App\Http\Controllers\Controller;
use App\Models\Parcelhub;
use App\Models\Backend\Hub;
use App\Models\Backend\Deliverycategory;
use App\Models\Backend\Packaging;
use App\Models\Backend\DeliveryCharge;
use App\Enums\ParcelPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Brian2694\Toastr\Facades\Toastr;

class ParcelhubController extends Controller
{
    /**
     * Display a listing of the parcelhubs.
     */
    public function index(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhubs = Parcelhub::where('hub_id', $hub_id)
            ->with(['hub', 'category', 'packaging'])
            ->orderBy('created_at', 'desc')
            ->paginate(25);
        return view('backend.hub_panel.parcelhub.index', compact('parcelhubs', 'request'));
    }

    /**
     * Filter parcels based on criteria
     */
    public function filter(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $query = Parcelhub::where('hub_id', $hub_id)->with(['hub', 'category', 'packaging']);

        // Date filter
        if ($request->filled('parcel_date')) {
            $dates = explode(' - ', $request->parcel_date);
            if (count($dates) == 2) {
                $start_date = \Carbon\Carbon::createFromFormat('m/d/Y', trim($dates[0]))->startOfDay();
                $end_date = \Carbon\Carbon::createFromFormat('m/d/Y', trim($dates[1]))->endOfDay();
                $query->whereBetween('created_at', [$start_date, $end_date]);
            }
        }

        // Status filter
        if ($request->filled('parcel_status')) {
            $query->where('status', $request->parcel_status);
        }

        // Sender name filter
        if ($request->filled('sender_name')) {
            $query->where('sender_name', 'like', '%' . $request->sender_name . '%');
        }

        // Receiver name filter
        if ($request->filled('receiver_name')) {
            $query->where('receiver_name', 'like', '%' . $request->receiver_name . '%');
        }

        // Tracking ID filter
        if ($request->filled('tracking_id')) {
            $query->where('tracking_id', 'like', '%' . $request->tracking_id . '%');
        }

        $parcelhubs = $query->orderBy('created_at', 'desc')->paginate(25);
        return view('backend.hub_panel.parcelhub.index', compact('parcelhubs', 'request'));
    }

    /**
     * Search parcels
     */
    public function search(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $search = $request->search;

        $parcelhubs = Parcelhub::where('hub_id', $hub_id)
            ->where(function($query) use ($search) {
                $query->where('tracking_id', 'like', '%' . $search . '%')
                      ->orWhere('sender_name', 'like', '%' . $search . '%')
                      ->orWhere('receiver_name', 'like', '%' . $search . '%')
                      ->orWhere('sender_phone', 'like', '%' . $search . '%')
                      ->orWhere('receiver_phone', 'like', '%' . $search . '%')
                      ->orWhere('invoice_no', 'like', '%' . $search . '%');
            })
            ->with(['hub', 'category', 'packaging'])
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        return view('backend.hub_panel.parcelhub.index', compact('parcelhubs', 'request'));
    }

    /**
     * Show the form for creating a new parcelhub.
     */
    public function create()
    {
        $hub_id = Auth::user()->hub_id;
        $hub = Hub::find($hub_id);
        $deliveryCategories = Deliverycategory::where('status', 1)->get();
        $deliveryCharges = DeliveryCharge::where('status', 1)->get();
        $packagings = Packaging::where('status', 1)->get();
        $shops = [];
        $hubShop = (object)[
            'id' => '',
            'contact_no' => '',
            'address' => '',
            'merchant_lat' => '',
            'merchant_long' => ''
        ];
        
        return view('backend.hub_panel.parcelhub.create', compact(
            'hub', 
            'deliveryCategories', 
            'deliveryCharges', 
            'packagings', 
            'shops', 
            'hubShop'
        ));
    }

    /**
     * Store a newly created parcelhub in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:10|min:10',
            'sender_pincode' => 'required|string|max:6|min:6',
            'sender_city' => 'required|string|max:255',
            'sender_address' => 'required|string',
            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:10|min:10',
            'receiver_pincode' => 'required|string|max:6|min:6',
            'receiver_city' => 'required|string|max:255',
            'receiver_address' => 'required|string',
            'category_id' => 'required|exists:deliverycategories,id',
            'weight' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:1',
            'length' => 'required|numeric|min:0.01',
            'breadth' => 'required|numeric|min:0.01',
            'height' => 'required|numeric|min:0.01',
            'parcel_payment_method' => 'required|in:cod,prepaid',
            'priority_id' => 'required|in:1,2',
            'invoice_no' => 'nullable|string|max:255',
            'packaging_id' => 'nullable|string',
            'cash_collection' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
            'charge_details' => 'nullable|string',
        ]);

        $hub_id = Auth::user()->hub_id;
        
        // Calculate delivery charge if not provided
        $delivery_charge = $request->delivery_charge;
        if (!$delivery_charge) {
            $delivery_charge = $this->calculateDeliveryCharge($request->category_id, $request->weight);
        }

        // Handle COD surcharge
        if ($request->parcel_payment_method == ParcelPaymentMethod::COD) {
            $cod_surcharge = config('app.cod_surcharge', 40);
            $delivery_charge += $cod_surcharge;
        }

        $parcelhub = Parcelhub::create([
            'hub_id' => $hub_id,
            'sender_name' => $request->sender_name,
            'sender_phone' => $request->sender_phone,
            'sender_pincode' => $request->sender_pincode,
            'sender_city' => $request->sender_city,
            'sender_address' => $request->sender_address,
            'receiver_name' => $request->receiver_name,
            'receiver_phone' => $request->receiver_phone,
            'receiver_pincode' => $request->receiver_pincode,
            'receiver_city' => $request->receiver_city,
            'receiver_address' => $request->receiver_address,
            'invoice_no' => $request->invoice_no,
            'category_id' => $request->category_id,
            'weight' => $request->weight,
            'quantity' => $request->quantity,
            'length' => $request->length,
            'breadth' => $request->breadth,
            'height' => $request->height,
            'delivery_charge' => $delivery_charge,
            'fragile_liquid' => $request->has('fragile_liquid') ? 1 : 0,
            'priority_id' => $request->priority_id,
            'packaging_id' => $request->packaging_id,
            'parcel_payment_method' => $request->parcel_payment_method,
            'cash_collection' => $request->cash_collection,
            'note' => $request->note,
            'charge_details' => $request->charge_details,
            'status' => 1, // Active status
        ]);

        Toastr::success('Parcel created successfully!', 'Success');
        return redirect()->route('hub-panel.parcelhub.index');
    }

    /**
     * Show the form for editing the specified parcelhub.
     */
    public function edit($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->findOrFail($id);
        $hub = Hub::find($hub_id);
        $deliveryCategories = Deliverycategory::where('status', 1)->get();
        $deliveryCharges = DeliveryCharge::where('status', 1)->get();
        $packagings = Packaging::where('status', 1)->get();
        
        return view('backend.hub_panel.parcelhub.edit', compact(
            'parcelhub', 
            'hub', 
            'deliveryCategories', 
            'deliveryCharges', 
            'packagings'
        ));
    }

    /**
     * Update the specified parcelhub in storage.
     */
    public function update(Request $request, $id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->findOrFail($id);

        $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:10|min:10',
            'sender_pincode' => 'required|string|max:6|min:6',
            'sender_city' => 'required|string|max:255',
            'sender_address' => 'required|string',
            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:10|min:10',
            'receiver_pincode' => 'required|string|max:6|min:6',
            'receiver_city' => 'required|string|max:255',
            'receiver_address' => 'required|string',
            'category_id' => 'required|exists:deliverycategories,id',
            'weight' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:1',
            'length' => 'required|numeric|min:0.01',
            'breadth' => 'required|numeric|min:0.01',
            'height' => 'required|numeric|min:0.01',
            'parcel_payment_method' => 'required|in:cod,prepaid',
            'priority_id' => 'required|in:1,2',
            'invoice_no' => 'nullable|string|max:255',
            'packaging_id' => 'nullable|string',
            'cash_collection' => 'nullable|numeric|min:0',
            'note' => 'nullable|string',
            'charge_details' => 'nullable|string',
        ]);

        // Calculate delivery charge if not provided
        $delivery_charge = $request->delivery_charge;
        if (!$delivery_charge) {
            $delivery_charge = $this->calculateDeliveryCharge($request->category_id, $request->weight);
        }

        // Handle COD surcharge
        if ($request->parcel_payment_method == 'cod') {
            $cod_surcharge = config('app.cod_surcharge', 40);
            $delivery_charge += $cod_surcharge;
        }

        $parcelhub->update([
            'sender_name' => $request->sender_name,
            'sender_phone' => $request->sender_phone,
            'sender_pincode' => $request->sender_pincode,
            'sender_city' => $request->sender_city,
            'sender_address' => $request->sender_address,
            'receiver_name' => $request->receiver_name,
            'receiver_phone' => $request->receiver_phone,
            'receiver_pincode' => $request->receiver_pincode,
            'receiver_city' => $request->receiver_city,
            'receiver_address' => $request->receiver_address,
            'invoice_no' => $request->invoice_no,
            'category_id' => $request->category_id,
            'weight' => $request->weight,
            'quantity' => $request->quantity,
            'length' => $request->length,
            'breadth' => $request->breadth,
            'height' => $request->height,
            'delivery_charge' => $delivery_charge,
            'fragile_liquid' => $request->has('fragile_liquid') ? 1 : 0,
            'priority_id' => $request->priority_id,
            'packaging_id' => $request->packaging_id,
            'parcel_payment_method' => $request->parcel_payment_method,
            'cash_collection' => $request->cash_collection,
            'note' => $request->note,
            'charge_details' => $request->charge_details,
        ]);

        Toastr::success('Parcel updated successfully!', 'Success');
        return redirect()->route('hub-panel.parcelhub.index');
    }

    /**
     * Display the specified parcelhub.
     */
    public function details($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->with(['hub', 'category', 'packaging'])->findOrFail($id);
        return view('backend.hub_panel.parcelhub.details', compact('parcelhub'));
    }

    /**
     * Show parcel logs
     */
    public function logs($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->findOrFail($id);
        // You can implement parcel logs functionality here
        return view('backend.hub_panel.parcelhub.logs', compact('parcelhub'));
    }

    /**
     * Clone a parcel
     */
    public function clone($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->findOrFail($id);
        
        // Create a new parcel with the same data but new tracking ID
        $newParcelhub = $parcelhub->replicate();
        $newParcelhub->tracking_id = null; // Will be auto-generated
        $newParcelhub->created_at = now();
        $newParcelhub->updated_at = now();
        $newParcelhub->save();

        Toastr::success('Parcel cloned successfully!', 'Success');
        return redirect()->route('hub-panel.parcelhub.edit', $newParcelhub->id);
    }

    /**
     * Print parcel
     */
    public function print($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->with(['hub', 'category', 'packaging'])->findOrFail($id);
        return view('backend.hub_panel.parcelhub.print', compact('parcelhub'));
    }

    /**
     * Print parcel label
     */
    public function printLabel($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->with(['hub', 'category', 'packaging'])->findOrFail($id);
        return view('backend.hub_panel.parcelhub.print-label', compact('parcelhub'));
    }

    /**
     * Print multiple parcel labels
     */
    public function multiplePrintLabel(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelIds = $request->get('parcels', []);
        
        if (empty($parcelIds)) {
            Toastr::error('No parcels selected for printing!', 'Error');
            return redirect()->back();
        }

        $parcelhubs = Parcelhub::where('hub_id', $hub_id)
            ->whereIn('id', $parcelIds)
            ->with(['hub', 'category', 'packaging'])
            ->get();

        return view('backend.hub_panel.parcelhub.multiple-print-label', compact('parcelhubs'));
    }

    /**
     * Export parcels
     */
    public function export(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $format = $request->get('format', 'xlsx');
        
        $parcelhubs = Parcelhub::where('hub_id', $hub_id)
            ->with(['hub', 'category', 'packaging'])
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'parcels_' . date('Y-m-d_H-i-s') . '.' . $format;

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($parcelhubs) {
                $file = fopen('php://output', 'w');
                
                // CSV headers
                fputcsv($file, [
                    'Tracking ID', 'Sender Name', 'Sender Phone', 'Sender City',
                    'Receiver Name', 'Receiver Phone', 'Receiver City',
                    'Category', 'Weight (kg)', 'Delivery Charge', 'Payment Method',
                    'Priority', 'Status', 'Created At'
                ]);

                foreach ($parcelhubs as $parcel) {
                    fputcsv($file, [
                        $parcel->tracking_id,
                        $parcel->sender_name,
                        $parcel->sender_phone,
                        $parcel->sender_city,
                        $parcel->receiver_name,
                        $parcel->receiver_phone,
                        $parcel->receiver_city,
                        $parcel->category->title ?? 'N/A',
                        $parcel->weight,
                        $parcel->delivery_charge,
                        $parcel->payment_method_name,
                        $parcel->priority_name,
                        $parcel->status_name,
                        $parcel->created_at->format('Y-m-d H:i:s')
                    ]);
                }
                
                fclose($file);
            }, $filename, [
                'Content-Type' => 'text/csv',
            ]);
        } else {
            // For Excel format, you might want to use a library like Maatwebsite/Excel
            // For now, we'll return CSV as default
            return $this->export($request->merge(['format' => 'csv']));
        }
    }

    /**
     * Remove the specified parcelhub from storage.
     */
    public function destroy($id)
    {
        $hub_id = Auth::user()->hub_id;
        $parcelhub = Parcelhub::where('hub_id', $hub_id)->findOrFail($id);
        $parcelhub->delete();

        Toastr::success('Parcel deleted successfully!', 'Success');
        return redirect()->route('hub-panel.parcelhub.index');
    }

    /**
     * Get city by pincode
     */
    public function getPincodeCity(Request $request)
    {
        $request->validate([
            'pincode' => 'required|string|max:6|min:6'
        ]);

        $pincode = $request->pincode;
        
        try {
            // Search in pincodes table
            $pincodeData = \App\Models\Pincode::where('pincode', $pincode)->first();
            
            if ($pincodeData) {
                // Priority: city first, then post_office_name, ignore circle_name
                $displayName = '';
                if ($pincodeData->city && trim($pincodeData->city) !== '') {
                    $displayName = trim($pincodeData->city);
                } elseif ($pincodeData->post_office_name && trim($pincodeData->post_office_name) !== '') {
                    $displayName = trim($pincodeData->post_office_name);
                }
                
                return response()->json([
                    'city' => $displayName,
                    'city_code' => $pincodeData->city_code,
                    'post_office_name' => $pincodeData->post_office_name,
                    'circle_name' => $pincodeData->circle_name // For debugging, but not used in display
                ]);
            } else {
                return response()->json(['city' => null, 'city_code' => null, 'error' => 'Pincode not found']);
            }

        } catch (\Exception $e) {
            \Log::error('Error fetching pincode data: ' . $e->getMessage());
            return response()->json(['city' => null, 'city_code' => null, 'error' => 'Error fetching pincode data']);
        }
    }

    /**
     * Get delivery charge
     */
    public function getDeliveryCharge(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:deliverycategories,id',
            'weight' => 'required|numeric|min:0.01'
        ]);

        $delivery_charge = $this->calculateDeliveryCharge($request->category_id, $request->weight);
        
        return response()->json([
            'delivery_charge' => $delivery_charge,
            'totalDeliveryChargeAmount' => $delivery_charge
        ]);
    }

    /**
     * Calculate delivery charge based on category and weight
     */
    private function calculateDeliveryCharge($category_id, $weight)
    {
        $deliveryCharge = DeliveryCharge::where('category_id', $category_id)
            ->where('status', 1)
            ->first();

        if (!$deliveryCharge) {
            return 0;
        }

        // Basic calculation - you can modify this based on your business logic
        $baseCharge = $deliveryCharge->delivery_charge;
        $additionalCharge = 0;

        // Add additional charge for weight above base weight
        if ($weight > $deliveryCharge->base_weight) {
            $additionalWeight = $weight - $deliveryCharge->base_weight;
            $additionalCharge = $additionalWeight * $deliveryCharge->additional_weight_charge;
        }

        return $baseCharge + $additionalCharge;
    }

    /**
     * Update parcel status
     */
    public function statusUpdate(Request $request)
    {
        try {
            $hub_id = Auth::user()->hub_id;
            $parcelhub = Parcelhub::where('hub_id', $hub_id)->findOrFail($request->parcel_id);
            
            $parcelhub->status = $request->status;
            $parcelhub->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully',
                'status' => $parcelhub->status_name
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ], 500);
        }
    }
}