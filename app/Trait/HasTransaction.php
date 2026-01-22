<?php
namespace App\Trait;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
trait HasTransaction
{
    public function beginTransaction():static
    {
       DB::beginTransaction();
       return $this;
    }
    public function commit():static
    {
       DB::commit();
       return $this;
    }
    public function rollBack():void
    {
       DB::rollBack();
    }

    public function beforeSave():static
    {
        return $this;
    }

    public function afterSave():static
    {
        return $this;
    }

    protected function withRelation():static
    {
        $relationable = $this->repository->getRelationable() ??  [];        foreach ($relationable as $relation) {
            if($this->request->has($relation)){
                $this->model->$relation()->sync($this->request->get($relation));
            }
        }
        return $this;
    }
}