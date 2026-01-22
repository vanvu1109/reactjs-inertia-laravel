<?php
namespace App\Http\Controllers\backend\v1\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Inertia\Inertia;
use App\Http\Requests\User\UserCatalogue\StoreRequest;
use App\Http\Requests\User\UserCatalogue\UpdateRequest;
use App\Services\Interfaces\User\UserCatalogueServiceInterface as UserCatalogueService;
use App\Http\Controllers\backend\BaseController;
use App\Http\Resources\User\UserCatalogueResource;
use Illuminate\Http\Request;
class UserCatalogueController extends BaseController
{
    protected $service;
    public function __construct(UserCatalogueService $service){
        $this->service = $service;
    }

    public function index(Request $request): Response{
        $response = $this->service->paginate($request);
        return Inertia::render('user/user_catalogue/index');
    }

    public function create(): Response{
        return Inertia::render('user/user_catalogue/save');
    }

    public function edit($id): Response{
        $record = new UserCatalogueResource($this->service->findById($id)); 
        return Inertia::render('user/user_catalogue/save', compact('record'));
    }

    public function store(StoreRequest $request): RedirectResponse{
        $response =$this->service->save($request);
        return $this->handleAction($request, $response, redirectRoute: 'user_catalogue.index');
    }
    public function update(UpdateRequest $request, $id): RedirectResponse{
        $response =$this->service->save($request, $id);
        return $this->handleAction($request, $response, redirectRoute: 'user_catalogue.index', editRoute: 'user_catalogue.edit');
    }

}