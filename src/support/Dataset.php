<?php

namespace support;

use Illuminate\Database\Connection;
use Illuminate\Pagination\LengthAwarePaginator;
use JasonGrimes\Paginator;

class Dataset
{
    protected Connection $db;

    protected array $setting = [];

    protected string $table;

    protected int $perpage;

    protected int $dataset_id;

    protected int $route_page;

    protected string $route_path;

    protected mixed $route_cid;

    protected string $route_tag;

    public function __construct($setting)
    {
        $this->db = db();

        $this->setting = $setting;
        $this->table = $this->setting['dataset.table'];
        $this->dataset_id = $this->setting['dataset.id'];
        $this->perpage = $this->setting['dataset.perpage'] ?? 10;

        $this->route_path = context('route.path');
        $this->route_cid = context('route.cid');
        $this->route_tag = context('route.tag');
        $this->route_page = context('route.page');
    }

    public function categorys(): array
    {
        return $this->db->table($this->table)
            ->where('dataset_id', $this->dataset_id)
            ->where('state', 1)
            ->where('type', 2)
            ->where('pid', 0)
            ->get()->toArray();
    }

    public function paginate($columns = ['*']): LengthAwarePaginator
    {
        $builder = $this->db->table($this->table)
            ->where('dataset_id', $this->dataset_id)
            ->where('type', 1)
            ->where('state', 1);

        if (is_numeric($this->route_cid)) {
            $builder->where('pid', $this->route_cid);
        }

        if ($this->route_tag) {
            $builder->whereIn('tags', [$this->route_tag]);
        }

        return $builder->paginate($this->perpage, $columns, 'page', $this->route_page);
    }

    public function paginator($total): Paginator
    {
        $paginator = new Paginator($total, $this->perpage, $this->route_page, "/$this->route_path/category/$this->route_cid/page/(:num)");
        $paginator->setMaxPagesToShow(4);

        return $paginator;
    }
}