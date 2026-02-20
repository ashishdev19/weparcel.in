<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Repositories\DeliveryCharge\DeliveryChargeInterface;
use App\Repositories\FrontWeb\Blogs\BlogsInterface;
use App\Repositories\FrontWeb\Faq\FaqInterface;
use App\Repositories\FrontWeb\Pages\PagesInterface;
use App\Repositories\FrontWeb\Partner\PartnerInterface;
use App\Repositories\FrontWeb\Service\ServiceInterface;
use App\Repositories\FrontWeb\WhyCourier\WhyCourierInterface;
use App\Repositories\MerchantPanel\MerchantParcel\MerchantParcelInterface;
use App\Repositories\Parcel\ParcelInterface;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
class FrontendController extends Controller
{
    protected $serviceRepo,$whycourierRepo,$deliveryChargeRepo,$partnerRepo,$parcelRepo,$pageRepo,$faqRepo,$MerchantParcelRepo,$blogRepo;
    public function __construct(
        ServiceInterface        $serviceRepo,
        WhyCourierInterface     $whycourierRepo,
        DeliveryChargeInterface $deliveryChargeRepo,
        PartnerInterface        $partnerRepo,
        ParcelInterface         $parcelRepo,
        PagesInterface          $pageRepo,
        FaqInterface            $faqRepo,
        MerchantParcelInterface $MerchantParcelRepo,
        BlogsInterface          $blogRepo
        )
    {
        $this->serviceRepo        = $serviceRepo;
        $this->whycourierRepo     = $whycourierRepo;
        $this->deliveryChargeRepo = $deliveryChargeRepo;
        $this->partnerRepo        = $partnerRepo;
        $this->parcelRepo         = $parcelRepo;
        $this->pageRepo           = $pageRepo;
        $this->faqRepo            = $faqRepo;
        $this->MerchantParcelRepo = $MerchantParcelRepo;
        $this->blogRepo           = $blogRepo;
    }
    public function index(){ 
 

        $data = [];
        $data['services']     = $this->serviceRepo->getAll(); 
        $data['whycouriers']  = $this->whycourierRepo->getAll();
        $data['pricing']      = $this->deliveryChargeRepo->getAllCharge(); 
        $data['partners']     = $this->partnerRepo->getAll(); 
        $data['blogs']        = $this->blogRepo->getActive(3); 
        
        return view('frontend.home',$data);
    }

    public function tracking(Request $request){  
        $parcel = $this->parcelRepo->parcelTracking($request);
        $parcelType = 'merchant';
        if (!$parcel && $request->tracking_id) {
            $parcel = \App\Models\Parcelhub::where('tracking_id', $request->tracking_id)->first();
            $parcelType = $parcel ? 'hub' : null;
        }
        $parcelevents = $parcel && $parcelType === 'merchant'
            ? $this->parcelRepo->parcelEvents($parcel->id)
            : [];
        return view('frontend.pages.tracking', compact('parcelevents', 'parcel', 'parcelType', 'request'));
    }

    public function aboutUs(){
        $page = $this->pageRepo->get('about_us');
        if(!$page):
            Toastr::error(__('parcel.error_msg'),__('message.error'));
            return redirect()->back();
        endif;
        return view('frontend.pages.page',compact('page'));
    }
    public function privacyPolicy(){
        $page = $this->pageRepo->get('privacy_policy');
        if(!$page):
            Toastr::error(__('parcel.error_msg'),__('message.error'));
            return redirect()->back();
        endif;
        return view('frontend.pages.page',compact('page'));
    }
 
    public function termsOfCondition(){
        $page = $this->pageRepo->get('terms_conditions');
        if(!$page):
            Toastr::error(__('parcel.error_msg'),__('message.error'));
            return redirect()->back();
        endif;
        return view('frontend.pages.page',compact('page'));
    }
    public function faq(){
        $page = $this->pageRepo->get('faq');
        $faqs = $this->faqRepo->getActive();
        if(!$page):
            Toastr::error(__('parcel.error_msg'),__('message.error'));
            return redirect()->back();
        endif;
        return view('frontend.pages.faq',compact('page','faqs'));
    }

