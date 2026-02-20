<?php

namespace App\Http\Controllers\Api\V10;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pincode;
use App\Models\Pricing;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;

class DeliveryController extends Controller
{
    private const VOLUMETRIC_CONVERSION_FACTOR_CUBIC_CM_TO_KG = 4000;

    private const DELIVERY_TYPE_MAPPING = [
        'A' => ['min' => 'a_min', 'max' => 'a_max'],
        'B' => ['min' => 'b_min', 'max' => 'b_max'],
        'C' => ['min' => 'c_min', 'max' => 'c_max'],
        'D' => ['min' => 'd_min', 'max' => 'd_max'],
        'E' => ['min' => 'e_min', 'max' => 'e_max'],
    ];

    private function getPincodeInfo(int $pincode): ?array
    {
        $pincodeInfo = Pincode::where('pincode', $pincode)->first();
        if (!$pincodeInfo) {
            return null;
        }

        return [
            'pincode' => $pincode,
            'zone' => $pincodeInfo->zone,
            'circle_name' => $pincodeInfo->circle_name,
            'first_four_digits' => substr((string)$pincode, 0, 4),
        ];
    }

    private function determineDeliveryType(int $originPincode, int $destinationPincode): string
    {
        $originInfo = $this->getPincodeInfo($originPincode);
        $destinationInfo = $this->getPincodeInfo($destinationPincode);

        if (!$originInfo || !$destinationInfo) {
            abort(404, "Pincode information not found for origin: {$originPincode} or destination: {$destinationPincode}");
        }

        if ($originInfo['first_four_digits'] === $destinationInfo['first_four_digits']) {
            return 'A';
        }

        if ($originInfo['zone'] === 'Special' || $destinationInfo['zone'] === 'Special') {
            return 'E';
        }

        if ($originInfo['zone'] === 'Metro' && $destinationInfo['zone'] === 'Metro') {
            return 'C';
        }

        if ($originInfo['circle_name'] === $destinationInfo['circle_name']) {
            return 'B';
        }

        return 'D';
    }

    public function calculatePrice(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'origin_pincode' => 'required|integer',
            'destination_pincode' => 'required|integer',
            'weight_of_each_box' => 'required|numeric|gt:0',
            'no_of_boxes' => 'required|integer|gt:0',
            'length' => 'required|numeric|gt:0',
            'height' => 'required|numeric|gt:0',
            'width' => 'required|numeric|gt:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // Validate Pincodes
        $originInfo = $this->getPincodeInfo($data['origin_pincode']);
        if (!$originInfo) {
            return response()->json(['error' => "Origin Pincode '{$data['origin_pincode']}' not found in our records."], 404);
        }

        $destinationInfo = $this->getPincodeInfo($data['destination_pincode']);
        if (!$destinationInfo) {
            return response()->json(['error' => "Destination Pincode '{$data['destination_pincode']}' not found in our records."], 404);
        }

        // Determine Delivery Type
        $deliveryType = $this->determineDeliveryType($data['origin_pincode'], $data['destination_pincode']);

        // Calculate Weights
        $actualWeightPerBoxKg = $data['weight_of_each_box'];
        $volumetricWeightPerBoxCubicCm = $data['length'] * $data['height'] * $data['width'];
        $volumetricWeightPerBoxKg = round($volumetricWeightPerBoxCubicCm / self::VOLUMETRIC_CONVERSION_FACTOR_CUBIC_CM_TO_KG, 2);
        $chargeableWeightPerBoxKg = max($actualWeightPerBoxKg, $volumetricWeightPerBoxKg);

        // Get Price
        $categoryColumns = self::DELIVERY_TYPE_MAPPING[$deliveryType] ?? null;
        if (!$categoryColumns) {
            return response()->json(['error' => "Invalid delivery_type '{$deliveryType}'. Must be one of A, B, C, D, E."], 400);
        }

        $priceRow = Pricing::where('weight', '>=', $chargeableWeightPerBoxKg)
            ->orderBy('weight')
            ->first();

        if (!$priceRow) {
            $maxWeight = Pricing::max('weight');
            return response()->json([
                'error' => "Chargeable weight per box '{$chargeableWeightPerBoxKg}' KG is too high. Max supported weight is {$maxWeight} KG."
            ], 400);
        }

        $pricePerSingleBoxMin = $priceRow->{$categoryColumns['min']};
        $pricePerSingleBoxMax = $priceRow->{$categoryColumns['max']};

        // Calculate Totals
        $totalShippingCostMin = $pricePerSingleBoxMin * $data['no_of_boxes'];
        $totalShippingCostMax = $pricePerSingleBoxMax * $data['no_of_boxes'];
        $totalVolumetricWeightCubicCm = $volumetricWeightPerBoxCubicCm * $data['no_of_boxes'];
        $totalChargeableWeightKg = $chargeableWeightPerBoxKg * $data['no_of_boxes'];

        return response()->json([
            'total_shipping_cost_max' => $totalShippingCostMax,
            'total_shipping_cost_min' => $totalShippingCostMin,
            'volumetric_weight_cubic_cm' => $totalVolumetricWeightCubicCm,
            'chargeable_weight_kg' => $totalChargeableWeightKg,
            'delivery_type' => $deliveryType,
            'origin_zone' => $originInfo['zone'],
            'destination_zone' => $destinationInfo['zone'],
            'origin_circle' => $originInfo['circle_name'],
            'destination_circle' => $destinationInfo['circle_name'],
        ]);
    }

    public function getPincodeInformation(int $pincode): JsonResponse
    {
        $info = $this->getPincodeInfo($pincode);
        if (!$info) {
            return response()->json(['error' => "Pincode '{$pincode}' not found in our records."], 404);
        }

        return response()->json($info);
    }

    public function getDeliveryType(int $originPincode, int $destinationPincode): JsonResponse
    {
        try {
            $deliveryType = $this->determineDeliveryType($originPincode, $destinationPincode);
            $originInfo = $this->getPincodeInfo($originPincode);
            $destinationInfo = $this->getPincodeInfo($destinationPincode);

            return response()->json([
                'origin_pincode' => $originPincode,
                'destination_pincode' => $destinationPincode,
                'delivery_type' => $deliveryType,
                'origin_zone' => $originInfo['zone'],
                'destination_zone' => $destinationInfo['zone'],
                'origin_circle' => $originInfo['circle_name'],
                'destination_circle' => $destinationInfo['circle_name'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => "Error determining delivery type: {$e->getMessage()}"], 500);
        }
    }

  
}
