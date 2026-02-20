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
use App\Enums\ParcelStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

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

    public function deliveredInfo($id)
    {
        $parcelhub = Parcelhub::findOrFail($id);
        
        // Since parcelhub doesn't have event tracking like parcels,
        // we'll create a mock event for the delivered status
        $parcelevents = collect([
            (object) [
                'parcel_status' => ParcelStatus::DELIVERED,
                'note' => 'Parcel delivered successfully',
                'created_at' => $parcelhub->updated_at,
                'delivered_image' => null,
                'signature_image' => null,
                'delivered_by' => null,
                'collected_amount' => $parcelhub->cash_collection ?? 0
            ]
        ]);
        
        return view('backend.parcelhub.parcelhub-delivered-info', compact('parcelhub', 'parcelevents'));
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
            
            // Handle cancel operations - step back to previous status
            $cancelStatuses = [
                ParcelStatus::PICKUP_ASSIGN_CANCEL,
                ParcelStatus::RECEIVED_BY_PICKUP_MAN_CANCEL,
                ParcelStatus::RECEIVED_WAREHOUSE_CANCEL,
                ParcelStatus::DELIVERY_MAN_ASSIGN_CANCEL,
                ParcelStatus::DELIVERY_RE_SCHEDULE_CANCEL,
                ParcelStatus::TRANSFER_TO_HUB_CANCEL,
                ParcelStatus::RECEIVED_BY_HUB_CANCEL,
                ParcelStatus::DELIVERED_CANCEL,
                ParcelStatus::PICKUP_RE_SCHEDULE_CANCEL,
                ParcelStatus::RETURN_TO_COURIER_CANCEL,
                ParcelStatus::RETURN_MERCHANT_RE_SCHEDULE_CANCEL,
                ParcelStatus::RETURN_ASSIGN_TO_MERCHANT_CANCEL,
                ParcelStatus::RETURN_RECEIVED_BY_MERCHANT_CANCEL,
                ParcelStatus::PARTIAL_DELIVERED_CANCEL
            ];
            
            if (in_array($request->parcel_status, $cancelStatuses)) {
                // For cancel operations, step back to the previous status
                switch ($request->parcel_status) {
                    case ParcelStatus::PICKUP_ASSIGN_CANCEL:
                        $parcelhub->status = ParcelStatus::PENDING;
                        break;
                        
                    case ParcelStatus::PICKUP_RE_SCHEDULE_CANCEL:
                        $parcelhub->status = ParcelStatus::PICKUP_ASSIGN;
                        break;
                        
                    case ParcelStatus::RECEIVED_BY_PICKUP_MAN_CANCEL:
                        $parcelhub->status = ParcelStatus::PICKUP_ASSIGN;
                        break;
                        
                    case ParcelStatus::RECEIVED_WAREHOUSE_CANCEL:
                        $parcelhub->status = ParcelStatus::RECEIVED_BY_PICKUP_MAN;
                        break;
                        
                    case ParcelStatus::TRANSFER_TO_HUB_CANCEL:
                        $parcelhub->status = ParcelStatus::RECEIVED_WAREHOUSE;
                        break;
                        
                    case ParcelStatus::RECEIVED_BY_HUB_CANCEL:
                        $parcelhub->status = ParcelStatus::TRANSFER_TO_HUB;
                        break;
                        
                    case ParcelStatus::DELIVERY_MAN_ASSIGN_CANCEL:
                        $parcelhub->status = ParcelStatus::RECEIVED_BY_HUB;
                        break;
                        
                    case ParcelStatus::DELIVERY_RE_SCHEDULE_CANCEL:
                        $parcelhub->status = ParcelStatus::DELIVERY_MAN_ASSIGN;
                        break;
                        
                    case ParcelStatus::DELIVERED_CANCEL:
                        $parcelhub->status = ParcelStatus::DELIVERY_MAN_ASSIGN;
                        break;
                        
                    case ParcelStatus::PARTIAL_DELIVERED_CANCEL:
                        $parcelhub->status = ParcelStatus::DELIVERY_MAN_ASSIGN;
                        break;
                        
                    case ParcelStatus::RETURN_TO_COURIER_CANCEL:
                        $parcelhub->status = ParcelStatus::DELIVERY_RE_SCHEDULE;
                        break;
                        
                    case ParcelStatus::RETURN_MERCHANT_RE_SCHEDULE_CANCEL:
                        $parcelhub->status = ParcelStatus::RETURN_TO_COURIER;
                        break;
                        
                    case ParcelStatus::RETURN_ASSIGN_TO_MERCHANT_CANCEL:
                        $parcelhub->status = ParcelStatus::RETURN_TO_COURIER;
                        break;
                        
                    case ParcelStatus::RETURN_RECEIVED_BY_MERCHANT_CANCEL:
                        $parcelhub->status = ParcelStatus::RETURN_ASSIGN_TO_MERCHANT;
                        break;
                        
                    default:
                        // Fallback to PENDING for any unhandled cancel operations
                        $parcelhub->status = ParcelStatus::PENDING;
                        break;
                }
                
                // Note: parcelhub table doesn't have pickup_man_id or delivery_man_id columns
                // These assignments are handled differently for parcelhub
            } else {
                // Normal status update
                $parcelhub->status = $request->parcel_status;
                
                // Note: parcelhub table doesn't have delivery_man_id or pickup_man_id columns
                // Assignment handling would need to be implemented differently if required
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
            
            if (!$pincode || strlen($pincode) !== 6) {
                return response()->json([
                    'success' => false,
                    'city' => null, 
                    'city_code' => null, 
                    'error' => 'Valid 6-digit pincode required'
                ]);
            }

            // First try to get from database
            $pincodeData = null;
            if (class_exists('\App\Models\Pincode')) {
                $pincodeData = \App\Models\Pincode::where('pincode', $pincode)->first();
            }

            // If not found in database, read from Excel file
            if (!$pincodeData && file_exists(public_path('pincode.xlsx'))) {
                try {
                    $collection = Excel::toCollection(new class implements \Maatwebsite\Excel\Concerns\ToCollection {
                        public function collection(\Illuminate\Support\Collection $collection)
                        {
                            return $collection;
                        }
                    }, public_path('pincode.xlsx'));

                    if ($collection->isNotEmpty()) {
                        $rows = $collection->first();
                        foreach ($rows as $row) {
                            // Check if this row has the pincode we're looking for
                            if (isset($row[5]) && (string)(int)$row[5] === (string)$pincode) {
                                $pincodeData = (object)[
                                    'pincode' => (int) $row[5],
                                    'zone' => trim($row[0] ?? ''),
                                    'circle_name' => trim($row[1] ?? ''),
                                    'city' => trim($row[2] ?? ''),
                                    'city_code' => trim($row[3] ?? ''),
                                    'post_office_name' => trim($row[4] ?? ''),
                                ];
                                break;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Error reading Excel file: ' . $e->getMessage());
                }
            }

            if ($pincodeData) {
                // Use post_office_name as fallback if city is blank
                $cityName = !empty(trim($pincodeData->city)) ? trim($pincodeData->city) : trim($pincodeData->post_office_name ?? '');
                
                return response()->json([
                    'success' => true,
                    'city' => $cityName,
                    'city_code' => $pincodeData->city_code,
                    'post_office_name' => $pincodeData->post_office_name ?? '',
                    'circle_name' => $pincodeData->circle_name ?? '',
                    'zone' => $pincodeData->zone ?? ''
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'city' => null, 
                    'city_code' => null, 
                    'error' => 'Pincode not found'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error fetching pincode data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'city' => null, 
                'city_code' => null, 
                'error' => 'Error fetching pincode data'
            ]);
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

    public function getParcelData(Request $request)
    {
        try {
            $parcelId = $request->parcel_id;
            $parcelhub = Parcelhub::findOrFail($parcelId);
            
            // Get current pickup man from ParcelEvent if exists
            $pickupEvent = \App\Models\Backend\ParcelEvent::where('parcel_id', $parcelId)
                                                         ->whereIn('parcel_status', [
                                                             ParcelStatus::PICKUP_ASSIGN,
                                                             ParcelStatus::PICKUP_RE_SCHEDULE,
                                                             ParcelStatus::RECEIVED_BY_PICKUP_MAN
                                                         ])
                                                         ->with(['pickupman.user'])
                                                         ->latest()
                                                         ->first();
            
            // Get current delivery man from ParcelEvent if exists
            $deliveryEvent = \App\Models\Backend\ParcelEvent::where('parcel_id', $parcelId)
                                                           ->whereIn('parcel_status', [
                                                               ParcelStatus::DELIVERY_MAN_ASSIGN,
                                                               ParcelStatus::DELIVERY_RE_SCHEDULE
                                                           ])
                                                           ->with(['deliveryman.user'])
                                                           ->latest()
                                                           ->first();
            
            $response = [
                'success' => true,
                'parcel' => $parcelhub,
                'pickup_man' => null,
                'delivery_man' => null
            ];
            
            if ($pickupEvent && $pickupEvent->pickupman && $pickupEvent->pickupman->user) {
                $response['pickup_man'] = [
                    'id' => $pickupEvent->pickupman->id,
                    'name' => $pickupEvent->pickupman->user->name,
                    'phone' => $pickupEvent->pickupman->user->mobile ?? ''
                ];
            }
            
            if ($deliveryEvent && $deliveryEvent->deliveryman && $deliveryEvent->deliveryman->user) {
                $response['delivery_man'] = [
                    'id' => $deliveryEvent->deliveryman->id,
                    'name' => $deliveryEvent->deliveryman->user->name,
                    'phone' => $deliveryEvent->deliveryman->user->mobile ?? ''
                ];
            }
            
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching parcel data: ' . $e->getMessage()
            ]);
        }
    }
}
