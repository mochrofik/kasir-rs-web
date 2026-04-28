<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class RSApiService
{
    protected $baseUrl;
    protected $email;
    protected $password;

    public function __construct()
    {
        $this->baseUrl = "https://recruitment.rsdeltasurya.com/api/v1";
        $this->email  = config('services.rs_api.email');
        $this->password  = config('services.rs_api.password');
    }


    public function getToken()
    {
       $cacheKey = 'rs_api_token';

    
        $token = Redis::get($cacheKey);

        if ($token) {
            if ($token === '"null"' || $token === 'null') {
                Redis::del($cacheKey);
            } else {
                return $token;
            }
        }

        $response = Http::post("{$this->baseUrl}/auth", [
        'email' => $this->email,
        'password' => $this->password
    ]);

    Log::info("get auth ". json_encode($response, true));
    if ($response->successful()) {
        $newToken = $response->json('access_token') ?? $response->json('token');

        if ($newToken) {
            Redis::setex($cacheKey, 86400, $newToken);
            return $newToken;
        }
    }

    Log::error('Gagal Autentikasi API Delta Surya: ' . $response->body());
    return null;
        
    } 
    
    private function request(){
        $token = $this->getToken();
        Log::info("get auth token ". json_encode($token));

        return Http::withToken($token)
            ->withHeaders(['Accept' => 'application/json']);
        
    } 

    public function getInsurance(){

        $cacheKey = 'rs_api_insurance';

        $cachedData = Redis::get($cacheKey);

        if ($cachedData) {
            if ($cachedData === '"null"' || $cachedData === 'null') {
                Redis::del($cacheKey);
            } else {
                Log::info("Get Insurance: Cache Hit". json_encode($cachedData, true));
                return json_decode($cachedData, true);
            }
        }

        $response = $this->request()->get("{$this->baseUrl}/insurances");

        Log::info("Get Insurance Response: ". json_encode($response));
        Log::info("Get Insurance Response Status: ". $response->status());
        if($response->successful()){
            $result = $response->json('insurances');

            Log::info("Get Insurance: ". json_encode($result));
            
            if (!is_null($result)) {
                Redis::setex($cacheKey, 3600, json_encode($result));
            }
            
            return $result;
        }

        return null;
    }
    public function getProcedures(){

        $cacheKey = 'rs_api_procedures';

        $cachedData = Redis::get($cacheKey);

        if ($cachedData) {
            if ($cachedData === '"null"' || $cachedData === 'null') {
                Redis::del($cacheKey);
            } else {
                Log::info("Get procedures: Cache Hit". json_encode($cachedData, true));
                return json_decode($cachedData, true);
            }
        }

        $response = $this->request()->get("{$this->baseUrl}/procedures");

        Log::info("Get procedures Response: ". json_encode($response));
        Log::info("Get procedures Response Status: ". $response->status());
        if($response->successful()){
            $result = $response->json('procedures');

            Log::info("Get procedures: ". json_encode($result));
            
            if (!is_null($result)) {
                Redis::setex($cacheKey, 3600, json_encode($result));
            }
            
            return $result;
        }

        return null;
    }
    public function getProceduresPrice($procedure_id){

        $cacheKey = 'rs_api_procedures_price_'.$procedure_id;

        $cachedData = Redis::get($cacheKey);

        if ($cachedData) {
            if ($cachedData === '"null"' || $cachedData === 'null') {
                Redis::del($cacheKey);
            } else {
                Log::info("Get procedures_price: Cache Hit". json_encode($cachedData, true));
                return json_decode($cachedData, true);
            }
        }

        $response = $this->request()->get("{$this->baseUrl}/procedures/".$procedure_id."/prices");

        Log::info("Get procedures_price Response: ". json_encode($response));
        Log::info("Get procedures_price Response Status: ". $response->status());
        if($response->successful()){
            $result = $response->json('prices');

            Log::info("Get procedures_price: ". json_encode($result));
            
            if (!is_null($result)) {
                Redis::setex($cacheKey, 3600, json_encode($result));
            }
            
            return $result;
        }

        return null;
    }
}