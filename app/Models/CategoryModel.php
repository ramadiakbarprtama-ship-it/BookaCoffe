<?php

namespace App\Models;

use App\Libraries\JsonStore;

class CategoryModel
{
    public function findAll(): array
    {
        $data = JsonStore::read();
        return $data['categories'];
    }

    public function find(int $id): ?array
    {
        foreach ($this->findAll() as $cat) {
            if ((int) $cat['id'] === $id) {
                return $cat;
            }
        }
        return null;
    }

    public function findByName(string $name, ?int $excludeId = null): ?array
    {
        foreach ($this->findAll() as $cat) {
            if (
                mb_strtolower($cat['name']) === mb_strtolower($name)
                && ($excludeId === null || (int) $cat['id'] !== $excludeId)
            ) {
                return $cat;
            }
        }
        return null;
    }

    public function getWithMenuCounts(): array
    {
        $data     = JsonStore::read();
        $countMap = [];

        foreach ($data['menus'] as $menu) {
            $cid            = (int) $menu['category_id'];
            $countMap[$cid] = ($countMap[$cid] ?? 0) + 1;
        }

        $categories = $data['categories'];
        foreach ($categories as &$cat) {
            $cat['menu_count'] = $countMap[(int) $cat['id']] ?? 0;
        }

        return $categories;
    }

    public function insert(array $payload): int
    {
        $data = JsonStore::read();
        $id   = JsonStore::nextId($data['categories']);
        $now  = date('Y-m-d H:i:s');

        $data['categories'][] = [
            'id'          => $id,
            'name'        => $payload['name'],
            'description' => $payload['description'] ?? '-',
            'created_at'  => $now,
            'updated_at'  => $now,
        ];

        JsonStore::write($data);
        return $id;
    }

    public function update(int $id, array $payload): bool
    {
        $data = JsonStore::read();
        foreach ($data['categories'] as &$cat) {
            if ((int) $cat['id'] === $id) {
                $cat               = array_merge($cat, $payload);
                $cat['updated_at'] = date('Y-m-d H:i:s');
                JsonStore::write($data);
                return true;
            }
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $data   = JsonStore::read();
        $before = count($data['categories']);
        $data['categories'] = array_values(array_filter(
            $data['categories'],
            static fn ($c) => (int) $c['id'] !== $id
        ));

        if (count($data['categories']) !== $before) {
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
