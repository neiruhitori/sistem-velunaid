<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GameCheckController extends Controller
{
    /**
     * Check account details based on game and input data
     */
    public function checkAccount(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'account_data' => 'required|array',
        ]);

        $game = Game::with('gameMaster')->findOrFail($validated['game_id']);
        $apiUrl = $game->gameMaster->api_check_url;
        
        // Jika game tidak punya API check URL
        if (!$apiUrl) {
            return response()->json([
                'success' => false,
                'message' => 'Fitur pengecekan akun tidak tersedia untuk game ini.'
            ], 400);
        }

        try {
            // Parse API config (JSON)
            $apiConfig = json_decode($game->gameMaster->api_config, true) ?? [];
            
            // Prepare request data based on transaction type
            $requestData = $this->prepareRequestData(
                $game->gameMaster->transaction_type, 
                $validated['account_data'],
                $apiConfig
            );

            // Call external API
            $response = Http::timeout(10)
                ->withHeaders($apiConfig['headers'] ?? [])
                ->post($apiUrl, $requestData);

            if ($response->successful()) {
                $data = $response->json();
                
                // Parse response based on API config
                $accountInfo = $this->parseApiResponse($data, $apiConfig);
                
                return response()->json([
                    'success' => true,
                    'data' => $accountInfo
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Akun tidak ditemukan atau data tidak valid.'
            ], 404);

        } catch (\Exception $e) {
            Log::error('Game Check API Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengecek akun. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Prepare request data for API call
     */
    private function prepareRequestData($transactionType, $accountData, $apiConfig)
    {
        // Map transaction type to API parameters
        $mapping = $apiConfig['request_mapping'] ?? [];
        
        $requestData = [];
        foreach ($mapping as $apiParam => $inputField) {
            if (isset($accountData[$inputField])) {
                $requestData[$apiParam] = $accountData[$inputField];
            }
        }

        // Add any static parameters from config
        if (isset($apiConfig['static_params'])) {
            $requestData = array_merge($requestData, $apiConfig['static_params']);
        }

        return $requestData;
    }

    /**
     * Parse API response to standard format
     */
    private function parseApiResponse($data, $apiConfig)
    {
        $mapping = $apiConfig['response_mapping'] ?? [];
        
        $accountInfo = [];
        foreach ($mapping as $ourField => $apiField) {
            // Support nested fields with dot notation
            $value = data_get($data, $apiField);
            if ($value !== null) {
                $accountInfo[$ourField] = $value;
            }
        }

        return $accountInfo;
    }
}
