<?php
namespace App\Repositories\MerchantPanel\MerchantParcel;

use App\Enums\ApprovalStatus;
use App\Enums\ParcelStatus;
use App\Enums\DeliveryType;
use App\Enums\DeliveryTime;
use App\Enums\ParcelPaymentMethod;
use App\Enums\Status;
use App\Http\Resources\MerchantParcelExportResource;
use App\Http\Services\PushNotificationService;
use App\Models\Backend\Deliverycategory;
use App\Models\Backend\DeliveryCharge;

use App\Models\Backend\ParcelLogs;
use App\Models\Backend\Merchant;
use App\Models\Backend\MerchantDeliveryCharge;
use App\Models\Backend\Packaging;
use App\Models\Backend\Parcel;
use App\Models\MerchantShops;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Backend\ParcelEvent;
use App\Models\Config;
use App\Models\Subscribe;
use App\Models\User;
use App\Repositories\Wallet\WalletInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MerchantParcelRepository implements MerchantParcelInterface {

    protected $walletRepo;
    public function __construct(WalletInterface $walletRepo)
    {
        $this->walletRepo    = $walletRepo;
    }

    public function all($merchant_id){
        return Parcel::where('merchant_id',$merchant_id)->orderByDesc('id')->paginate(10);
    }
    public function parcelAll($merchant_id){
        return Parcel::with('merchant')->where('merchant_id',$merchant_id)->orderByDesc('id')->get();
    }

    public function deliveryTypes(){
        $types=[
            'same_day',
            'next_day',
            'sub_city',
            'outside_City',
        ];
        return Config::whereIn('key',$types)->where('value',1)->get();
    }

    public function parcelBank($merchant_id){
        return Parcel::where('parcel_bank', "on")->where('merchant_id',$merchant_id)->orderByDesc('id')->paginate(10);
    }

    public function filter($merchant_id,$request){

        return Parcel::where('merchant_id',$merchant_id)->orderByDesc('id')->where(function( $query ) use ( $request ) {

            if($request->parcel_date) {
                $date = explode('To', $request->parcel_date);
                if(is_array($date)) {
                    $from   = Carbon::parse(trim($date[0]))->startOfDay()->toDateTimeString();
                    $to     = Carbon::parse(trim($date[1]))->endOfDay()->toDateTimeString();
                    $query->whereBetween('created_at', [$from, $to]);
                }
            }

            if($request->parcel_status) {
                $query->where('status',$request->parcel_status);
            }

            if($request->parcel_customer) {
                $query->where('customer_name', 'like', '%' . $request->parcel_customer . '%');
            }
            if($request->parcel_customer_phone) {
                $query->where('customer_phone', 'like', '%' . $request->parcel_customer_phone . '%');
            }
            if($request->invoice_id) {
                $query->where('invoice_no', 'like', '%' . $request->invoice_id . '%');
            }

        })->paginate(10);
    }

    public function parcelEvents($id){
        return ParcelEvent::where('parcel_id',$id)->orderBy('created_at','desc')->get();
    }

    public function get($id) {
        return Parcel::find($id);
    }

    public function details($id) {
        return Parcel::where('id', $id)->with('merchant', 'merchant.user','merchantShop','deliveryCategory','packaging')->first();
    }

    public function statusUpdate($id, $status_id) {
        $parcel         = Parcel::find($id);
        $parcel->status = $status_id;
        $parcel->save();
        return true;
    }

    public function getMerchant($id){
        return Merchant::where('user_id',$id)->first();
    }

    public function getShop($id){
        return MerchantShops::where('merchant_id',$id)->first();
    }
    public function getShops($id){
        $merchantShops      = [];
        $merchantShop       = MerchantShops::where(['merchant_id'=>$id,'default_shop'=>Status::ACTIVE])->first();
        $merchantShops[]    = $merchantShop;
        $merchantShopArray  = MerchantShops::where(['merchant_id'=>$id,'default_shop'=>Status::INACTIVE])->get();
        if(!blank($merchantShopArray)){
            foreach ($merchantShopArray as $shop){
                $merchantShops[] = $shop;
            }
        }
        return $merchantShops;
    }

    public function deliveryCharges(){
        return DeliveryCharge::distinct('category_id')->pluck('category_id');
    }

    public function deliveryCategories(){
        return pluck(Deliverycategory::all(), 'obj', 'id');
    }

    public function packaging(){
        return Packaging::where('status',Status::ACTIVE)->get();
    }

    public function store($request,$merchant_id) {

        Log::info('MerchantParcelRepository@store called', ['request' => $request->all(), 'merchantId' => $merchant_id]);
        try {
            $chargeDetails = json_decode($request->chargeDetails);
            Log::info('Decoded chargeDetails', ['chargeDetails' => $chargeDetails]);

            $parcel                         = new Parcel();
            $parcel->merchant_id            = $request->merchant_id ?? $merchant_id;
            $parcel->product_name           = $request->product_name;
            $parcel->first_hub_id           = auth()->user()->hub_id;
            $parcel->hub_id                 = auth()->user()->hub_id;
            $parcel->category_id            = $request->category_id;
            if($request->weight){
                $parcel->weight                 = $request->weight;
            }
            if($request->quantity){
                $parcel->quantity               = $request->quantity;
            } else {
                $parcel->quantity               = 1; // Default quantity
            }
            $parcel->invoice_no             = $request->invoice_no;
            
            // Handle invoice file upload
            if($request->hasFile('invoice_file')) {
                $file = $request->file('invoice_file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/invoices', $fileName, 'public');
                $parcel->invoice_file = 'storage/' . $filePath;
            }
            
            $parcel->cash_collection        = $request->cash_collection;
            if($request->selling_price){
                $parcel->selling_price          = $request->selling_price;
            }

            $parcel->merchant_shop_id       = $request->shop_id;
            $parcel->pickup_phone           = $request->pickup_phone;
            $parcel->pickup_address         = $request->pickup_address;
            $parcel->pickup_lat             = $request->pickup_lat;
            $parcel->pickup_long            = $request->pickup_long;


            $parcel->customer_name          = $request->customer_name;
            $parcel->customer_phone         = $request->customer_phone;
            $parcel->customer_address       = $request->customer_address;
            $parcel->customer_lat           = $request->lat;
            $parcel->customer_long          = $request->long;

            $parcel->delivery_type_id       = $request->delivery_type_id ?? DeliveryType::NEXTDAY; // Default to next day
            $parcel->priority_type_id       = $request->priority_id;
            // Pickup & Delivery Time
            $deliveryTypeId = $parcel->delivery_type_id; // Use the assigned value for conditions
            if($deliveryTypeId == DeliveryType::SAMEDAY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d');
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                }
            }
            elseif($request->delivery_type_id == DeliveryType::NEXTDAY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +2 day'));
                }
            }
            elseif($request->delivery_type_id == DeliveryType::SUBCITY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::SUBCITY .' day'));
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::SUBCITY + 1 .' day'));
                }
            }
            elseif($request->delivery_type_id == DeliveryType::OUTSIDECITY){
                if(date('H') < DeliveryTime::LAST_TIME){
                    $parcel->pickup_date      = date('Y-m-d');
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::OUTSIDECITY .' day'));
                }
                else{
                    $parcel->pickup_date      = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));
                    $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +'. DeliveryTime::OUTSIDECITY + 1 .' day'));
                }
            }
            // End Pickup & Delivery Time

            // Calculate backend charges
            $deliveryCharge = 0;
            $packagingAmount = 0;
            $liquidFragileAmount = 0;
            $codCharge = 0;
            $codAmount = 0;
            
            // Get base delivery charge
            if($request->category_id && $request->weight) {
                $merchant = Merchant::find($request->merchant_id ?? $merchant_id);
                $charges = MerchantDeliveryCharge::where([
                    'merchant_id' => $merchant->id,
                    'category_id' => $request->category_id,
                    'weight' => $request->weight
                ])->first();
                
                if (!$charges) {
                    $charges = DeliveryCharge::where(['category_id' => $request->category_id])->first();
                }
                
                if ($charges) {
                    $deliveryTypeId = $request->delivery_type_id ?? DeliveryType::NEXTDAY;
                    if($deliveryTypeId == DeliveryType::SAMEDAY) {
                        $deliveryCharge = $charges->same_day ?? 0;
                    } elseif($deliveryTypeId == DeliveryType::NEXTDAY) {
                        $deliveryCharge = $charges->next_day ?? 0;
                    } elseif($deliveryTypeId == DeliveryType::SUBCITY) {
                        $deliveryCharge = $charges->sub_city ?? 0;
                    } elseif($deliveryTypeId == DeliveryType::OUTSIDECITY) {
                        $deliveryCharge = $charges->outside_city ?? 0;
                    }
                }
            }
            
            // Calculate COD charges - Add +40 for COD
            if($request->parcel_payment_method == ParcelPaymentMethod::COD) {
                $codCharge = 40; // Fixed +40 for COD
                $codAmount = $codCharge; // For COD, the amount is fixed
            }
            
            // Calculate packaging charges
            if($request->packaging_id) {
                $packaging = Packaging::find($request->packaging_id);
                if($packaging) {
                    $packagingAmount = $packaging->price;
                }
            }
            
            // Calculate liquid/fragile charges
            if(isset($request->fragileLiquid) && $request->fragileLiquid == 'on') {
                $liquidFragileAmount = SettingHelper('fragile_liquid_charge') ?? 0;
            }
            
            // Calculate total delivery amount
            $totalCharges = $deliveryCharge + $codAmount + $packagingAmount + $liquidFragileAmount;
            $vatPercent = $merchant->vat ?? 0; // Use merchant's GST percentage
            $vatAmount = ($totalCharges * $vatPercent) / 100;
            $totalWithVat = $totalCharges + $vatAmount;
            $currentPayable = $request->cash_collection - $totalWithVat;
            
            // Set calculated charges
            $parcel->vat                    = $vatPercent;
            $parcel->vat_amount             = $vatAmount;
            $parcel->delivery_charge        = $deliveryCharge;
            $parcel->cod_charge             = $codCharge;
            $parcel->cod_amount             = $codAmount;
            $parcel->total_delivery_amount  = $totalCharges;
            $parcel->current_payable        = $currentPayable;
            $parcel->note                   = $request->note;
            $parcel->parcel_bank            = $request->parcel_bank;
            $parcel->status                 = ParcelStatus::PENDING;
            
            if($request->packaging_id){
                $parcel->packaging_id       = $request->packaging_id;
                $parcel->packaging_amount   = $packagingAmount;
            }
            
            if(isset($request->fragileLiquid) && $request->fragileLiquid == 'on'){
                $parcel->liquid_fragile_amount = $liquidFragileAmount;
            }

            // Set dimensions
            if($request->length) $parcel->length = $request->length;
            if($request->breadth) $parcel->breadth = $request->breadth;
            if($request->height) $parcel->height = $request->height;
            $parcel->tracking_id             = generateGlobalTrackingId();
            $parcel->parcel_payment_method   = $request->parcel_payment_method?? ParcelPaymentMethod::COD;
            $parcel->save();

            //wallet 
            if ($parcel && $request->parcel_payment_method == ParcelPaymentMethod::PREPAID) :
                $w_merchant                 =  Merchant::find($request->merchant_id);
                $m_user_id                  = $w_merchant->user_id;
                $w_merchant->wallet_balance = $w_merchant->wallet_balance - $parcel->total_delivery_amount;
                $w_merchant->save();

                $walletExpense                 = new Request();
                $walletExpense['user_id']      = $m_user_id;
                $walletExpense['merchant_id']  = $request->merchant_id;
                $walletExpense['tracking_id']  = $parcel->tracking_id;
                $walletExpense['amount']       = $parcel->total_delivery_amount;
                $this->walletRepo->expense($walletExpense);
            endif; 
            //end wallet

            return true;
        }
        catch (\Exception $e) {
            Log::error('MerchantParcelRepository@store exception: ' . $e->getMessage());
            return false;
        }
    }

    public function duplicateStore($request,$merchant_id) {
        try {
            Log::info('MerchantParcelRepository@duplicateStore called', ['request' => $request->all(), 'merchantId' => $merchant_id]);
            
            $duplicate_parcel = $this->get($request->parcel_id);
            if (!$duplicate_parcel) {
                Log::error('Original parcel not found for duplication', ['parcel_id' => $request->parcel_id]);
                return false;
            }

            $parcel = new Parcel();
            
            // Basic parcel information
            $parcel->merchant_id            = $request->merchant_id ?? $merchant_id;
            $parcel->product_name           = $request->product_name;
            $parcel->category_id            = $request->category_id;
            
            if($request->weight !== null && $request->weight !== ""){
                $parcel->weight             = $request->weight;
            }
            
            if($request->quantity !== null && $request->quantity !== ""){
                $parcel->quantity           = $request->quantity;
            } else {
                $parcel->quantity           = 1; // Default quantity
            }
            
            $parcel->invoice_no             = $request->invoice_no;
            
            // Handle invoice file upload (only if not removing and has new file, or if removing don't copy old)
            if($request->hasFile('invoice_file')) {
                $file = $request->file('invoice_file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/invoices', $fileName, 'public');
                $parcel->invoice_file = 'storage/' . $filePath;
            } elseif($request->remove_invoice_file != '1' && $duplicate_parcel->invoice_file) {
                // Copy the invoice file from original parcel if not removing
                $parcel->invoice_file = $duplicate_parcel->invoice_file;
            }
            
            $parcel->cash_collection        = $request->cash_collection ?? 0;
            
            if($request->selling_price){
                $parcel->selling_price      = $request->selling_price;
            }

            // Dimensions
            $parcel->length = $request->length;
            $parcel->breadth = $request->breadth;
            $parcel->height = $request->height;

            // Contact and address information
            $parcel->merchant_shop_id       = $request->shop_id;
            $parcel->pickup_phone           = $request->pickup_phone;
            $parcel->pickup_address         = $request->pickup_address;
            $parcel->pickup_lat             = $request->pickup_lat;
            $parcel->pickup_long            = $request->pickup_long;

            $parcel->customer_name          = $request->customer_name;
            $parcel->customer_phone         = $request->customer_phone;
            $parcel->customer_address       = $request->customer_address;
            $parcel->customer_lat           = $request->lat;
            $parcel->customer_long          = $request->long;

            // Set priority and delivery type
            $parcel->priority_type_id       = $request->priority_id ?? 2;
            $parcel->delivery_type_id       = $request->delivery_type_id ?? 1; // Default to same day

            // Simple delivery date calculation
            $parcel->pickup_date      = date('Y-m-d');
            $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));

            // Notes and payment method
            $parcel->note                   = $request->note;
            $parcel->parcel_payment_method  = $request->parcel_payment_method;
            $parcel->status                 = ParcelStatus::PENDING;
            
            // Handle packaging
            $packagingAmount = 0;
            if($request->packaging_id){
                $parcel->packaging_id       = $request->packaging_id;
                // Get packaging price from the packaging table
                $packaging = Packaging::find($request->packaging_id);
                if ($packaging) {
                    $packagingAmount = $packaging->price;
                    $parcel->packaging_amount = $packagingAmount;
                }
            }

            // Handle fragile/liquid checkbox
            $liquidFragileAmount = 0;
            if(isset($request->fragileLiquid) && $request->fragileLiquid=='on'){
                $liquidFragileAmount = SettingHelper('fragile_liquid_charge') ?? 0;
                $parcel->liquid_fragile_amount = $liquidFragileAmount;
            } else {
                $parcel->liquid_fragile_amount = null;
            }
            
            // Calculate backend charges
            $deliveryCharge = 0;
            $codCharge = 0;
            $codAmount = 0;
            
            // Get base delivery charge
            if($request->category_id && $request->weight) {
                $merchant = Merchant::find($request->merchant_id ?? $merchant_id);
                $charges = MerchantDeliveryCharge::where([
                    'merchant_id' => $merchant->id,
                    'category_id' => $request->category_id,
                    'weight' => $request->weight
                ])->first();
                
                if (!$charges) {
                    $charges = DeliveryCharge::where(['category_id' => $request->category_id])->first();
                }
                
                if ($charges) {
                    $deliveryTypeId = $request->delivery_type_id ?? 1;
                    if($deliveryTypeId == 1) {
                        $deliveryCharge = $charges->same_day ?? 0;
                    } elseif($deliveryTypeId == 2) {
                        $deliveryCharge = $charges->next_day ?? 0;
                    } elseif($deliveryTypeId == 3) {
                        $deliveryCharge = $charges->sub_city ?? 0;
                    } elseif($deliveryTypeId == 4) {
                        $deliveryCharge = $charges->outside_city ?? 0;
                    }
                }
            }
            
            // Calculate COD charges - Add +40 for COD
            if($request->parcel_payment_method == ParcelPaymentMethod::COD) {
                $codCharge = 40; // Fixed +40 for COD
                $codAmount = $codCharge; // For COD, the amount is fixed
            }
            
            // Calculate total delivery amount
            $totalCharges = $deliveryCharge + $codAmount + $packagingAmount + $liquidFragileAmount;
            $vatPercent = $merchant->vat ?? 0; // Use merchant's GST percentage
            $vatAmount = ($totalCharges * $vatPercent) / 100;
            $totalWithVat = $totalCharges + $vatAmount;
            $currentPayable = $request->cash_collection - $totalWithVat;
            
            // Set calculated charges
            $parcel->vat                    = $vatPercent;
            $parcel->vat_amount             = $vatAmount;
            $parcel->delivery_charge        = $deliveryCharge;
            $parcel->cod_charge             = $codCharge;
            $parcel->cod_amount             = $codAmount;
            $parcel->total_delivery_amount  = $totalCharges;
            $parcel->current_payable        = $currentPayable;

            // Generate tracking ID
            $parcel->tracking_id = generateGlobalTrackingId();

            Log::info('About to save duplicated parcel', ['parcel_data' => $parcel->toArray()]);
            $parcel->save();
            Log::info('Duplicated parcel saved successfully', ['parcel_id' => $parcel->id]);

            // Handle wallet for prepaid orders
            if ($parcel && $request->parcel_payment_method == ParcelPaymentMethod::PREPAID && $parcel->total_delivery_amount > 0) {
                $w_merchant = Merchant::find($request->merchant_id ?? $merchant_id);
                if ($w_merchant && $w_merchant->wallet_balance >= $parcel->total_delivery_amount) {
                    $m_user_id = $w_merchant->user_id;
                    $w_merchant->wallet_balance = $w_merchant->wallet_balance - $parcel->total_delivery_amount;
                    $w_merchant->save();

                    $walletExpense = new Request();
                    $walletExpense['user_id'] = $m_user_id;
                    $walletExpense['merchant_id'] = $request->merchant_id ?? $merchant_id;
                    $walletExpense['tracking_id'] = $parcel->tracking_id;
                    $walletExpense['amount'] = $parcel->total_delivery_amount;
                    $this->walletRepo->expense($walletExpense);
                }
            }

            return true;
        }
        catch (\Exception $e) {
            Log::error('Error duplicating parcel', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return false;
        }
    }

    public function update($id, $request,$merchant_id) {

        try {
            Log::info('MerchantParcelRepository@update called', ['id' => $id, 'request' => $request->all(), 'merchantId' => $merchant_id]);
            
            $parcel = Parcel::find($id);
            if (!$parcel) {
                Log::error('Parcel not found', ['id' => $id]);
                return false;
            }

            // Basic parcel information
            $parcel->merchant_id            = $request->merchant_id ?? $merchant_id;
            $parcel->product_name           = $request->product_name;
            $parcel->category_id            = $request->category_id;
            
            if($request->weight !== null && $request->weight !== ""){
                $parcel->weight             = $request->weight;
            }
            
            if($request->quantity !== null && $request->quantity !== ""){
                $parcel->quantity           = $request->quantity;
            } else {
                $parcel->quantity           = 1; // Default quantity
            }
            
            $parcel->invoice_no             = $request->invoice_no;
            
            // Handle invoice file removal
            if($request->remove_invoice_file == '1' && $parcel->invoice_file) {
                // Delete the old file
                $oldFilePath = public_path($parcel->invoice_file);
                if(file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
                $parcel->invoice_file = null;
            }
            
            // Handle invoice file upload
            if($request->hasFile('invoice_file')) {
                // Delete old file if exists
                if($parcel->invoice_file) {
                    $oldFilePath = public_path($parcel->invoice_file);
                    if(file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $file = $request->file('invoice_file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/invoices', $fileName, 'public');
                $parcel->invoice_file = 'storage/' . $filePath;
            }
            
            $parcel->cash_collection        = $request->cash_collection ?? 0;
            
            if($request->selling_price){
                $parcel->selling_price      = $request->selling_price;
            }

            // Dimensions
            $parcel->length = $request->length;
            $parcel->breadth = $request->breadth;
            $parcel->height = $request->height;

            // Contact and address information
            $parcel->merchant_shop_id       = $request->shop_id;
            $parcel->pickup_phone           = $request->pickup_phone;
            $parcel->pickup_address         = $request->pickup_address;
            $parcel->pickup_lat             = $request->pickup_lat;
            $parcel->pickup_long            = $request->pickup_long;

            $parcel->customer_name          = $request->customer_name;
            $parcel->customer_phone         = $request->customer_phone;
            $parcel->customer_address       = $request->customer_address;
            $parcel->customer_lat           = $request->lat;
            $parcel->customer_long          = $request->long;

            // Set priority and delivery type
            $parcel->priority_type_id       = $request->priority_id ?? 2;
            $parcel->delivery_type_id       = $request->delivery_type_id ?? 1; // Default to same day

            // Simple delivery date calculation - can be enhanced later
            $parcel->pickup_date      = date('Y-m-d');
            $parcel->delivery_date    = date('Y-m-d', strtotime(date('Y-m-d') . ' +1 day'));

            // Notes and payment method
            $parcel->note                   = $request->note;
            $parcel->parcel_payment_method  = $request->parcel_payment_method;
            
            // Handle packaging
            $packagingAmount = 0;
            if($request->packaging_id){
                $parcel->packaging_id       = $request->packaging_id;
                // Get packaging price from the packaging table
                $packaging = Packaging::find($request->packaging_id);
                if ($packaging) {
                    $packagingAmount = $packaging->price;
                    $parcel->packaging_amount = $packagingAmount;
                }
            }

            // Handle fragile/liquid checkbox
            $liquidFragileAmount = 0;
            if(isset($request->fragileLiquid) && $request->fragileLiquid=='on'){
                $liquidFragileAmount = SettingHelper('fragile_liquid_charge') ?? 0;
                $parcel->liquid_fragile_amount = $liquidFragileAmount;
            } else {
                $parcel->liquid_fragile_amount = null;
            }
            
            // Calculate backend charges
            $deliveryCharge = 0;
            $codCharge = 0;
            $codAmount = 0;
            
            // Get base delivery charge
            if($request->category_id && $request->weight) {
                $merchant = Merchant::find($request->merchant_id ?? $merchant_id);
                $charges = MerchantDeliveryCharge::where([
                    'merchant_id' => $merchant->id,
                    'category_id' => $request->category_id,
                    'weight' => $request->weight
                ])->first();
                
                if (!$charges) {
                    $charges = DeliveryCharge::where(['category_id' => $request->category_id])->first();
                }
                
                if ($charges) {
                    $deliveryTypeId = $request->delivery_type_id ?? 1;
                    if($deliveryTypeId == 1) {
                        $deliveryCharge = $charges->same_day ?? 0;
                    } elseif($deliveryTypeId == 2) {
                        $deliveryCharge = $charges->next_day ?? 0;
                    } elseif($deliveryTypeId == 3) {
                        $deliveryCharge = $charges->sub_city ?? 0;
                    } elseif($deliveryTypeId == 4) {
                        $deliveryCharge = $charges->outside_city ?? 0;
                    }
                }
            }
            
            // Calculate COD charges - Add +40 for COD
            if($request->parcel_payment_method == ParcelPaymentMethod::COD) {
                $codCharge = 40; // Fixed +40 for COD
                $codAmount = $codCharge; // For COD, the amount is fixed
            }
            
            // Calculate total delivery amount
            $totalCharges = $deliveryCharge + $codAmount + $packagingAmount + $liquidFragileAmount;
            $vatPercent = $merchant->vat ?? 0; // Use merchant's GST percentage
            $vatAmount = ($totalCharges * $vatPercent) / 100;
            $totalWithVat = $totalCharges + $vatAmount;
            $currentPayable = $request->cash_collection - $totalWithVat;
            
            // Set calculated charges
            $parcel->vat                    = $vatPercent;
            $parcel->vat_amount             = $vatAmount;
            $parcel->delivery_charge        = $deliveryCharge;
            $parcel->cod_charge             = $codCharge;
            $parcel->cod_amount             = $codAmount;
            $parcel->total_delivery_amount  = $totalCharges;
            $parcel->current_payable        = $currentPayable;

            Log::info('About to save parcel', ['parcel_data' => $parcel->toArray()]);
            $parcel->save();
            Log::info('Parcel saved successfully', ['parcel_id' => $parcel->id]);

            return true;
        }
        catch (\Exception $e) {
            Log::error('Error updating parcel', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return false;
        }
    }

    public function delete($id,$merchant_id) {
        return Parcel::destroy($id);
    }


    public function parcelTrack($track_id){

        $parcel   = Parcel::where('tracking_id',$track_id)->with(['merchant'])->select('id','merchant_id','tracking_id','created_at')->first();
        $merchant = Merchant::find($parcel->merchant_id);
        $createdEvent = [
                'tracking_id'  => $parcel->tracking_id,
                'created_at'   => $parcel->created_at,
                'merchant_name'=>$merchant->user->name,
                'email'        => $merchant->user->email,
                'mobile'       => $merchant->user->mobile
        ];
        if($parcel):
            $data=[
                'parcel' => $createdEvent,
                'events'=>ParcelEvent::with(['deliveryMan','pickupman', 'transferDeliveryman', 'hub', 'user'])->where('parcel_id',$parcel->id)->orderBy('created_at','desc')->get()
            ];
            return $data;
        else:
            return false;
        endif;

    }


    public function subscribe($request){

        try {
            $exists  = Subscribe::where('email',$request->email)->first();
            if($exists):
                return 1;
            else:
                try {
                    Subscribe::create(['email'=>$request->email]);
                    return true;
                } catch (\Throwable $th) {
                    return false;
                }
            endif;
        } catch (\Throwable $th) {
            return false;
        }
    }

    public function filterExport($merchant_id,$request){

        return Parcel::where('merchant_id',$merchant_id)->orderByDesc('id')->where(function( $query ) use ( $request ) {

            if($request->parcel_date) {
                $date = explode('To', $request->parcel_date);
                if(is_array($date)) {
                    $from   = Carbon::parse(trim($date[0]))->startOfDay()->toDateTimeString();
                    $to     = Carbon::parse(trim($date[1]))->endOfDay()->toDateTimeString();
                    $query->whereBetween('created_at', [$from, $to]);
                }
            }

            if($request->parcel_status) {
                $query->where('status',$request->parcel_status);
            }
            if($request->parcel_customer) {
                $query->where('customer_name', 'like', '%' . $request->parcel_customer . '%');
            }
            if($request->parcel_customer_phone) {
                $query->where('customer_phone', 'like', '%' . $request->parcel_customer_phone . '%');
            }

        })->get();


    }

    public function parcelExport($request){
        try {
            if( $request->parcel_date !=="" || $request->parcel_status !=="" || $request->parcel_customer !=="" || $request->parcel_customer_phone !==""):
                $parcels  = $this->filterExport(Auth::user()->merchant->id,$request);
            else:
                $parcels = Parcel::where(['merchant_id'=>Auth::user()->merchant->id])->get();
            endif;

            return $parcels;
        } catch (\Throwable $th) {

            return collect([]);
        }
    }

    public function statusWiseParcelList($status){
        return Parcel::where('merchant_id',Auth::user()->merchant->id)->where('status',$status)->paginate(10);
    }

    // Hub-specific methods
    public function getHubParcels($hub_id) {
        return Parcel::where('hub_id', $hub_id)
                    ->with('merchant', 'merchantShop', 'deliveryCategory', 'packaging')
                    ->orderByDesc('id')
                    ->paginate(10);
    }

    public function filterHubParcels($hub_id, $request) {
        return Parcel::where('hub_id', $hub_id)
                    ->where(function($query) use ($request) {
                        if($request->tracking_id) {
                            $query->where('tracking_id', 'like', '%' . $request->tracking_id . '%');
                        }
                        if($request->status) {
                            $query->where('status', $request->status);
                        }
                        if($request->date_from) {
                            $query->whereDate('created_at', '>=', $request->date_from);
                        }
                        if($request->date_to) {
                            $query->whereDate('created_at', '<=', $request->date_to);
                        }
                        if($request->customer_name) {
                            $query->where('customer_name', 'like', '%' . $request->customer_name . '%');
                        }
                        if($request->customer_phone) {
                            $query->where('customer_phone', 'like', '%' . $request->customer_phone . '%');
                        }
                    })
                    ->with('merchant', 'merchantShop', 'deliveryCategory', 'packaging')
                    ->orderByDesc('id')
                    ->paginate(10);
    }

    public function getHubParcel($id, $hub_id) {
        return Parcel::where('id', $id)
                    ->where('hub_id', $hub_id)
                    ->with('merchant', 'merchant.user', 'merchantShop', 'deliveryCategory', 'packaging'/*, 'deliveryType'*/)
                    ->first();
    }

    public function getHubMerchants($hub_id) {
        return Merchant::where('hub_id', $hub_id)
                      ->where('status', Status::ACTIVE)
                      ->get();
    }
}