    public function subscribe(Request $request){
        try { 
            $validator  = Validator::make($request->all(),[
                'email'=>['required','email']
            ]);
            if($validator->fails()):
                Toastr::error(__('parcel.error_msg'),__('message.error'));  
                return redirect()->back()->withInput($request->all())->withErrors($validator->errors());
            endif;
            if($this->MerchantParcelRepo->subscribe($request) === true):
                Toastr::success(__('levels.successfully_subscribed'),__('message.success')); 
                return redirect()->back();
            elseif($this->MerchantParcelRepo->subscribe($request) == 1):
                Toastr::error(__('levels.already_subscribed'),__('message.error'));  
                return redirect()->back()->withInput($request->all());
            endif;
         } catch (\Throwable $th) { 
            Toastr::error(__('parcel.error_msg'),__('message.error'));  
            return redirect()->back()->withInput($request->all());
         }
    }


public function calculateRate(Request $request)
{
    // Validate input
    $request->validate([
        'pickup_pincode' => 'required|digits:6',
        'destination_pincode' => 'required|digits:6',
        'no_of_boxes' => 'required|integer|min:1',
        'length' => 'required|numeric|min:1',
        'height' => 'required|numeric|min:1',
        'width' => 'required|numeric|min:1',
        'box_weight' => 'required|numeric|min:0.01',
        'invoice_value' => 'required|numeric|min:1',
        'payment_mode' => 'required|in:1,2,3',
    ]);

    try {
        // Calculate shipping rate based on the input parameters
        $noOfBoxes = $request->no_of_boxes;
        $length = $request->length;
        $height = $request->height;
        $width = $request->width;
        $boxWeight = $request->box_weight;
        $invoiceValue = $request->invoice_value;
        $paymentMode = $request->payment_mode;

        // Calculate volumetric weight (L x H x W) / 5000
        $volumetricWeight = ($length * $height * $width) / 5000;
        $totalVolumetricWeight = $volumetricWeight * $noOfBoxes;
        
        // Calculate actual weight
        $totalActualWeight = $boxWeight * $noOfBoxes;
        
        // Chargeable weight is the higher of volumetric and actual weight
        $chargeableWeight = max($totalVolumetricWeight, $totalActualWeight);
        
        // Calculate distance (simplified - in real implementation, use distance API)
        $distance = $this->calculateDistance($request->pickup_pincode, $request->destination_pincode);
        
        // Base rate calculation
        $baseRate = 50; // Base rate for first 5 kg
        $additionalRate = 0;
        
        if ($chargeableWeight > 5) {
            $additionalWeight = $chargeableWeight - 5;
            $additionalRate = $additionalWeight * 10; // ₹10 per kg after 5 kg
        }
        
        // Distance factor
        $distanceRate = $distance * 0.5; // ₹0.5 per km
        
        // Payment mode factor
        $paymentFactor = 1.0;
        if ($paymentMode == 1) { // COD
            $paymentFactor = 1.1; // 10% extra for COD
        } elseif ($paymentMode == 3) { // To-pay
            $paymentFactor = 1.05; // 5% extra for to-pay
        }
        
        // Calculate total rate
        $totalRate = ($baseRate + $additionalRate + $distanceRate) * $paymentFactor;
        
        // Add GST (18%)
        $gst = $totalRate * 0.18;
        $finalRate = $totalRate + $gst;
        
        return response()->json([
            'rate' => number_format($finalRate, 2),
            'distance' => $distance,
            'volumetric_weight' => number_format($totalVolumetricWeight, 2),
            'chargeable_weight' => number_format($chargeableWeight, 2)
        ]);
        
    } catch (\Exception $e) {
        return response()->json(['error' => 'Error calculating rate: ' . $e->getMessage()], 500);
    }
}

private function calculateDistance($pickupPincode, $destinationPincode)
{
    // This is a simplified distance calculation
    // In a real implementation, you would use a distance API or database lookup
    
    // For demo purposes, return a random distance between 50-500 km
    // based on pincode difference
    $pincodeDiff = abs($pickupPincode - $destinationPincode);
    $distance = 50 + ($pincodeDiff % 450); // Between 50-500 km
    
    return $distance;
}

    public function calculate()
    {
        return view('frontend.pages.calculate');
    }

    public function contactSendPage(){
        $page = $this->pageRepo->get('contact'); 
        if(!$page):
            Toastr::error(__('parcel.error_msg'),__('message.error'));
            return redirect()->back();
        endif;
        return view('frontend.pages.contact',compact('page'));
    }

    public function contactMessageSend(Request $request){
        try { 
            $validator    =  Validator::make($request->all(),[
                'name'    => ['required'],
                'email'   => ['required','email'],
                'subject' => ['required'],
                'message' => ['required','min:10']
            ]);
            if($validator->fails()):
                Toastr::error(__('parcel.error_msg'),__('message.error'));  
                return redirect()->back()->withInput($request->all())->withErrors($validator->errors());
            endif;
            Mail::send(new ContactMail($request->all()));
            Toastr::success(__('levels.message_sended_successfully'),__('message.success')); 
            return redirect()->back(); 
        } catch (\Throwable $th) { 
            Toastr::error(__('parcel.error_msg'),__('message.error'));  
            return redirect()->back()->withInput($request->all());
        }
    }

    public function blogs(){ 
        $blogs         = $this->blogRepo->getActive(); 
        return view('frontend.pages.blogs_page',compact('blogs'));
    }
    public function blogDetails($id){
        $this->blogRepo->viewcount($id);
        $blog         = $this->blogRepo->getFind($id);
        $latest_blogs = $this->blogRepo->getLatestBlogs();
        return view('frontend.pages.blog_details',compact('blog','latest_blogs'));
    }

    public function serviceDetails($id){
        $service         = $this->serviceRepo->getFind($id);
        $latest_services = $this->serviceRepo->latest_services(); 
        return view('frontend.pages.service_details',compact('service','latest_services'));
    }
}
