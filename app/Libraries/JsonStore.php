<?php

namespace App\Libraries;

class JsonStore
{
    private static ?string $customPath = null;

    public static function setPath(?string $path): void
    {
        self::$customPath = $path;
    }

    public static function getPath(): string
    {
        if (self::$customPath !== null) {
            return self::$customPath;
        }

        if (ENVIRONMENT === 'testing') {
            return WRITEPATH . 'data/bookacoffe_test.json';
        }

        return WRITEPATH . 'data/bookacoffe.json';
    }

    public static function read(): array
    {
        $path = self::getPath();
        $dir  = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        if (! is_file($path)) {
            $seed = self::initialData();
            self::write($seed);
            return $seed;
        }

        $raw  = file_get_contents($path);
        $data = is_string($raw) ? json_decode($raw, true) : null;

        if (! is_array($data) || ! isset($data['users'], $data['categories'], $data['menus'], $data['transactions'])) {
            $seed = self::initialData();
            self::write($seed);
            return $seed;
        }

        return $data;
    }

    public static function write(array $data): void
    {
        $path = self::getPath();
        $dir  = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        file_put_contents(
            $path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    public static function reset(): void
    {
        self::write(self::initialData());
    }

    public static function nextId(array $rows): int
    {
        $max = 0;
        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id > $max) {
                $max = $id;
            }
        }
        return $max + 1;
    }

    public static function initialData(): array
    {
        $now = date('Y-m-d H:i:s');

        return [
            'users' => [
                [
                    'id'         => 1,
                    'name'       => 'Administrator',
                    'username'   => 'admin',
                    'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                    'role'       => 'admin',
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'id'         => 2,
                    'name'       => 'Kasir BookaCoffe',
                    'username'   => 'kasir',
                    'password'   => password_hash('kasir123', PASSWORD_DEFAULT),
                    'role'       => 'kasir',
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'id'         => 3,
                    'name'       => 'Owner BookaCoffe',
                    'username'   => 'owner',
                    'password'   => password_hash('owner123', PASSWORD_DEFAULT),
                    'role'       => 'owner',
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            'categories' => [
                [
                    'id'          => 1,
                    'name'        => 'Coffee',
                    'description' => 'Minuman berbahan dasar kopi',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
                [
                    'id'          => 2,
                    'name'        => 'Non-Coffee',
                    'description' => 'Minuman tanpa bahan dasar kopi',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ],
            ],
            'menus' => [
                ['id' => 1, 'category_id' => 1, 'name' => 'Coffee Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 2, 'category_id' => 1, 'name' => 'Aren Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 3, 'category_id' => 1, 'name' => 'Butterscotch Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 4, 'category_id' => 1, 'name' => 'Vanila Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 5, 'category_id' => 1, 'name' => 'Dalgona Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 6, 'category_id' => 1, 'name' => 'Americano', 'price' => 5000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 7, 'category_id' => 1, 'name' => 'Romano', 'price' => 10000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 8, 'category_id' => 2, 'name' => 'Matcha Latte', 'price' => 16000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 9, 'category_id' => 2, 'name' => 'Cloud Matcha Latte', 'price' => 18000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 10, 'category_id' => 2, 'name' => 'Blue Sky Matcha', 'price' => 16000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 11, 'category_id' => 2, 'name' => 'Cloud Sky Latte', 'price' => 18000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 12, 'category_id' => 2, 'name' => 'Choco Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 13, 'category_id' => 2, 'name' => 'Milo Latte', 'price' => 15000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 14, 'category_id' => 2, 'name' => 'Thai Tea', 'price' => 10000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
                ['id' => 15, 'category_id' => 2, 'name' => 'Green Tea', 'price' => 11000, 'stock' => null, 'created_at' => $now, 'updated_at' => $now],
            ],
            'transactions' => [],
        ];
    }
}
