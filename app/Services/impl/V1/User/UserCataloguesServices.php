<?php
namespace App\Services\impl\V1\User;
use App\Services\Interfaces\User\UserCatalogueServiceInterface;
use App\Services\impl\V1\BaseServices;
use App\Repositories\User\UserCatalogueRepo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
class UserCataloguesServices extends BaseServices implements UserCatalogueServiceInterface {
    protected $repository;
    protected $with = ['users', 'creators'];


    protected $perpage = 20;
    protected $simpleFilter = ['publish'];
    protected $searchFields = ['name', 'canonical', 'description'];
    // protected $isMultipleLanguage = true;
    protected $complexFilter = ['id'];
    protected $dateFilter = ['created_at', 'updated_at'];

    public function __construct(UserCatalogueRepo $repository) {
        $this->repository = $repository;
        parent::__construct($repository);
    }

    protected function prepareModelData():static {
        $fillable = $this->repository->getFillable();
        $this->modelData = $this->request->only($fillable);
        $this->modelData['canonical'] = Str::slug($this->modelData['canonical']);
        $this->modelData['user_id'] = Auth::user()->id;
        return $this;
    }
  
}