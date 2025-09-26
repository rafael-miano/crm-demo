<?php

namespace App\Http\Controllers;

use App\Services\AustralianAddressService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AustralianAddressController extends Controller
{
    public function __construct(
        private AustralianAddressService $addressService
    ) {}

    /**
     * Search for Australian addresses
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        $limit = (int) $request->get('limit', 10);

        if (empty(trim($query))) {
            return response()->json([]);
        }

        $addresses = $this->addressService->searchAddresses($query, $limit);

        return response()->json($addresses);
    }

    /**
     * Get address details by place ID
     */
    public function getById(Request $request): JsonResponse
    {
        $placeId = $request->get('place_id');

        if (empty($placeId)) {
            return response()->json(['error' => 'Place ID is required'], 400);
        }

        $address = $this->addressService->getAddressById($placeId);

        if (!$address) {
            return response()->json(['error' => 'Address not found'], 404);
        }

        return response()->json($address);
    }
}
