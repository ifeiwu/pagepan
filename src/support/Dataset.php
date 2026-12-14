<?php

namespace support;

use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use JasonGrimes\Paginator;

class Dataset
{
    protected Connection $db;

    protected ?Builder $builder = null;

    protected array $setting = [];

    protected int $perpage;

    public function __construct($setting)
    {
        $this->setting = $setting;

        $this->perpage = $this->setting['dataset.perpage'] ?? 10;

        $this->db = db();
    }

    public function builder(): Builder
    {
        $this->builder = $this->db->table($this->setting['dataset.table'])
            ->where('dataset_id', $this->setting['dataset.id'])
            ->where('state', 1);

        return $this->builder;
    }

    public function paginate($pagenum = 1, $columns = ['*']): LengthAwarePaginator
    {
        if (!$this->builder) {
            $this->builder();
        }

        return $this->builder->paginate($this->perpage, $columns, 'page', $pagenum);
    }

    public function paginator($total, $pagenum = 1): Paginator
    {
        $get_cid = request()->get('cid', 'all');
        $page_path = request()->path();
        $paginator = new Paginator($total, $this->perpage, $pagenum, $page_path . '/category/' . $get_cid . '/page/(:num)');
        $paginator->setMaxPagesToShow(5);

        return $paginator;
    }
}