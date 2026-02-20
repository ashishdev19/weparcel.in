<?php

namespace App\Http\Controllers\Backend\HubPanel;

use App\Enums\ParcelPaymentMethod;
use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Imports\ParcelImport;
use App\Models\Backend\DeliveryCharge;
use App\Models\Backend\Merchant;
use App\Models\Backend\MerchantDeliveryCharge;
use App\Models\MerchantShops;
use App\Repositories\Merchant\MerchantInterface;
use App\Repositories\MerchantPanel\MerchantParcel\MerchantParcelInterface;
use App\Repositories\MerchantPanel\Shops\ShopsInterface;
use Illuminate\Http\Request;
use App\Http\Requests\HubPanel\Parcel\StoreRequest;
use App\Http\Requests\HubPanel\Parcel\UpdateRequest;
use App\Models\Backend\DeliveryMan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Enums\ParcelStatus;
use App\Exports\MerchantParcelExport;
use App\Http\Resources\MerchantParcelExportResource;
use App\Models\Backend\ParcelEvent;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class HubParcelController extends Controller
{
    protected $merchant;
    protected $repo;
    protected $shop;

    public function __construct(MerchantParcelInterface $repo, MerchantInterface $merchant, ShopsInterface $shop)
    {
        $this->merchant = $merchant;
        $this->repo = $repo;
        $this->shop = $shop;
    }

    public function index(Request $request)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        // Get parcels for this hub
        $parcels = $this->repo->getHubParcels($hub_id);
        return view('backend.hub_panel.parcelhub.index', compact('parcels', 'request'));
    }

    public function filter(Request $request)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        if ($this->repo->filterHubParcels($hub_id, $request)) {
            $parcels = $this->repo->filterHubParcels($hub_id, $request);
            return view('backend.hub_panel.parcelhub.index', compact('parcels', 'request'));
        } else {
            return redirect()->back();
        }
    }

    public function create()
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $hub = \App\Models\Backend\Hub::find($hub_id);
        // Get merchants associated with this hub
        $merchants = $this->repo->getHubMerchants($hub_id);
        $deliveryCategories = $this->repo->deliveryCategories();
        $deliveryCharges = $this->repo->deliveryCharges();
        $packagings = $this->repo->packaging();
        $shops = [];
        $hubShop = (object)[
            'id' => '',
            'contact_no' => '',
            'address' => '',
            'merchant_lat' => '',
            'merchant_long' => ''
        ];
        // $deliveryTypes = $this->repo->deliveryTypes();
        return view('backend.hub_panel.parcelhub.create', compact('merchants', 'deliveryCategories', 'deliveryCharges', 'packagings', 'shops', 'hubShop', 'hub'/*, 'deliveryTypes'*/));
    }

    public function store(StoreRequest $request)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        // Validate that the merchant belongs to this hub
        $merchant = Merchant::find($request->merchant_id);
        if (!$merchant || $merchant->user->hub_id != $hub_id) {
            Toastr::error('Invalid merchant selected.', 'Error');
            return redirect()->back();
        }
        if ($request->parcel_payment_method == ParcelPaymentMethod::PREPAID) {
            $chargeDetails = json_decode($request->chargeDetails);
            if ($chargeDetails->totalDeliveryChargeAmount > $merchant->wallet_balance) {
                Toastr::error('This merchant has a low balance. Please recharge', 'Error');
                return redirect()->back();
            }
        }
        if ($this->repo->store($request, $merchant->id)) {
            Toastr::success(__('parcel.added_msg'), __('message.success'));
            return redirect()->route('hub-panel.parcel.index');
        } else {
            Toastr::error(__('parcel.error_msg'), __('message.error'));
            return redirect()->back();
        }
    }

    public function details($id)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcel = $this->repo->getHubParcel($id, $hub_id);
        if (!$parcel) {
            Toastr::error('Parcel not found.', 'Error');
            return redirect()->route('hub-panel.parcel.index');
        }
        $parcelevents = ParcelEvent::where('parcel_id', $id)->orderBy('created_at', 'desc')->get();
        return view('backend.hub_panel.parcel.details', compact('parcel', 'parcelevents'));
    }

    public function logs($id)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcel = $this->repo->getHubParcel($id, $hub_id);
        if (!$parcel) {
            Toastr::error('Parcel not found.', 'Error');
            return redirect()->route('hub-panel.parcel.index');
        }
        $parcelevents = $this->repo->parcelEvents($id);
        return view('backend.hub_panel.parcel.logs', compact('parcel', 'parcelevents'));
    }

    public function edit($id)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcel = $this->repo->getHubParcel($id, $hub_id);
        if (!$parcel) {
            Toastr::error('Parcel not found.', 'Error');
            return redirect()->route('hub-panel.parcel.index');
        }
        if ($parcel->status == ParcelStatus::PENDING) {
            $merchant = $this->merchant->get($parcel->merchant_id);
            $shops = $this->shop->all($parcel->merchant_id);
            $deliveryCharges = DeliveryCharge::where('category_id', $parcel->category_id)->get();
            $deliveryCategories = $this->repo->deliveryCategories();
            $deliveryCategoryCharges = $this->repo->deliveryCharges();
            $packagings = $this->repo->packaging();
            // $deliveryTypes = $this->repo->deliveryTypes();
            return view('backend.hub_panel.parcel.edit', compact('parcel', 'merchant', 'shops', 'deliveryCategories', 'deliveryCategoryCharges', 'deliveryCharges', 'packagings'/*, 'deliveryTypes'*/));
        } else {
            Toastr::error(__('parcel.edit_error_message'), __('message.error'));
            return redirect()->route('hub-panel.parcel.index');
        }
    }

    public function update(UpdateRequest $request, $id)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcel = $this->repo->getHubParcel($id, $hub_id);
        if (!$parcel) {
            Toastr::error('Parcel not found.', 'Error');
            return redirect()->route('hub-panel.parcel.index');
        }
        if ($this->repo->update($id, $request, $parcel->merchant_id)) {
            Toastr::success(__('parcel.update_msg'), __('message.success'));
            return redirect()->route('hub-panel.parcel.index');
        } else {
            Toastr::error(__('parcel.error_msg'), __('message.error'));
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcel = $this->repo->getHubParcel($id, $hub_id);
        if (!$parcel) {
            Toastr::error('Parcel not found.', 'Error');
            return redirect()->route('hub-panel.parcel.index');
        }
        if ($parcel->status == ParcelStatus::PENDING) {
            $this->repo->delete($id, $parcel->merchant_id);
            Toastr::success(__('parcel.delete_msg'), __('message.success'));
            return back();
        } else {
            Toastr::error(__('parcel.delete_error_message'), __('message.error'));
            return redirect()->route('hub-panel.parcel.index');
        }
    }

    public function statusUpdate($id, $status_id)
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcel = $this->repo->getHubParcel($id, $hub_id);
        if (!$parcel) {
            Toastr::error('Parcel not found.', 'Error');
            return redirect()->route('hub-panel.parcel.index');
        }
        $this->repo->statusUpdate($id, $status_id);
        Toastr::success(__('parcel.update_msg'), __('message.success'));
        return redirect()->route('hub-panel.parcel.index');
    }

    public function parcelImportExport()
    {
        $deliveryCategories = $this->repo->deliveryCategories();
        return view('backend.hub_panel.parcelhub.import', compact('deliveryCategories'));
    }

    public function parcelImport(Request $request)
    {
        $request->validate([
            'file' => 'required',
        ]);
        try {
            $import = new ParcelImport();
            $import->import($request->file('file'));
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $importErrors = [];
            foreach ($failures as $failure) {
                $failure->row();
                $failure->attribute();
                $failure->errors();
                $failure->values();
                $importErrors[$failure->row()][] = $failure->errors()[0];
            }
            return back()->with('importErrors', $importErrors);
        }
        Toastr::success(__('parcel.added_msg'), __('message.success'));
        return redirect()->route('hub-panel.parcel.index');
    }

    public function parcelExport()
    {
        $userID = Auth::user()->id;
        $hub_id = Auth::user()->hub_id;
        $parcels = $this->repo->getHubParcels($hub_id);
        return Excel::download(new MerchantParcelExport($parcels), 'hub-parcels-' . date('Y-m-d') . '.xlsx');
    }

    public function getMerchant(Request $request)
    {
        $hub_id = Auth::user()->hub_id;
        $merchants = $this->repo->getHubMerchants($hub_id);
        return response()->json($merchants);
    }

    public function merchantShops(Request $request)
    {
        $merchant_id = $request->merchant_id;
        $shops = $this->shop->all($merchant_id);
        return response()->json($shops);
    }

    public function deliveryWeight(Request $request)
    {
        $category_id = $request->category_id;
        $deliveryCharges = DeliveryCharge::where('category_id', $category_id)->get();
        return response()->json($deliveryCharges);
    }

    public function deliveryCharge(Request $request)
    {
        $category_id = $request->category_id;
        $weight = $request->weight;
        $deliveryCharge = DeliveryCharge::where('category_id', $category_id)
            ->where('min_weight', '<=', $weight)
            ->where('max_weight', '>=', $weight)
            ->first();
        return response()->json($deliveryCharge);
    }
} 