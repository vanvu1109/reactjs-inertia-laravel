<?php
namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

class BaseRepo {
    protected $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function getFillable():array {
        return $this->model->getFillable();
    }

    public function getRelationable():array {
        return $this->model->getRelationable();
    }


    public function create(array $payload = []): Model{
        return $this->model->create($payload)->fresh();
    }

    public function update(int $id, array $payload = []) {
        $model = $this->findById($id);
        $model->fill($payload);
        $model->update($payload);
        return $model;

    }

    public function findById($id, array $with = [], $columns = ['*']) {
        return $this->model->select($columns)->with($with)->findOrFail($id);
    }

    public function pagination(array $specs = []){
        return $this->model
            ->simpleFilter($specs['filter']['simple'] ?? [] )
            ->keywordFilter($specs['filter']['keyword'] ?? [] )
            ->complexFilter($specs['complexFilter'] ?? [] )
            ->dateFilter($specs['dateFilter'] ?? [] )
            ->when(
            $specs['all'],
            fn($q) => $q->get(),
            fn($q) => $q->paginate($specs['perpage'])
        );
    }

}
