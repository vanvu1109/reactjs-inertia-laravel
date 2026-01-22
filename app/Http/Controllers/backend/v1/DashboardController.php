<?php
namespace App\Http\Controllers\backend\v1;
use Inertia\Inertia;
use App\Http\Controllers\backend\BaseController;

class DashBoardController extends BaseController
    {

    public function __construct() {
        
    }
    public function index() {
        return Inertia::render('dashboard');
    }
}