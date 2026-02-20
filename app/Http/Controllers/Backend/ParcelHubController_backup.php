<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Parcelhub;
use App\Models\Backend\Hub;
use App\Models\Backend\Deliverycategory;
use App\Models\Backend\DeliveryMan;
use App\Models\User;
use App\Enums\Status;
use App\Enums\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ParcelHubController extends Controller
{
    public function index(Request $request)
    {
        $parcelhubs = Parcelhub::with(['hub', 'category'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tracking_id', 'like', "%{$search}%")
                      ->orWhere('sender_name', 'like', "%{$search}%")
                      ->orWhere('sender_phone', 'like', "%{$search}%")
                      ->orWhere('receiver_name', 'like', "%{$search}%")
                      ->orWhere('receiver_phone', 'like', "%{$search}%")
                      ->orWhere('invoice_no', 'like', "%{$search}%");
                });
            })
            ->when($request->parcel_status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->parcel_date, function ($query, $date) {
                $dates = explode(' - ', $date);
                if (count($dates) == 2) {
                    $query->whereBetween('created_at', [
                        \Carbon\Carbon::parse($dates[0])->startOfDay(),
                        \Carbon\Carbon::parse($dates[1])->endOfDay()
                    ]);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        $hubs = Hub::where('status', 1)->get();
        $deliveryCategories = Deliverycategory::where('status', 1)->get();
        $deliverymans = DeliveryMan::with('user')->where('status', 1)->get();

        return view('backend.parcelhub.index', compact('parcelhubs', 'hubs', 'deliveryCategories', 'deliverymans', 'request'));
    }

    public function details($id)
    {
        $parcelhub = Parcelhub::with(['hub', 'category'])->findOrFail($id);
        return view('backend.parcelhub.details', compact('parcelhub'));
    }

    public function logs($id)
    {
        $parcelhub = Parcelhub::findOrFail($id);
        return view('backend.parcelhub.logs', compact('parcelhub'));
    }

    public function filter(Request $request)
    {
        $parcelhubs = Parcelhub::with(['hub', 'category'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tracking_id', 'like', "%{$search}%")
                      ->orWhere('sender_name', 'like', "%{$search}%")
                      ->orWhere('sender_phone', 'like', "%{$search}%")
                      ->orWhere('receiver_name', 'like', "%{$search}%")
                      ->orWhere('receiver_phone', 'like', "%{$search}%")
                      ->orWhere('invoice_no', 'like', "%{$search}%");
                });
            })
            ->when($request->parcel_status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->parcel_date, function ($query, $date) {
                $dates = explode(' - ', $date);
                if (count($dates) == 2) {
                    $query->whereBetween('created_at', [
                        \Carbon\Carbon::parse($dates[0])->startOfDay(),
                        \Carbon\Carbon::parse($dates[1])->endOfDay()
                    ]);
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        $hubs = Hub::where('status', 1)->get();
        $deliveryCategories = Deliverycategory::where('status', 1)->get();
        $deliverymans = DeliveryMan::with('user')->where('status', 1)->get();

        return view('backend.parcelhub.index', compact('parcelhubs', 'hubs', 'deliveryCategories', 'deliverymans', 'request'));
    }

    public function search(Request $request)
    {
        $search = $request->get('search', '');
        
        $parcelhubs = Parcelhub::with(['hub', 'category'])
            ->where(function ($query) use ($search) {
                $query->where('tracking_id', 'like', "%{$search}%")
                      ->orWhere('sender_name', 'like', "%{$search}%")
                      ->orWhere('sender_phone', 'like', "%{$search}%")
                      ->orWhere('receiver_name', 'like', "%{$search}%")
                      ->orWhere('receiver_phone', 'like', "%{$search}%")
                      ->orWhere('invoice_no', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($parcelhubs);
    }

    public function parcelPrint($id)
    {
        $parcelhub = Parcelhub::with(['hub', 'category'])->findOrFail($id);
        return view('backend.parcelhub.print', compact('parcelhub'));
    }

    public function parcelPrintLabel($id)
    {
        $parcelhub = Parcelhub::with(['hub', 'category'])->findOrFail($id);
        return view('backend.parcelhub.print-label', compact('parcelhub'));
    }

    public function statusUpdate(Request $request)
    {
        try {
            $parcelhub = Parcelhub::findOrFail($request->parcel_id);
            $parcelhub->status = $request->parcel_status;
            
            if ($request->delivery_man_id) {
                $parcelhub->delivery_man_id = $request->delivery_man_id;
            }
            
            if ($request->pickup_man_id) {
                $parcelhub->pickup_man_id = $request->pickup_man_id;
            }
            
            $parcelhub->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ]);
        }
    }

    public function clone($id)
    {
        $parcelhub = Parcelhub::findOrFail($id);
        return view('backend.parcelhub.clone', compact('parcelhub'));
    }

    public function cloneStore(Request $request)
    {
        try {
            $originalParcel = Parcelhub::findOrFail($request->original_id);
            
            $newParcel = $originalParcel->replicate();
            $newParcel->tracking_id = 'PH' . time() . rand(100, 999);
            $newParcel->created_at = now();
            $newParcel->updated_at = now();
            $newParcel->save();

            return redirect()->route('parcelhub.index')->with('success', 'Parcel cloned successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error cloning parcel: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        // Export functionality
        $parcelhubs = Parcelhub::with(['hub', 'category'])->get();
        return response()->json($parcelhubs);
    }

    public function multiplePrintLabel(Request $request)
    {
        $parcelIds = $request->get('parcel_ids', []);
        $parcelhubs = Parcelhub::with(['hub', 'category'])->whereIn('id', $parcelIds)->get();
        return view('backend.parcelhub.multiple-print-label', compact('parcelhubs'));
    }

    public function create()
    {
        $hubs = Hub::where('status', 1)->get();
        $deliveryCategories = Deliverycategory::where('status', 1)->get();
        return view('backend.parcelhub.create', compact('hubs', 'deliveryCategories'));
    }

    public function store(Request $request)
    {
        try {
            $parcelhub = new Parcelhub();
            $parcelhub->fill($request->all());
            $parcelhub->tracking_id = 'PH' . time() . rand(100, 999);
            $parcelhub->save();

            return redirect()->route('parcelhub.index')->with('success', 'Parcel created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error creating parcel: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $parcelhub = Parcelhub::findOrFail($id);
        $hubs = Hub::where('status', 1)->get();
        $deliveryCategories = Deliverycategory::where('status', 1)->get();
        return view('backend.parcelhub.edit', compact('parcelhub', 'hubs', 'deliveryCategories'));
    }

    public function update(Request $request, $id)
    {
        try {
            $parcelhub = Parcelhub::findOrFail($id);
            $parcelhub->update($request->all());

            return redirect()->route('parcelhub.index')->with('success', 'Parcel updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating parcel: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $parcelhub = Parcelhub::findOrFail($id);
            $parcelhub->delete();

            return response()->json([
                'success' => true,
                'message' => 'Parcel deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting parcel: ' . $e->getMessage()
            ]);
        }
    }

    public function getPincodeCity(Request $request)
    {
        try {
            $pincode = $request->pincode;
            
            // Mock pincode data - replace with actual API or database call
            $pincodeData = (object)[
                'city' => 'Sample City',
                'city_code' => 'SC',
                'post_office_name' => 'Sample Post Office',
                'circle_name' => 'Sample Circle'
            ];

            if ($pincodeData) {
                return response()->json([
                    'city' => $pincodeData->city,
                    'city_code' => $pincodeData->city_code,
                    'post_office_name' => $pincodeData->post_office_name,
                    'circle_name' => $pincodeData->circle_name
                ]);
            } else {
                return response()->json(['city' => null, 'city_code' => null, 'error' => 'Pincode not found']);
            }

        } catch (\Exception $e) {
            Log::error('Error fetching pincode data: ' . $e->getMessage());
            return response()->json(['city' => null, 'city_code' => null, 'error' => 'Error fetching pincode data']);
        }
    }

    public function searchPincodes(Request $request)
    {
        try {
            $search = $request->get('search', '');
            
            // Mock pincode search - replace with actual implementation
            $pincodes = collect([
                (object)['pincode' => '110001', 'city' => 'New Delhi', 'city_code' => 'ND', 'circle_name' => 'Delhi', 'post_office_name' => 'Delhi GPO'],
                (object)['pincode' => '400001', 'city' => 'Mumbai', 'city_code' => 'MU', 'circle_name' => 'Maharashtra', 'post_office_name' => 'Mumbai GPO'],
            ])->filter(function($pincode) use ($search) {
                return str_contains($pincode->pincode, $search) || str_contains(strtolower($pincode->city), strtolower($search));
            })->map(function($pincode) {
                return [
                    'pincode' => $pincode->pincode,
                    'city' => $pincode->city,
                    'city_code' => $pincode->city_code,
                    'circle_name' => $pincode->circle_name,
                    'post_office_name' => $pincode->post_office_name
                ];
            });
        
            return response()->json($pincodes);
        } catch (\Exception $e) {
            Log::error('Error searching pincodes: ' . $e->getMessage());
            return response()->json([]);
        }
    }

    public function deliverymanSearch(Request $request)
    {
        $search = $request->search;
        
        if($search == ''){
            $deliverymans = [];
        } else {
            $deliverymans = User::where('status', Status::ACTIVE)
                                  ->orderby('name','asc')
                                  ->select('id','name')
                                  ->where('name', 'like', '%' .$search . '%')
                                  ->where('user_type', UserType::DELIVERYMAN)
                                  ->limit(10)
                                  ->get();
        }
        
        $response = [];

        foreach($deliverymans as $deliveryman){
            // Get the delivery man record
            $deliveryManRecord = DeliveryMan::where('user_id', $deliveryman->id)->first();
            if($deliveryManRecord) {
                $response[] = array(
                    "id"  => $deliveryManRecord->id,
                    "text"=> $deliveryman->name,
                );
            }
        }
        
        return response()->json($response);
    }
}
