<?php

namespace App\Models;

use App\Libraries\JsonStore;

class UserModel
{
    public function findAll(): array
    {
        $data = JsonStore::read();
        return $data['users'];
    }

    public function find(int $id): ?array
    {
        foreach ($this->findAll() as $user) {
            if ((int) $user['id'] === $id) {
                return $user;
            }
        }
        return null;
    }

    public function findForLogin(string $username, string $role): ?array
    {
        foreach ($this->findAll() as $user) {
            if (
                $user['username'] === $username
                && $user['role'] === $role
                && (int) ($user['is_active'] ?? 1) === 1
            ) {
                return $user;
            }
        }
        return null;
    }

    public function findByUsername(string $username, ?int $excludeId = null): ?array
    {
        foreach ($this->findAll() as $user) {
            if ($user['username'] === $username && ($excludeId === null || (int) $user['id'] !== $excludeId)) {
                return $user;
            }
        }
        return null;
    }

    public function getByRole(string $role): array
    {
        $rows = array_values(array_filter(
            $this->findAll(),
            static fn ($u) => $u['role'] === $role
        ));

        usort($rows, static fn ($a, $b) => strcmp($a['name'], $b['name']));
        return $rows;
    }

    public function getFiltered(?string $search = null, ?string $role = null): array
    {
        $rows = $this->findAll();

        if ($search !== null && trim($search) !== '') {
            $term = mb_strtolower(trim($search));
            $rows = array_filter($rows, static fn ($u) =>
                str_contains(mb_strtolower($u['name']), $term)
                || str_contains(mb_strtolower($u['username']), $term)
            );
        }

        if ($role !== null && $role !== '' && $role !== 'Semua Peran') {
            $targetRole = strtolower($role);
            $rows       = array_filter($rows, static fn ($u) => $u['role'] === $targetRole);
        }

        return array_values($rows);
    }

    public function insert(array $payload): int
    {
        $data = JsonStore::read();
        $id   = JsonStore::nextId($data['users']);
        $now  = date('Y-m-d H:i:s');

        $data['users'][] = [
            'id'         => $id,
            'name'       => $payload['name'],
            'username'   => $payload['username'],
            'password'   => $payload['password'],
            'role'       => $payload['role'],
            'is_active'  => $payload['is_active'] ?? 1,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        JsonStore::write($data);
        return $id;
    }

    public function update(int $id, array $payload): bool
    {
        $data = JsonStore::read();
        foreach ($data['users'] as &$user) {
            if ((int) $user['id'] === $id) {
                $user               = array_merge($user, $payload);
                $user['updated_at'] = date('Y-m-d H:i:s');
                JsonStore::write($data);
                return true;
            }
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $data   = JsonStore::read();
        $before = count($data['users']);
        $data['users'] = array_values(array_filter(
            $data['users'],
            static fn ($u) => (int) $u['id'] !== $id
        ));

        if (count($data['users']) !== $before) {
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
