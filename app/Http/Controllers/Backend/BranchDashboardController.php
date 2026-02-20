<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Hub;
use App\Models\Backend\Parcel;
use App\Models\Backend\DeliveryMan;

class BranchDashboardController extends Controller
{
    public function dashboard($hubId)
    {
        $hub = Hub::findOrFail($hubId);

        $totalParcels = Parcel::where('hub_id', $hubId)->count();
        $totalDeliverymen = DeliveryMan::where('hub_id', $hubId)->count();
        $totalDelivered = Parcel::where('hub_id', $hubId)->where('status', 'delivered')->count();
        $totalReceived = Parcel::where('hub_id', $hubId)->where('status', 'received')->count();
        $totalPickup = Parcel::where('hub_id', $hubId)->where('status', 'pickup')->count();
        $totalReturn = Parcel::where('hub_id', $hubId)->where('status', 'returned')->count();

        return view('backend.branch.dashboard', [
            'hub' => $hub,
            'stats' => [
                'total_parcels' => $totalParcels,
                'total_deliverymen' => $totalDeliverymen,
                'total_delivered' => $totalDelivered,
                'total_received' => $totalReceived,
                'total_pickup' => $totalPickup,
                'total_return' => $totalReturn,
            ]
        ]);
    }
} 