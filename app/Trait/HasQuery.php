<?php
namespace App\Trait;

use Illuminate\Support\Carbon;

trait HasQuery {
    public function scopeSimpleFilter($query, array $filters = []) {
        if (is_array($filters) && count($filters)) {
            foreach ($filters as $field => $val) {
                if(!empty($val) && !is_array($val) ){ {
                    $query->where($field, $val);
                }
            }
        }
        return $query;
    }
    }

    public function scopeKeywordFilter($query, $keyword = []) {
        if(isset($keyword['q']) && !is_null($keyword['q'])) {
            if(!$keyword['isMultipleLanguage']){
                $query->where(function ($q) use ($keyword) {
                    foreach ($keyword['fields'] as $field) {
                    $q->orWhere($field, 'LIKE', '%' . $keyword['q'] . '%');
                }
            });
            }else{
                $query->whereHas('languages', function ($q) use ($keyword) {
                    $q->where(function ($subQuery) use ($keyword) {
                        foreach ($keyword['fields'] as $field) {
                            $subQuery->orWhere($field, 'LIKE', '%' . $keyword['q'] . '%');
                        }
                    });
            });
        }
    }
       return $query;
    }

    public function scopeComplexFilter($query, $filters = []) {
        if (is_array($filters) && count($filters)) {
            foreach ($filters as $field => $condition) {
                if(count($condition)){
                    foreach ($condition as $operator => $value) {   
                        switch ($operator) {
                            case 'gt':
                                $query->where($field, '>', $value);
                                break;
                            case 'gte':
                                $query->where($field, '>=', $value);
                                break;
                            case 'lt':
                                $query->where($field, '<', $value);
                                break;
                            case 'lte':
                                $query->where($field, '<=', $value);
                                break;
                            case 'eq':
                                $query->where($field, '=', $value);
                                break;
                            case 'between':
                                [$min, $max] = explode(',', $value);
                                if(isset($min) && isset($max) && $min < $max){
                                    $query->whereBetween($field, [$min, $max]);
                                }
                                break;
                            case 'in':
                                $in = explode(',', $value);
                                if(count($in)){
                                    $query->whereIn($field, $in);
                                }
                                break;
                }
                }
            }
          }
        }
        return $query;
    }

  
    public function scopeDateFilter($query, $filters = []) {
        if (is_array($filters) && count($filters)) {
            foreach ($filters as $field => $condition) {
                if(count($condition)){
                    foreach ($condition as $operator => $value) {   
                        switch ($operator) {
                            case 'gt':
                                $query->where($field, '>', Carbon::createFromFormat('d-m-Y',$value)->endOfDay());
                                break;
                            case 'gte':
                                $query->where($field, '>=', Carbon::createFromFormat('d-m-Y',$value)->endOfDay());
                                break;
                            case 'lt':
                                $query->where($field, '<', Carbon::createFromFormat('d-m-Y', $value)->startOfDay());
                                break;
                            case 'lte':
                                $query->where($field, '<=', Carbon::createFromFormat('d-m-Y', $value)->startOfDay());
                                break;
                            case 'eq':
                                $query->where($field, '=', Carbon::createFromFormat('d-m-Y', $value)->endOfDay());
                                break;
                            case 'between':
                                [$start, $end] = explode(',', Carbon::createFromFormat('d-m-Y', $value)->startOfDay());
                                $start = Carbon::createFromFormat('d-m-Y',$start)->startOfDay();
                                $end = Carbon::createFromFormat('d-m-Y', $end)->endOfDay();
                                if(isset($start) && isset($end) && $start < $end){
                                    $query->whereBetween($field, [$start, $end]);
                                }
                                break;
                }
                }
            }
          }
        }
        return $query;
    }
} 
