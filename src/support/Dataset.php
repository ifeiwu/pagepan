<?php

namespace support;

use Illuminate\Database\Connection;
use Illuminate\Pagination\LengthAwarePaginator;
use JasonGrimes\Paginator;

class Dataset
{
    public Connection $db;

    public array $setting = [];

    public string $dataset_table;

    public int $dataset_id;

    public int $perpage;

    public array $route;

    public function __construct(array $block)
    {
        $this->setting = $block['setting'];

        $this->dataset_table = $this->setting['dataset.table'] ?? null;
        $this->dataset_id = intval($this->setting['dataset.id'] ?? 0);
        $this->perpage = intval($this->setting['dataset.perpage']) ?? 10;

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

        $this->route = context('route') ?? [];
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

    public function items(int $page = 0): array
    {
        return $this->db->table($this->dataset_table)
            ->where('dataset_id', $this->dataset_id)
            ->where('state', 1)
            ->where('type', 1)
            ->offset($page * $this->perpage)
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

        $route_cid = $this->route['cid'] ?? '';
        if (is_numeric($route_cid)) {
            $builder->where('pid', $route_cid);
        }

        $route_tag = $this->route['tag'] ?? '';
        if ($route_tag) {
            $builder->whereIn('tags', [$route_tag]);
        }

        return $builder->paginate($this->perpage, $columns, 'page', $this->route['page']);
    }

    public function paginator($total): Paginator
    {
        $paginator = new Paginator($total, $this->perpage, $this->route['page'], "/{$this->route['path']}/category/{$this->route['cid']}/page/(:num)");
        $paginator->setMaxPagesToShow(4);

        return $paginator;
    }
}
