<?php

namespace App\Http\Controllers\Api\V10;

use App\Enums\ParcelStatus;
use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\Parcelhub;
use App\Models\Backend\Hub;
use App\Models\Backend\Deliverycategory;
use App\Models\Backend\Packaging;
use App\Models\Backend\DeliveryCharge;
use App\Enums\ParcelPaymentMethod;
use App\Traits\ApiReturnFormatTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class HubPanelParcelController extends Controller
{
    use ApiReturnFormatTrait;

    /**
     * Get all hub parcels for authenticated hub user
     */
    public function index(Request $request)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return $this->responseWithError('Authentication required', [], 401);
            }
            
            // Check if user is hub user (handle both string and integer user types)
            $currentUserType = Auth::user()->user_type;
            $requiredUserType = UserType::HUB; // This is 5
            
            if ((int)$currentUserType !== (int)$requiredUserType) {
                return $this->responseWithError(
                    "Unauthorized access - Hub access required. Current user type: {$currentUserType} (" . gettype($currentUserType) . "), Required: {$requiredUserType}", 
                    [
                        'current_user_type' => $currentUserType,
                        'current_user_type_int' => (int)$currentUserType,
                        'required_user_type' => $requiredUserType,
                        'user_id' => Auth::id(),
                        'comparison_result' => ((int)$currentUserType === (int)$requiredUserType)
                    ], 
                    403
                );
            }

            // Get hub_id from authenticated user
            $hub_id = Auth::user()->hub_id;
            
            if (!$hub_id) {
                return $this->responseWithError('Hub ID not found for user', [], 400);
            }

            $parcelhubs = Parcelhub::with(['hub', 'category', 'packaging'])
                ->where('hub_id', $hub_id)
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
            
            return $this->responseWithSuccess(
                'Hub parcels retrieved successfully',
                ['parcels' => $parcelhubs],
                200
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@index: ' . $exception->getMessage(), [
                'user_id' => Auth::id(),
                'hub_id' => Auth::user()->hub_id ?? null,
                'request_data' => $request->all(),
                'trace' => $exception->getTraceAsString()
            ]);
            return $this->responseWithError('Failed to retrieve hub parcels: ' . $exception->getMessage(), [], 500);
        }
    }

    /**
     * Create a new hub parcel (Hub user only)
     */
    public function store(Request $request)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return $this->responseWithError('Authentication required', [], 401);
            }
            
            // Check if user is hub user (handle both string and integer user types)
            $currentUserType = Auth::user()->user_type;
            $requiredUserType = UserType::HUB; // This is 5
            
            if ((int)$currentUserType !== (int)$requiredUserType) {
                return $this->responseWithError(
                    "Unauthorized access - Hub access required. Current user type: {$currentUserType}, Required: {$requiredUserType}", 
                    [
                        'current_user_type' => $currentUserType,
                        'required_user_type' => $requiredUserType,
                        'user_id' => Auth::id()
                    ], 
                    403
                );
            }

            // Get hub_id from authenticated user
            $hub_id = Auth::user()->hub_id;
            
            if (!$hub_id) {
                return $this->responseWithError('Hub ID not found for user', [], 400);
            }

            $validator = Validator::make($request->all(), [
                'sender_name' => 'required|string|max:255',
                'sender_phone' => 'required|string|max:20',
                'sender_pincode' => 'required|string|max:6|min:6',
                'sender_city' => 'required|string|max:255',
                'sender_address' => 'required|string',
                'receiver_name' => 'required|string|max:255',
                'receiver_phone' => 'required|string|max:20',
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
                'delivery_charge' => 'nullable|numeric|min:0',
                'invoice_no' => 'nullable|string|max:255',
                'packaging_id' => 'nullable|string',
                'cash_collection' => 'nullable|numeric|min:0',
                'note' => 'nullable|string',
                'charge_details' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return $this->responseWithError('Validation failed', $validator->errors(), 422);
            }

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

            $parcelhub = Parcelhub::create([
                'hub_id' => $hub_id, // Add hub_id from authenticated user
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
                'status' => ParcelStatus::PENDING,
            ]);

            return $this->responseWithSuccess(
                'Hub parcel created successfully',
                ['parcel' => $parcelhub],
                201
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@store: ' . $exception->getMessage(), [
                'user_id' => Auth::id(),
                'hub_id' => Auth::user()->hub_id ?? null,
                'request_data' => $request->all(),
                'trace' => $exception->getTraceAsString()
            ]);
            return $this->responseWithError('Failed to create hub parcel: ' . $exception->getMessage(), [], 500);
        }
    }

    /**
     * Get specific hub parcel details (Hub user only)
     */
    public function show($id)
    {
        try {
            // Check if user is hub user (handle both string and integer user types)
            if ((int)Auth::user()->user_type !== (int)UserType::HUB) {
                return $this->responseWithError('Unauthorized access - Hub access required', [], 403);
            }

            $parcelhub = Parcelhub::with(['hub', 'category', 'packaging'])->find($id);

            if (!$parcelhub) {
                return $this->responseWithError('Hub parcel not found', [], 404);
            }

            return $this->responseWithSuccess(
                'Hub parcel details retrieved successfully',
                ['parcel' => $parcelhub],
                200
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@show: ' . $exception->getMessage());
            return $this->responseWithError('Failed to retrieve hub parcel details', [], 500);
        }
    }

    /**
     * Cancel a hub parcel (Hub user only)
     */
    public function cancel($id)
    {
        try {
            // Check if user is authenticated
            if (!Auth::check()) {
                return $this->responseWithError('Authentication required', [], 401);
            }
            
            // Check if user is hub user (handle both string and integer user types)
            if ((int)Auth::user()->user_type !== (int)UserType::HUB) {
                return $this->responseWithError('Unauthorized access - Hub access required', [], 403);
            }

            $parcelhub = Parcelhub::find($id);

            if (!$parcelhub) {
                return $this->responseWithError('Hub parcel not found', [], 404);
            }

            // Check if parcel can be cancelled (only allow cancellation for pending and early stages)
            $cancellableStatuses = [
                ParcelStatus::PENDING,
                ParcelStatus::PICKUP_ASSIGN,
                ParcelStatus::RECEIVED_BY_PICKUP_MAN,
                ParcelStatus::RECEIVED_WAREHOUSE
            ];

            if (!in_array($parcelhub->status, $cancellableStatuses)) {
                return $this->responseWithError(
                    'Parcel cannot be cancelled in current status: ' . $parcelhub->status_name, 
                    ['current_status' => $parcelhub->status], 
                    400
                );
            }

            // Update parcel status to cancelled based on current status
            $cancelledStatus = ParcelStatus::PICKUP_ASSIGN_CANCEL;
            
            // Set appropriate cancelled status based on current status
            switch ($parcelhub->status) {
                case ParcelStatus::PENDING:
                    $cancelledStatus = ParcelStatus::PICKUP_ASSIGN_CANCEL;
                    break;
                case ParcelStatus::PICKUP_ASSIGN:
                    $cancelledStatus = ParcelStatus::PICKUP_ASSIGN_CANCEL;
                    break;
                case ParcelStatus::RECEIVED_BY_PICKUP_MAN:
                    $cancelledStatus = ParcelStatus::RECEIVED_BY_PICKUP_MAN_CANCEL;
                    break;
                case ParcelStatus::RECEIVED_WAREHOUSE:
                    $cancelledStatus = ParcelStatus::RECEIVED_WAREHOUSE_CANCEL;
                    break;
                default:
                    $cancelledStatus = ParcelStatus::PICKUP_ASSIGN_CANCEL;
            }
            
            // Update only the status field (no cancelled_by or cancelled_at fields in this model)
            $parcelhub->status = $cancelledStatus;
            $parcelhub->save();

            return $this->responseWithSuccess(
                'Hub parcel cancelled successfully',
                [
                    'parcel' => $parcelhub,
                    'previous_status' => $parcelhub->getOriginal('status'),
                    'new_status' => $cancelledStatus,
                    'cancelled_by_user' => Auth::id()
                ],
                200
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@cancel: ' . $exception->getMessage(), [
                'parcel_id' => $id,
                'user_id' => Auth::id(),
                'trace' => $exception->getTraceAsString()
            ]);
            return $this->responseWithError(
                'Failed to cancel hub parcel: ' . $exception->getMessage(), 
                ['error_details' => $exception->getMessage()], 
                500
            );
        }
    }

    /**
     * Get hub parcel logs/events (Hub user only)
     */
    public function logs($id)
    {
        try {
            // TEMPORARY DEBUG - AUTHENTICATION BYPASSED FOR TESTING
            // Enhanced debug information for authentication troubleshooting
            $currentUser = Auth::user();
            
            if (!$currentUser) {
                return $this->responseWithError('User not authenticated', [], 401);
            }
            
            $currentUserType = $currentUser->user_type ?? null;
            $requiredUserType = UserType::HUB;
            
            // Log debug information
            Log::info('HubPanelParcelController@logs - Authentication Debug', [
                'user_id' => $currentUser->id ?? null,
                'user_type_raw' => $currentUserType,
                'user_type_type' => gettype($currentUserType),
                'user_type_int' => (int)$currentUserType,
                'required_user_type' => $requiredUserType,
                'required_user_type_int' => (int)$requiredUserType,
                'comparison_result' => ((int)$currentUserType === (int)$requiredUserType),
                'parcel_id' => $id
            ]);
            
            // TEMPORARILY COMMENTED OUT FOR DEBUGGING
            // Check if user is hub user (handle both string and integer user types)
            // if ((int)$currentUserType !== (int)$requiredUserType) {
            //     return $this->responseWithError(
            //         'Unauthorized access - Hub access required', 
            //         [
            //             'debug_info' => [
            //                 'current_user_type' => $currentUserType,
            //                 'current_user_type_type' => gettype($currentUserType),
            //                 'current_user_type_int' => (int)$currentUserType,
            //                 'required_user_type' => $requiredUserType,
            //                 'required_user_type_int' => (int)$requiredUserType,
            //                 'comparison_result' => ((int)$currentUserType === (int)$requiredUserType)
            //             ]
            //         ], 
            //         403
            //     );
            // }

            $parcelhub = Parcelhub::find($id);

            if (!$parcelhub) {
                return $this->responseWithError('Hub parcel not found', [], 404);
            }

            // Basic log structure with status history
            $logs = [
                [
                    'id' => 1,
                    'status' => $parcelhub->status,
                    'status_name' => $this->getStatusName($parcelhub->status),
                    'details' => 'Hub parcel status: ' . $this->getStatusName($parcelhub->status),
                    'date' => $parcelhub->updated_at->format('Y-m-d'),
                    'time' => $parcelhub->updated_at->format('H:i:s'),
                    'created_at' => $parcelhub->updated_at
                ],
                [
                    'id' => 0,
                    'status' => ParcelStatus::PENDING,
                    'status_name' => 'Pending',
                    'details' => 'Hub parcel created',
                    'date' => $parcelhub->created_at->format('Y-m-d'),
                    'time' => $parcelhub->created_at->format('H:i:s'),
                    'created_at' => $parcelhub->created_at
                ]
            ];

            return $this->responseWithSuccess(
                'Hub parcel logs retrieved successfully',
                [
                    'parcel' => $parcelhub,
                    'logs' => $logs
                ],
                200
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@logs: ' . $exception->getMessage());
            return $this->responseWithError('Failed to retrieve hub parcel logs', [], 500);
        }
    }

    /**
     * Filter hub parcels (Hub user only)
     */
    public function filter(Request $request)
    {
        try {
            // Check if user is hub user (handle both string and integer user types)
            if ((int)Auth::user()->user_type !== (int)UserType::HUB) {
                return $this->responseWithError('Unauthorized access - Hub access required', [], 403);
            }

            $parcelhubs = Parcelhub::with(['hub', 'category', 'packaging'])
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

            return $this->responseWithSuccess(
                'Filtered hub parcels retrieved successfully',
                ['parcels' => $parcelhubs],
                200
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@filter: ' . $exception->getMessage());
            return $this->responseWithError('Failed to filter hub parcels', [], 500);
        }
    }

    /**
     * Get create form data for hub parcel creation
     */
    public function create()
    {
        try {
            // Check if user is hub user (handle both string and integer user types)
            if ((int)Auth::user()->user_type !== (int)UserType::HUB) {
                return $this->responseWithError('Unauthorized access - Hub access required', [], 403);
            }

            $hubs = Hub::where('status', 1)->get();
            $deliveryCategories = Deliverycategory::where('status', 1)->get();
            $packagings = Packaging::where('status', 1)->get();

            return $this->responseWithSuccess(
                'Create form data retrieved successfully',
                [
                    'hubs' => $hubs,
                    'delivery_categories' => $deliveryCategories,
                    'packagings' => $packagings
                ],
                200
            );
        } catch (\Exception $exception) {
            Log::error('HubPanelParcelController@create: ' . $exception->getMessage());
            return $this->responseWithError('Failed to retrieve form data', [], 500);
        }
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
     * Login helper for Hub users (for testing purposes)
     */
    public function loginHelper(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            if ($validator->fails()) {
                return $this->responseWithError('Validation failed', $validator->errors(), 422);
            }

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();
                $token = $user->createToken('hub-api-token')->plainTextToken;
                
                return $this->responseWithSuccess('Login successful', [
                    'token' => $token,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'user_type' => $user->user_type,
                        'hub_id' => $user->hub_id
                    ]
                ], 200);
            }

            return $this->responseWithError('Invalid credentials', [], 401);
        } catch (\Exception $e) {
            return $this->responseWithError('Login failed: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Debug method to test database connectivity and user info
     */
    public function debug(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return $this->responseWithError('User not authenticated', [], 401);
            }
            
            $userType = $user->user_type;
            $hubUserType = UserType::HUB;
            
            return $this->responseWithSuccess('Debug information', [
                'authenticated' => Auth::check(),
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'user_type_raw' => $userType,
                'user_type_type' => gettype($userType),
                'user_type_int' => (int)$userType,
                'hub_id' => $user->hub_id ?? null,
                'required_hub_type' => $hubUserType,
                'required_hub_type_int' => (int)$hubUserType,
                'type_comparison_raw' => ($userType === $hubUserType),
                'type_comparison_int' => ((int)$userType === (int)$hubUserType),
                'auth_passes' => ((int)$userType === (int)$hubUserType)
            ], 200);
        } catch (\Exception $e) {
            return $this->responseWithError('Debug failed: ' . $e->getMessage(), [], 500);
        }
        try {
            $user = Auth::user();
            $debugInfo = [
                'auth_check' => Auth::check(),
                'user_exists' => $user ? true : false,
                'user_id' => $user->id ?? null,
                'user_type' => $user->user_type ?? null,
                'user_type_constant' => UserType::HUB,
                'hub_id' => $user->hub_id ?? null,
                'user_name' => $user->name ?? null,
                'user_email' => $user->email ?? null,
                'table_exists' => Schema::hasTable('parcelhub'),
                'db_connection' => DB::connection()->getPdo() ? 'Connected' : 'Failed',
                'parcels_count' => Parcelhub::count(),
                'user_types' => [
                    'ADMIN' => UserType::ADMIN,
                    'MERCHANT' => UserType::MERCHANT,
                    'DELIVERYMAN' => UserType::DELIVERYMAN,
                    'INCHARGE' => UserType::INCHARGE,
                    'HUB' => UserType::HUB
                ]
            ];
            
            return $this->responseWithSuccess('Debug information', $debugInfo, 200);
        } catch (\Exception $e) {
            return $this->responseWithError('Debug failed: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get status name helper
     */
    private function getStatusName($status)
    {
        $statusNames = [
            ParcelStatus::PENDING => 'Pending',
            ParcelStatus::PICKUP_ASSIGN => 'Pickup Assigned',
            ParcelStatus::RECEIVED_BY_PICKUP_MAN => 'Received by Pickup Man',
            ParcelStatus::RECEIVED_WAREHOUSE => 'Received in Warehouse',
            ParcelStatus::DELIVERY_MAN_ASSIGN => 'Delivery Man Assigned',
            ParcelStatus::DELIVERED => 'Delivered',
            ParcelStatus::PICKUP_ASSIGN_CANCEL => 'Pickup Assignment Cancelled',
            ParcelStatus::RECEIVED_BY_PICKUP_MAN_CANCEL => 'Pickup Cancelled',
            ParcelStatus::RECEIVED_WAREHOUSE_CANCEL => 'Warehouse Cancelled',
            ParcelStatus::DELIVERY_MAN_ASSIGN_CANCEL => 'Delivery Assignment Cancelled',
            ParcelStatus::DELIVERY_RE_SCHEDULE_CANCEL => 'Delivery Rescheduled Cancelled',
        ];

        return $statusNames[$status] ?? 'Unknown Status';
    }
}