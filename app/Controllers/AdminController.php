<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\TransactionModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $txModel = new TransactionModel();

        return view('admin/dashboard', [
            'pageTitle' => 'Dashboard Admin - BookaCoffe',
            'activeNav' => 'dashboard',
            'summary'   => $txModel->getDashboardSummary(),
        ]);
    }

    public function menus()
    {
        $menuModel     = new MenuModel();
        $categoryModel = new CategoryModel();

        $search     = $this->request->getGet('q');
        $categoryId = $this->request->getGet('category');
        $status     = $this->request->getGet('status');

        return view('admin/menu', [
            'pageTitle'  => 'Manajemen Menu - BookaCoffe',
            'activeNav'  => 'menu',
            'menus'      => $menuModel->getMenusWithCategory($search, $categoryId, $status),
            'categories' => $categoryModel->findAll(),
            'stats'      => $menuModel->getStats(),
            'filters'    => [
                'q'        => (string) ($search ?? ''),
                'category' => (string) ($categoryId ?? ''),
                'status'   => (string) ($status ?? ''),
            ],
        ]);
    }

    public function storeMenu()
    {
        $name       = trim((string) $this->request->getPost('name'));
        $categoryId = (int) $this->request->getPost('category_id');
        $price      = (int) $this->request->getPost('price');

        if ($name === '' || $categoryId <= 0 || $price < 0) {
            return redirect()->back()->with('error', 'Data menu tidak valid.');
        }

        $categoryModel = new CategoryModel();
        if (! $categoryModel->find($categoryId)) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        $menuModel = new MenuModel();
        $menuModel->insert([
            'category_id' => $categoryId,
            'name'        => $name,
            'price'       => $price,
            'stock'       => null,
        ]);

        return redirect()->to('/admin/menu')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function updateMenu(int $id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);
        if (! $menu) {
            return redirect()->to('/admin/menu')->with('error', 'Menu tidak ditemukan.');
        }

        $name       = trim((string) $this->request->getPost('name'));
        $categoryId = (int) $this->request->getPost('category_id');
        $price      = (int) $this->request->getPost('price');

        if ($name === '' || $categoryId <= 0 || $price < 0) {
            return redirect()->back()->with('error', 'Data menu tidak valid.');
        }

        $categoryModel = new CategoryModel();
        if (! $categoryModel->find($categoryId)) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        $menuModel->update($id, [
            'category_id' => $categoryId,
            'name'        => $name,
            'price'       => $price,
        ]);

        return redirect()->to('/admin/menu')->with('success', 'Menu berhasil diperbarui.');
    }

    public function deleteMenu(int $id)
    {
        $menuModel = new MenuModel();
        if (! $menuModel->find($id)) {
            return redirect()->to('/admin/menu')->with('error', 'Menu tidak ditemukan.');
        }

        $menuModel->delete($id);
        return redirect()->to('/admin/menu')->with('success', 'Menu berhasil dihapus.');
    }

    public function categories()
    {
        $categoryModel = new CategoryModel();
        $menuModel     = new MenuModel();

        $categories  = $categoryModel->getWithMenuCounts();
        $activeCount = count(array_filter($categories, static fn ($c) => $c['menu_count'] > 0));

        return view('admin/kategori', [
            'pageTitle'   => 'Manajemen Kategori - BookaCoffe',
            'activeNav'   => 'kategori',
            'categories'  => $categories,
            'totalMenus'  => $menuModel->countAllResults(),
            'activeCount' => $activeCount,
        ]);
    }

    public function storeCategory()
    {
        $name        = trim((string) $this->request->getPost('name'));
        $description = trim((string) $this->request->getPost('description'));

        if ($name === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.');
        }

        $categoryModel = new CategoryModel();
        if ($categoryModel->findByName($name)) {
            return redirect()->back()->with('error', 'Nama kategori sudah ada.');
        }

        $categoryModel->insert([
            'name'        => $name,
            'description' => $description !== '' ? $description : '-',
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(int $id)
    {
        $categoryModel = new CategoryModel();
        $category      = $categoryModel->find($id);
        if (! $category) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $name        = trim((string) $this->request->getPost('name'));
        $description = trim((string) $this->request->getPost('description'));

        if ($name === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.');
        }

        if ($categoryModel->findByName($name, $id)) {
            return redirect()->back()->with('error', 'Nama kategori sudah digunakan.');
        }

        $categoryModel->update($id, [
            'name'        => $name,
            'description' => $description !== '' ? $description : '-',
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function deleteCategory(int $id)
    {
        $categoryModel = new CategoryModel();
        if (! $categoryModel->find($id)) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $menuModel = new MenuModel();
        if ($menuModel->countByCategory($id) > 0) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori masih dipakai oleh menu dan tidak dapat dihapus.');
        }

        $categoryModel->delete($id);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
    }

    public function stock()
    {
        $menuModel = new MenuModel();
        $search    = $this->request->getGet('q');
        $status    = $this->request->getGet('status');

        return view('admin/stok', [
            'pageTitle' => 'Manajemen Stok - BookaCoffe',
            'activeNav' => 'stok',
            'menus'     => $menuModel->getMenusWithCategory($search, null, $status),
            'stats'     => $menuModel->getStats(),
            'filters'   => [
                'q'      => (string) ($search ?? ''),
                'status' => (string) ($status ?? ''),
            ],
        ]);
    }

    public function updateStock(int $id)
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);
        if (! $menu) {
            return redirect()->to('/admin/stok')->with('error', 'Menu tidak ditemukan.');
        }

        if ($this->request->getPost('reset') === '1') {
            $menuModel->update($id, ['stock' => null]);
            return redirect()->to('/admin/stok')->with('success', 'Stok ' . $menu['name'] . ' direset ke Belum diatur.');
        }

        $rawStock = $this->request->getPost('stock');
        if ($rawStock === null || $rawStock === '' || filter_var($rawStock, FILTER_VALIDATE_INT) === false || (int) $rawStock < 0) {
            return redirect()->back()->with('error', 'Stok harus berupa angka bulat minimal 0.');
        }

        $menuModel->update($id, ['stock' => (int) $rawStock]);
        return redirect()->to('/admin/stok')->with('success', 'Stok ' . $menu['name'] . ' berhasil diperbarui.');
    }

    public function users()
    {
        $userModel = new UserModel();
        $search    = $this->request->getGet('q');
        $role      = $this->request->getGet('role');

        $allUsers    = $userModel->findAll();
        $activeUsers = count(array_filter($allUsers, static fn ($u) => (int) ($u['is_active'] ?? 1) === 1));

        return view('admin/users', [
            'pageTitle'   => 'Data Pengguna - BookaCoffe',
            'activeNav'   => 'users',
            'users'       => $userModel->getFiltered($search, $role),
            'totalUsers'  => count($allUsers),
            'activeUsers' => $activeUsers,
            'filters'     => [
                'q'    => (string) ($search ?? ''),
                'role' => (string) ($role ?? ''),
            ],
        ]);
    }

    public function storeUser()
    {
        $name     = trim((string) $this->request->getPost('name'));
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $role     = trim((string) $this->request->getPost('role'));

        if ($name === '' || $username === '' || $password === '' || ! in_array($role, ['admin', 'kasir', 'owner'], true)) {
            return redirect()->back()->with('error', 'Semua kolom pengguna wajib diisi dengan benar.');
        }

        $userModel = new UserModel();
        if ($userModel->findByUsername($username)) {
            return redirect()->back()->with('error', 'Username sudah digunakan.');
        }

        $userModel->insert([
            'name'      => $name,
            'username'  => $username,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'role'      => $role,
            'is_active' => 1,
        ]);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function updateUser(int $id)
    {
        $userModel = new UserModel();
        $user      = $userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $name     = trim((string) $this->request->getPost('name'));
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $role     = trim((string) $this->request->getPost('role'));

        if ($name === '' || $username === '' || ! in_array($role, ['admin', 'kasir', 'owner'], true)) {
            return redirect()->back()->with('error', 'Data pengguna tidak valid.');
        }

        if ($userModel->findByUsername($username, $id)) {
            return redirect()->back()->with('error', 'Username sudah digunakan.');
        }

        $data = [
            'name'     => $name,
            'username' => $username,
            'role'     => $role,
        ];

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        $currentUser = session()->get('user');
        if (is_array($currentUser) && (int) $currentUser['id'] === $id) {
            $currentUser['name']     = $name;
            $currentUser['username'] = $username;
            session()->set('user', $currentUser);
        }

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function deleteUser(int $id)
    {
        $currentUser = session()->get('user');
        if (is_array($currentUser) && (int) $currentUser['id'] === $id) {
            return redirect()->to('/admin/users')->with('error', 'Akun yang sedang aktif login tidak dapat dihapus.');
        }

        $userModel = new UserModel();
        if (! $userModel->find($id)) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function reports()
    {
        $txModel   = new TransactionModel();
        $userModel = new UserModel();

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');
        $cashier   = $this->request->getGet('cashier');

        $transactions = $txModel->getFiltered($startDate, $endDate, $cashier);
        $totalRevenue = array_sum(array_map(static fn ($t) => (int) $t['total_amount'], $transactions));
        $totalQty     = array_sum(array_map(static fn ($t) => (int) $t['total_qty'], $transactions));

        return view('admin/laporan', [
            'pageTitle'    => 'Laporan Penjualan - BookaCoffe',
            'activeNav'    => 'laporan',
            'transactions' => $transactions,
            'cashiers'     => $userModel->getByRole('kasir'),
            'totalRevenue' => $totalRevenue,
            'totalQty'     => $totalQty,
            'filters'      => [
                'start_date' => (string) ($startDate ?? ''),
                'end_date'   => (string) ($endDate ?? ''),
                'cashier'    => (string) ($cashier ?? ''),
            ],
        ]);
    }
}
