<?php
namespace App\Http\Controllers\backend;
use App\Http\Controllers\Controller;
use App\Enums\CommonEnums;
use Illuminate\Container\Attributes\DB;
use Illuminate\Support\Facades\Lang;

class BaseController extends Controller
{
    
    protected $service;
    public function __construct($service){
        $this->service = $service;
    }

    public function handleAction($request, $response, string $redirectRoute = '', ?string $editRoute = ''){
        if($response){
            if($request->input(CommonEnums::SAVE_AND_REDIRECT) && $request->input(CommonEnums::SAVE_AND_REDIRECT) === CommonEnums::REDIRECT){
            return to_Route($redirectRoute);
        }   
        if(!empty($editRoute)){
            return to_Route($editRoute,  $response->id )->with('success',Lang::get('messages.save_success'));
        }
        return redirect()->back();
        }
        return redirect()->back()->withErrors('error', Lang::get('messages.save_failed'));
    }
    
}