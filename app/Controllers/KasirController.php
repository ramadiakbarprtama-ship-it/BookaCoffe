<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\TransactionModel;

class KasirController extends BaseController
{
    private const CART_KEY = 'kasir_cart';

    public function dashboard()
    {
        $txModel = new TransactionModel();

        return view('kasir/dashboard', [
            'pageTitle' => 'Dashboard Kasir - BookaCoffe',
            'activeNav' => 'dashboard',
            'today'     => $txModel->getTodaySummary(),
        ]);
    }

    public function catalog()
    {
        $menuModel     = new MenuModel();
        $categoryModel = new CategoryModel();

        $search     = $this->request->getGet('q');
        $categoryId = $this->request->getGet('category');

        $cart      = session()->get(self::CART_KEY) ?? [];
        $cartCount = array_sum(array_map(static fn ($item) => (int) $item['qty'], $cart));

        return view('kasir/katalog', [
            'pageTitle'  => 'Katalog Menu - BookaCoffe',
            'activeNav'  => 'katalog',
            'menus'      => $menuModel->getMenusWithCategory($search, $categoryId),
            'categories' => $categoryModel->findAll(),
            'cartCount'  => $cartCount,
            'filters'    => [
                'q'        => (string) ($search ?? ''),
                'category' => (string) ($categoryId ?? ''),
            ],
        ]);
    }

    public function addToCart()
    {
        $menuId = (int) $this->request->getPost('menu_id');
        $qty    = max(1, (int) $this->request->getPost('qty'));

        $menuModel = new MenuModel();
        $menu      = $menuModel->find($menuId);

        if (! $menu) {
            return redirect()->back()->with('error', 'Menu tidak ditemukan.');
        }

        if ($menu['stock'] !== null && (int) $menu['stock'] <= 0) {
            return redirect()->back()->with('error', 'Stok ' . $menu['name'] . ' habis.');
        }

        $cart   = session()->get(self::CART_KEY) ?? [];
        $curQty = isset($cart[$menuId]) ? (int) $cart[$menuId]['qty'] : 0;
        $newQty = $curQty + $qty;

        if ($menu['stock'] !== null && $newQty > (int) $menu['stock']) {
            return redirect()->back()->with('error', 'Stok ' . $menu['name'] . ' hanya tersisa ' . $menu['stock'] . ' unit.');
        }

        $cart[$menuId] = [
            'menu_id' => $menuId,
            'name'    => $menu['name'],
            'price'   => (int) $menu['price'],
            'qty'     => $newQty,
        ];

        session()->set(self::CART_KEY, $cart);

        $redirectTo = $this->request->getPost('redirect_to') ?: '/kasir/katalog';
        return redirect()->to($redirectTo)->with('success', $menu['name'] . ' masuk ke pesanan.');
    }

    public function updateCartItem()
    {
        $menuId = (int) $this->request->getPost('menu_id');
        $action = (string) $this->request->getPost('action');
        $cart   = session()->get(self::CART_KEY) ?? [];

        if (! isset($cart[$menuId])) {
            return redirect()->to('/kasir/transaksi');
        }

        if ($action === 'inc') {
            $menuModel = new MenuModel();
            $menu      = $menuModel->find($menuId);
            $nextQty   = (int) $cart[$menuId]['qty'] + 1;

            if ($menu && $menu['stock'] !== null && $nextQty > (int) $menu['stock']) {
                return redirect()->to('/kasir/transaksi')->with('error', 'Stok ' . $menu['name'] . ' tidak mencukupi.');
            }
            $cart[$menuId]['qty'] = $nextQty;
        } elseif ($action === 'dec') {
            $nextQty = (int) $cart[$menuId]['qty'] - 1;
            if ($nextQty <= 0) {
                unset($cart[$menuId]);
            } else {
                $cart[$menuId]['qty'] = $nextQty;
            }
        }

        session()->set(self::CART_KEY, $cart);
        return redirect()->to('/kasir/transaksi');
    }

    public function removeCartItem()
    {
        $menuId = (int) $this->request->getPost('menu_id');
        $cart   = session()->get(self::CART_KEY) ?? [];
        unset($cart[$menuId]);
        session()->set(self::CART_KEY, $cart);

        return redirect()->to('/kasir/transaksi')->with('success', 'Item dihapus dari pesanan.');
    }

    public function transaction()
    {
        $menuModel = new MenuModel();
        $cart      = session()->get(self::CART_KEY) ?? [];

        $total = 0;
        foreach ($cart as $item) {
            $total += (int) $item['price'] * (int) $item['qty'];
        }

        return view('kasir/transaksi', [
            'pageTitle' => 'Transaksi Kasir - BookaCoffe',
            'activeNav' => 'transaksi',
            'menus'     => $menuModel->getAvailableForSale(),
            'cart'      => array_values($cart),
            'total'     => $total,
        ]);
    }

    public function checkout()
    {
        $cart = session()->get(self::CART_KEY) ?? [];
        if (empty($cart)) {
            return redirect()->to('/kasir/transaksi')->with('error', 'Pesanan masih kosong.');
        }

        $paidAmount    = (int) $this->request->getPost('paid_amount');
        $paymentMethod = trim((string) $this->request->getPost('payment_method'));
        if (! in_array($paymentMethod, ['Tunai', 'QRIS'], true)) {
            $paymentMethod = 'Tunai';
        }

        $txModel = new TransactionModel();
        $result  = $txModel->checkout($cart, $paidAmount, $paymentMethod, session()->get('user'));

        if (! $result['ok']) {
            return redirect()->to('/kasir/transaksi')->withInput()->with('error', $result['error']);
        }

        session()->remove(self::CART_KEY);

        return redirect()->to('/kasir/riwayat')
            ->with('success', 'Transaksi ' . $result['transaction']['transaction_code'] . ' berhasil disimpan.');
    }

    public function history()
    {
        $txModel = new TransactionModel();
        $search  = $this->request->getGet('q');
        $date    = $this->request->getGet('date');

        $startDate = ($date !== null && $date !== '') ? $date : null;
        $endDate   = ($date !== null && $date !== '') ? $date : null;

        return view('kasir/riwayat', [
            'pageTitle'    => 'Riwayat Transaksi - BookaCoffe',
            'activeNav'    => 'riwayat',
            'transactions' => $txModel->getFiltered($startDate, $endDate, null, $search),
            'filters'      => [
                'q'    => (string) ($search ?? ''),
                'date' => (string) ($date ?? ''),
            ],
        ]);
    }
}
