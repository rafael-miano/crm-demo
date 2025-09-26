<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class AustralianAddressService
{
    private const NOMINATIM_BASE_URL = 'https://nominatim.openstreetmap.org';
    private const CACHE_DURATION = 3600; // 1 hour

    /**
     * Search for Australian addresses using OpenStreetMap Nominatim API
     */
    public function searchAddresses(string $query, int $limit = 10): array
    {
        if (empty(trim($query))) {
            return [];
        }

        $cacheKey = "au_addresses_" . md5($query . $limit);
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($query, $limit) {
            try {
                // Add a small delay to respect rate limits
                usleep(1000000); // 1 second delay
                $response = Http::timeout(10)
                    ->withHeaders([
                        'User-Agent' => 'Mini-CRM-Address-Search/1.0 (https://mini-crm.test; contact@example.com)',
                        'Referer' => 'https://mini-crm.test',
                    ])
                    ->get(self::NOMINATIM_BASE_URL . '/search', [
                        'q' => $query . ', Australia',
                        'format' => 'json',
                        'addressdetails' => 1,
                        'limit' => $limit,
                        'countrycodes' => 'au',
                        'extratags' => 1,
                    ]);

                if ($response->successful()) {
                    $addresses = $response->json();
                    return $this->formatAddresses($addresses);
                }
            } catch (\Exception $e) {
                \Log::error('Australian Address API Error: ' . $e->getMessage());
            }

            return [];
        });
    }

    /**
     * Format addresses from Nominatim API response
     */
    private function formatAddresses(array $addresses): array
    {
        $formatted = [];

        foreach ($addresses as $address) {
            $addressData = $address['address'] ?? [];
            
            // Extract address components
            $street = $this->getStreetAddress($addressData);
            $suburb = $addressData['suburb'] ?? $addressData['city'] ?? $addressData['town'] ?? '';
            $state = $this->getState($addressData);
            $postcode = $addressData['postcode'] ?? '';
            
            // Accept addresses that have either a street OR a suburb/city with state
            if (($street && $suburb && $state) || (!$street && $suburb && $state)) {
                if ($street) {
                    $fullAddress = $street . ', ' . $suburb . ', ' . $state . ' ' . $postcode;
                } else {
                    // For cities/towns without street numbers
                    $fullAddress = $suburb . ', ' . $state . ' ' . $postcode;
                }

                $formatted[] = [
                    'id' => $address['place_id'] ?? null,
                    'display_name' => $address['display_name'] ?? $fullAddress,
                    'street' => $street,
                    'suburb' => $suburb,
                    'state' => $state,
                    'postcode' => $postcode,
                    'full_address' => $fullAddress,
                ];
            }
        }

        return $formatted;
    }

    /**
     * Get street address from address components
     */
    private function getStreetAddress(array $addressData): string
    {
        $parts = [];
        
        if (!empty($addressData['house_number'])) {
            $parts[] = $addressData['house_number'];
        }
        
        if (!empty($addressData['road'])) {
            $parts[] = $addressData['road'];
        } elseif (!empty($addressData['street'])) {
            $parts[] = $addressData['street'];
        }
        
        return implode(' ', $parts);
    }

    /**
     * Get state from address components
     */
    private function getState(array $addressData): string
    {
        return $addressData['state'] ?? $addressData['region'] ?? '';
    }

    /**
     * Get address details by place ID
     */
    public function getAddressById(string $placeId): ?array
    {
        $cacheKey = "au_address_" . $placeId;
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($placeId) {
            try {
                $response = Http::timeout(10)
                    ->withHeaders([
                        'User-Agent' => 'Mini-CRM/1.0 (Contact: your-email@example.com)',
                    ])
                    ->get(self::NOMINATIM_BASE_URL . '/details', [
                        'place_id' => $placeId,
                        'format' => 'json',
                        'addressdetails' => 1,
                    ]);

                if ($response->successful()) {
                    $result = $response->json();
                    if (!empty($result)) {
                        $addressData = $result['address'] ?? [];

                        $street = $this->getStreetAddress($addressData);
                        $suburb = $addressData['suburb'] ?? $addressData['city'] ?? $addressData['town'] ?? '';
                        $state = $this->getState($addressData);
                        $postcode = $addressData['postcode'] ?? '';
                        
                        if ($street) {
                            $fullAddress = trim($street . ', ' . $suburb . ', ' . $state . ' ' . $postcode, ' ,');
                        } else {
                            // For cities/towns without street numbers
                            $fullAddress = trim($suburb . ', ' . $state . ' ' . $postcode, ' ,');
                        }
                        
                        return [
                            'id' => $placeId,
                            'display_name' => $result['display_name'] ?? $fullAddress,
                            'street' => $street,
                            'suburb' => $suburb,
                            'state' => $state,
                            'postcode' => $postcode,
                            'full_address' => $fullAddress,
                        ];
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Australian Address API Error: ' . $e->getMessage());
            }

            return null;
        });
    }
}
