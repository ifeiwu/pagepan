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

    protected string $table;

    protected int $perpage;

    protected int $dataset_id;

    protected int $pagenum;

    protected string $page_path;

    protected mixed $category_id;

    protected string $tag;

    public function __construct($setting)
    {
        $this->db = db();

        $this->setting = $setting;
        $this->table = $this->setting['dataset.table'];
        $this->dataset_id = $this->setting['dataset.id'];
        $this->perpage = $this->setting['dataset.perpage'] ?? 10;

        $request = request();
        $this->page_path = $request->route?->param('path', '') ?? '';
        $this->category_id = $request->route?->param('category_id', 'all') ?? '';
        $this->tag = $request->route?->param('tag', '') ?? '';
        $this->pagenum = $request->route?->param('pagenum', 1) ?? 1;
    }

    public function select(): ?Builder
    {
        $this->builder = $this->db->table($this->table)
            ->where('dataset_id', $this->dataset_id)
            ->where('state', 1);

        if (is_numeric($this->category_id)) {
            $this->builder->where('pid', $this->category_id);
        }

        if ($this->tag) {
            $this->builder->whereIn('tags', [$this->tag]);
        }

        return $this->builder;
    }

    public function paginate($columns = ['*']): LengthAwarePaginator
    {
        if (!$this->builder) {
            $this->select();
        }

        return $this->builder->paginate($this->perpage, $columns, 'page', $this->pagenum);
    }

    public function paginator($total): Paginator
    {
        $paginator = new Paginator($total, $this->perpage, $this->pagenum, "/$this->page_path/category/$this->category_id/page/(:num)");
        $paginator->setMaxPagesToShow(4);

        return $paginator;
    }
}