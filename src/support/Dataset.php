<?php

namespace support;

use Illuminate\Database\Connection;
use Illuminate\Pagination\LengthAwarePaginator;
use JasonGrimes\Paginator;

class Dataset
{
    protected Connection $db;

    protected array $setting = [];

    protected string $dataset_table;

    protected int $dataset_id;

    protected int $perpage;

    protected int $route_page;

    protected string $route_path;

    protected mixed $route_cid;

    protected string $route_tag;

    public function __construct($block)
    {
        $this->setting = $block['setting'];

        $this->dataset_table = $this->setting['dataset.table'] ?? null;
        $this->dataset_id = intval($this->setting['dataset.id'] ?? 0);
        $this->perpage = $this->setting['dataset.perpage'] ?? 10;

        if (!empty($this->dataset_table) && !empty($this->dataset_id)) {
            $this->db = db();
        } else {
            $factory = new \Illuminate\Database\Connectors\ConnectionFactory(new \Illuminate\Container\Container());
            $this->db = $factory->make([
                'driver' => 'sqlite',
                'database' => storage_path("repository/{$block['repo']}/demo.db"),
                'prefix' => ''
            ]);

            $block_info = include storage_path("repository/{$block['repo']}/{$block['path']}/info.php");

            $this->dataset_table = $block_info['demodb']['dataset.table'];
            $this->dataset_id = $block_info['demodb']['dataset.id'];
        }

        $this->route_path = context('route.path');
        $this->route_cid = context('route.cid');
        $this->route_tag = context('route.tag');
        $this->route_page = context('route.page');
    }

    public function categorys(): array
    {
        return $this->db->table($this->dataset_table)
            ->where('dataset_id', $this->dataset_id)
            ->where('state', 1)
            ->where('type', 2)
            ->orderByDesc('sort')
            ->orderByDesc('id')
            ->get()->toArray();
    }

    public function items(int $offset = 0): array
    {
        return $this->db->table($this->dataset_table)
            ->where('dataset_id', $this->dataset_id)
            ->where('state', 1)
            ->where('type', 1)
            ->offset($offset)
            ->limit($this->perpage)
            ->orderByDesc('sort')
            ->orderByDesc('id')
            ->get()->toArray();
    }

    public function paginate($columns = ['*']): LengthAwarePaginator
    {
        $builder = $this->db->table($this->dataset_table)
            ->where('dataset_id', $this->dataset_id)
            ->where('type', 1)
            ->where('state', 1)
            ->orderByDesc('sort')
            ->orderByDesc('id');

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
