<?php

namespace App\Models;

use App\Libraries\JsonStore;

class MenuModel
{
    public function findAll(): array
    {
        $data = JsonStore::read();
        return $data['menus'];
    }

    public function find(int $id): ?array
    {
        foreach ($this->findAll() as $menu) {
            if ((int) $menu['id'] === $id) {
                return $menu;
            }
        }
        return null;
    }

    public function countByCategory(int $categoryId): int
    {
        $count = 0;
        foreach ($this->findAll() as $menu) {
            if ((int) $menu['category_id'] === $categoryId) {
                $count++;
            }
        }
        return $count;
    }

    public function getMenusWithCategory(?string $search = null, ?string $categoryId = null, ?string $status = null): array
    {
        $data   = JsonStore::read();
        $catMap = [];
        foreach ($data['categories'] as $c) {
            $catMap[(int) $c['id']] = $c['name'];
        }

        $rows = [];
        foreach ($data['menus'] as $menu) {
            $menu['category_name'] = $catMap[(int) $menu['category_id']] ?? '-';

            if ($search !== null && trim($search) !== '') {
                if (! str_contains(mb_strtolower($menu['name']), mb_strtolower(trim($search)))) {
                    continue;
                }
            }

            if ($categoryId !== null && $categoryId !== '' && is_numeric($categoryId)) {
                if ((int) $menu['category_id'] !== (int) $categoryId) {
                    continue;
                }
            }

            if ($status === 'Aktif' || $status === 'Tersedia') {
                if ($menu['stock'] === null || (int) $menu['stock'] <= 0) {
                    continue;
                }
            } elseif ($status === 'Habis') {
                if ($menu['stock'] === null || (int) $menu['stock'] !== 0) {
                    continue;
                }
            } elseif ($status === 'Belum diatur') {
                if ($menu['stock'] !== null) {
                    continue;
                }
            }

            $rows[] = $menu;
        }

        return $rows;
    }

    public function getAvailableForSale(): array
    {
        $all = $this->getMenusWithCategory();
        return array_values(array_filter(
            $all,
            static fn ($m) => $m['stock'] === null || (int) $m['stock'] > 0
        ));
    }

    public function getStats(): array
    {
        $all     = $this->findAll();
        $total   = count($all);
        $active  = 0;
        $soldOut = 0;
        $unset   = 0;

        foreach ($all as $menu) {
            if ($menu['stock'] === null) {
                $unset++;
            } elseif ((int) $menu['stock'] > 0) {
                $active++;
            } else {
                $soldOut++;
            }
        }

        return [
            'total'    => $total,
            'active'   => $active,
            'sold_out' => $soldOut,
            'unset'    => $unset,
        ];
    }

    public function insert(array $payload): int
    {
        $data = JsonStore::read();
        $id   = JsonStore::nextId($data['menus']);
        $now  = date('Y-m-d H:i:s');

        $data['menus'][] = [
            'id'          => $id,
            'category_id' => (int) $payload['category_id'],
            'name'        => $payload['name'],
            'price'       => (int) $payload['price'],
            'stock'       => $payload['stock'] ?? null,
            'created_at'  => $now,
            'updated_at'  => $now,
        ];

        JsonStore::write($data);
        return $id;
    }

    public function update(int $id, array $payload): bool
    {
        $data = JsonStore::read();
        foreach ($data['menus'] as &$menu) {
            if ((int) $menu['id'] === $id) {
                $menu               = array_merge($menu, $payload);
                $menu['updated_at'] = date('Y-m-d H:i:s');
                JsonStore::write($data);
                return true;
            }
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $data   = JsonStore::read();
        $before = count($data['menus']);
        $data['menus'] = array_values(array_filter(
            $data['menus'],
            static fn ($m) => (int) $m['id'] !== $id
        ));

        if (count($data['menus']) !== $before) {
            JsonStore::write($data);
            return true;
        }
        return false;
    }

    public function countAllResults(): int
    {
        return count($this->findAll());
    }
}
