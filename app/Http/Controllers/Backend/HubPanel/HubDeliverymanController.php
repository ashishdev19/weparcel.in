<?php
namespace App\Http\Controllers\Backend\HubPanel;

use App\Http\Controllers\Controller;
use App\Models\Backend\DeliveryMan;
use App\Enums\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Brian2694\Toastr\Facades\Toastr;

class HubDeliverymanController extends Controller
{
    public function index()
    {
        $hub_id = Auth::user()->hub_id;
        $deliverymen = DeliveryMan::where('hub_id', $hub_id)
            ->where('is_approved', true)
            ->with('user')
            ->get();
        return view('backend.hub_panel.deliveryman.index', compact('deliverymen'));
    }

    public function create()
    {
        $deliveryman = new DeliveryMan();
        return view('backend.hub_panel.deliveryman.create', compact('deliveryman'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required',
            'password' => 'required|min:6',
            'address' => 'required',
            'status' => 'required',
        ]);

        // 1. Create the user
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => bcrypt($request->password),
            'address' => $request->address,
            'status' => $request->status,
            'user_type' => \App\Enums\UserType::DELIVERYMAN,
            // Add other user fields as needed
        ]);

        // 2. Create the deliveryman
        $deliveryman = DeliveryMan::create([
            'user_id' => $user->id,
            'hub_id' => Auth::user()->hub_id,
            'is_approved' => false,
            // Add other deliveryman fields as needed
        ]);

        if ($user && $deliveryman) {
            Toastr::success(__('deliveryman.added_msg'), __('message.success'));
        } else {
            Toastr::error(__('deliveryman.error_msg'), __('message.error'));
        }
        return redirect()->route('hub-panel.deliveryman.index');
    }

    public function activate($id)
    {
        $deliveryman = DeliveryMan::findOrFail($id);
        $deliveryman->status = Status::ACTIVE;
        $deliveryman->save();
        Toastr::success(__('deliveryman.activated_msg'), __('message.success'));
        return redirect()->back();
    }

    public function deactivate($id)
    {
        $deliveryman = DeliveryMan::findOrFail($id);
        $deliveryman->status = Status::INACTIVE;
        $deliveryman->save();
        Toastr::success(__('deliveryman.deactivated_msg'), __('message.success'));
        return redirect()->back();
    }
} 