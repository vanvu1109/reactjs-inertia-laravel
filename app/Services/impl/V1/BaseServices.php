<?php
namespace App\Services\impl\V1;
use App\Services\Interfaces\BaseServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Trait\HasTransaction;
use App\Trait\HasSpecsBuilder;
abstract class BaseServices implements BaseServiceInterface{
    use HasTransaction, HasSpecsBuilder;
    protected $repository;
    protected $request;
    protected $modelData;
    protected $model;
    protected $result;
    protected $with = [];


    protected $perpage = 20;
    protected $simpleFilter = ['publish'];
    protected $searchFields = ['name'];
    protected $isMultipleLanguage = false;
    protected $complexFilter = ['id'];
    protected $datefilter = ['created_at', 'updated_at'];



    public function __construct($repository){
        $this->repository = $repository;
    }

    protected function setRequest(Request $request):static{
        $this->request = $request;
        return $this;
    }

    public function save(Request $request, ?int $id = null){
        try{
            return $this->beginTransaction()
            ->setRequest($request)
            ->prepareModelData()
            ->beforeSave()
            ->saveModel($id)
            ->withRelation()
            ->afterSave()
            ->commit()
            ->getResult();
        }catch(\Throwable $th){
            DB::rollback();
            throw $th;
        }
    }
    
    protected abstract function prepareModelData():static;

    private function saveModel(?int $id = null): static{
    if ($id === null) {
        $this->model = $this->repository->create($this->modelData);
    } else {
        $this->model = $this->repository->update($id, $this->modelData);
    }

    $this->result = $this->model;
    return $this;
    }


    private function getResult(){
        return $this->result;
    }

    public function findById(int $id){
        $this->model = $this->repository->findById($id, $this->with);
        $this->result = $this->model;
        return $this-> getResult();
    }

    public function paginate(Request $request){
        $this->setRequest($request);
        $this->result = $this->repository->pagination($this->hasSpecifications($request));
        // dd($this->hasSpecifications());
        // dd($this->result);
        return $this->getResult();
    }
}