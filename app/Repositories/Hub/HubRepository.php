<?php
namespace App\Repositories\Hub;
use App\Models\Backend\Hub;
use App\Models\Backend\Parcel;
use App\Repositories\Hub\HubInterface;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Enums\UserType;

class HubRepository implements HubInterface{
    public function all(){
        return Hub::orderByDesc('id')->paginate(10);
    }
    public function filter($request){
        return Hub::where(function($query)use($request){
            if($request->name){
                $query->where('name', 'like', '%' . $request->name . '%');
            }
            if($request->phone):
                $query->where('phone', 'like', '%' . $request->phone . '%');
            endif;

        })->orderByDesc('id')->paginate(10);
    }
    public function hubs(){
        return Hub::all();
    }
    public function get($id){
        return Hub::find($id);
    }

    public function store($request){
        try {
            // Create user for branch login
            $user = new User();
            $user->name = $request->company_name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->mobile = $request->phone;
            $user->user_type = UserType::HUB;
            $user->address = $request->address;
            // Handle image_id if photo is uploaded
            if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                $photo = $request->file('photo');
                $photoName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                // Ensure the directory exists
                $destinationPath = public_path('uploads/hubs');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $photo->move($destinationPath, $photoName);
                $user->image_id = null; // Set this if you have an upload system
            } else {
                $user->image_id = null;
            }
            $user->save();

            // Create hub and link to user
            $hub = new Hub();
            $hub->user_id = $user->id;
            $hub->company_name = $request->company_name;
            $hub->phone = $request->phone;
            $hub->owner_name = $request->owner_name;
            $hub->email = $request->email;
            if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                $photo = $request->file('photo');
                $photoName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $destinationPath = public_path('uploads/hubs');
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $photo->move($destinationPath, $photoName);
                $hub->photo = 'uploads/hubs/' . $photoName;
            }
            $hub->gst_no = $request->gst_no;
            $hub->address = $request->address;
            $hub->hub_lat = $request->lat;
            $hub->hub_long = $request->long;
            $hub->current_balance = $request->current_balance;
            $hub->status = $request->status;
            $hub->save();
            return true;
        } catch (\Exception $e) {
            Log::error('Hub creation failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }
    public function update($id, $request)
    {
        try {
            $hub = Hub::find($id);
            $hub->company_name = $request->company_name;
            $hub->phone = $request->phone;
            $hub->owner_name = $request->owner_name;
            $hub->email = $request->email;
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('uploads/hubs'), $photoName);
                $hub->photo = 'uploads/hubs/' . $photoName;
            }
            $hub->gst_no = $request->gst_no;
            $hub->address = $request->address;
            $hub->hub_lat = $request->lat;
            $hub->hub_long = $request->long;
            $hub->current_balance = $request->current_balance;
            $hub->status = $request->status;
            $hub->save();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function delete($id){
        return Hub::destroy($id);
    }


    public function parcelFilter($request,$id){
        $hub_id = $id;
       return  Parcel::where(['hub_id' => $hub_id])->orderByDesc('id')->where(function( $query ) use ( $request ) {
            if($request->parcel_date) {
                $date = explode('To', $request->parcel_date);
                if(is_array($date)) {
                    $from   = Carbon::parse(trim($date[0]))->startOfDay()->toDateTimeString();
                    $to     = Carbon::parse(trim($date[1]))->endOfDay()->toDateTimeString();
                    $query->whereBetween('updated_at', [$from, $to]);
                }
            }
        });
    }

}
