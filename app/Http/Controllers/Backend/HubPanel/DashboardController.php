<?php

namespace App\Http\Controllers\Backend\HubPanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Backend\Parcel;
use App\Models\Backend\DeliveryMan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $hubId = Auth::user()->hub_id;
        // Only parcels for this hub
        $totalParcel = Parcel::where('hub_id', $hubId)->count();
        $totalDeliveryMan = DeliveryMan::where('hub_id', $hubId)->where('status', 1)->count();
        $totalDelivered = Parcel::where('hub_id', $hubId)->where('status', \App\Enums\ParcelStatus::DELIVERED)->count();
        $totalReturn = Parcel::where('hub_id', $hubId)->where('status', \App\Enums\ParcelStatus::RETURN_RECEIVED_BY_MERCHANT)->count();
        $totalPickup = Parcel::where('hub_id', $hubId)->where('status', \App\Enums\ParcelStatus::PICKUP_ASSIGN)->count();
        $totalReceived = Parcel::where('hub_id', $hubId)->where('status', \App\Enums\ParcelStatus::RECEIVED_BY_HUB)->count();
        
        // Containers = Active delivery units (delivery men + parcels in transit)
        $activeDeliveryMen = DeliveryMan::where('hub_id', $hubId)->where('status', 1)->count();
        $parcelsInTransit = Parcel::where('hub_id', $hubId)
            ->whereIn('status', [\App\Enums\ParcelStatus::PICKUP_ASSIGN, \App\Enums\ParcelStatus::DELIVERY_MAN_ASSIGN])
            ->count();
        $totalContainer = $activeDeliveryMen + $parcelsInTransit;

        return view('backend.hub_panel.dashboard', compact(
            'totalParcel',
            'totalDeliveryMan',
            'totalDelivered',
            'totalReceived',
            'totalPickup',
            'totalReturn',
            'totalContainer'
        ));
    }
} 