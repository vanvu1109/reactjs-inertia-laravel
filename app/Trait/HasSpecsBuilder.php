<?php
namespace App\Trait;
trait HasSpecsBuilder {

protected function build($filter) {
    if(is_array($filter) && count($filter)){
        $conditions = [];
        foreach ($filter as $key => $value) {
            if($this->request->has($value)) {
                $conditions[$value] = $this->request->input($value);
            }
        }
        return $conditions;        
    }
    }

    protected function hasSpecifications():array {
       return [
        'all' => $this->request->has('all'), 
        'perpage' => $this->request->input('perpage') ?? $this->perpage,
        'filter' => [
            'simple' => $this->build($this->simpleFilter),
            'keyword' => [
                'q' => $this->request->input('keyword'),
                'fields' => $this->searchFields,
                'isMultipleLanguage' => $this->isMultipleLanguage ?? false
            ]   
        ],
        'complexFilter' => $this->build($this->complexFilter),
        'dateFilter' => $this->build($this->dateFilter)
       
    ];
    }
}