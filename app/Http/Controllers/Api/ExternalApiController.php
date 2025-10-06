<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ExternalApiController extends Controller {
    public function meals(){
        $res = Http::get('https://www.themealdb.com/api/json/v1/1/search.php?s=');
        return $res->json();
    }
}
