<?php

namespace Tests\Feature;

use App\Libraries\JsonStore;
use App\Models\MenuModel;
use App\Models\TransactionModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class BookaCoffeFlowTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        JsonStore::reset();
    }

    public function testLoginPageAndAuthGuard(): void
    {
        $res = $this->get('/');
        $res->assertOK();
        $res->assertSee('Login Account');

        $this->get('/admin/dashboard')->assertRedirectTo('/');
        $this->get('/kasir/transaksi')->assertRedirectTo('/');
        $this->get('/owner/laporan')->assertRedirectTo('/');
    }

    public function testLoginValidationAndRoleSeparation(): void
    {
        $bad = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'username'   => 'admin',
            'password'   => 'wrongpass',
            'role'       => 'admin',
        ]);
        $bad->assertRedirect();
        $this->assertNull(session()->get('user'));

        $ok = $this->post('/login', [
            csrf_token() => csrf_hash(),
            'username'   => 'kasir',
            'password'   => 'kasir123',
            'role'       => 'kasir',
        ]);
        $ok->assertRedirectTo('/kasir/dashboard');
        $this->assertSame('kasir', session()->get('user')['role']);

        $this->withSession(['user' => session()->get('user')])
            ->get('/admin/menu')
            ->assertRedirectTo('/kasir/dashboard');
    }

    public function testAllAdminPagesAndCrudWork(): void
    {
        $adminSession = [
            'user' => [
                'id'       => 1,
                'name'     => 'Administrator',
                'username' => 'admin',
                'role'     => 'admin',
            ],
        ];

        $r1 = $this->withSession($adminSession)->get('/admin/dashboard');
        $r1->assertOK();
        $r1->assertSee('Ringkasan Bisnis');

        $r2 = $this->withSession($adminSession)->get('/admin/menu');
        $r2->assertOK();
        $r2->assertSee('Coffee Latte');

        $r3 = $this->withSession($adminSession)->get('/admin/kategori');
        $r3->assertOK();
        $r3->assertSee('Non-Coffee');

        $r4 = $this->withSession($adminSession)->get('/admin/stok');
        $r4->assertOK();
        $r4->assertSee('Belum diatur');

        $r5 = $this->withSession($adminSession)->get('/admin/users');
        $r5->assertOK();
        $r5->assertSee('Owner BookaCoffe');

        $r6 = $this->withSession($adminSession)->get('/admin/laporan');
        $r6->assertOK();
        $r6->assertSee('Riwayat Penjualan');

        // Add category
        $this->withSession($adminSession)->post('/admin/kategori/store', [
            csrf_token()  => csrf_hash(),
            'name'        => 'Snack',
            'description' => 'Makanan ringan',
        ])->assertRedirectTo('/admin/kategori');

        // Add and edit menu
        $this->withSession($adminSession)->post('/admin/menu/store', [
            csrf_token()  => csrf_hash(),
            'name'        => 'Caramel Macchiato',
            'category_id' => 1,
            'price'       => 22000,
        ])->assertRedirectTo('/admin/menu');

        $this->withSession($adminSession)->post('/admin/menu/update/1', [
            csrf_token()  => csrf_hash(),
            'name'        => 'Coffee Latte Special',
            'category_id' => 1,
            'price'       => 17000,
        ])->assertRedirectTo('/admin/menu');

        $menuPage = $this->withSession($adminSession)->get('/admin/menu');
        $menuPage->assertSee('Caramel Macchiato');
        $menuPage->assertSee('Coffee Latte Special');

        // Add user
        $this->withSession($adminSession)->post('/admin/users/store', [
            csrf_token() => csrf_hash(),
            'name'       => 'Kasir Shift 2',
            'username'   => 'kasir2',
            'password'   => 'rahasia123',
            'role'       => 'kasir',
        ])->assertRedirectTo('/admin/users');

        $usersPage = $this->withSession($adminSession)->get('/admin/users');
        $usersPage->assertSee('Kasir Shift 2');
    }

    public function testKasirTransactionStockGuardAndOwnerReport(): void
    {
        $adminSession = [
            'user' => [
                'id'       => 1,
                'name'     => 'Administrator',
                'username' => 'admin',
                'role'     => 'admin',
            ],
        ];
        $kasirSession = [
            'user' => [
                'id'       => 2,
                'name'     => 'Kasir BookaCoffe',
                'username' => 'kasir',
                'role'     => 'kasir',
            ],
        ];
        $ownerSession = [
            'user' => [
                'id'       => 3,
                'name'     => 'Owner BookaCoffe',
                'username' => 'owner',
                'role'     => 'owner',
            ],
        ];

        // Admin sets stock for Coffee Latte (id=1, price=15000) to 5
        $this->withSession($adminSession)->post('/admin/stok/update/1', [
            csrf_token() => csrf_hash(),
            'stock'      => '5',
        ])->assertRedirectTo('/admin/stok');

        $this->withSession($kasirSession)->get('/kasir/dashboard')->assertOK();

        $cat = $this->withSession($kasirSession)->get('/kasir/katalog');
        $cat->assertOK();
        $cat->assertSee('5 tersedia');

        // Exceeding stock is blocked
        $this->withSession($kasirSession)->post('/kasir/cart/add', [
            csrf_token()  => csrf_hash(),
            'menu_id'     => 1,
            'qty'         => 10,
            'redirect_to' => '/kasir/transaksi',
        ])->assertRedirect();
        $this->assertEmpty(session()->get('kasir_cart'));

        // Add 2x Coffee Latte (total 30000)
        $this->withSession($kasirSession)->post('/kasir/cart/add', [
            csrf_token()  => csrf_hash(),
            'menu_id'     => 1,
            'qty'         => 2,
            'redirect_to' => '/kasir/transaksi',
        ])->assertRedirectTo('/kasir/transaksi');

        $kasirSession['kasir_cart'] = session()->get('kasir_cart');

        $trxView = $this->withSession($kasirSession)->get('/kasir/transaksi');
        $trxView->assertOK();
        $trxView->assertSee('Rp30.000');

        // Underpayment is rejected and stock stays 5
        $this->withSession($kasirSession)->post('/kasir/transaksi/checkout', [
            csrf_token()     => csrf_hash(),
            'paid_amount'    => 10000,
            'payment_method' => 'Tunai',
        ])->assertRedirectTo('/kasir/transaksi');

        $menuModel = new MenuModel();
        $this->assertSame(5, (int) $menuModel->find(1)['stock']);

        // Valid checkout with QRIS and 50000
        $this->withSession($kasirSession)->post('/kasir/transaksi/checkout', [
            csrf_token()     => csrf_hash(),
            'paid_amount'    => 50000,
            'payment_method' => 'QRIS',
        ])->assertRedirectTo('/kasir/riwayat');

        $this->assertSame(3, (int) $menuModel->find(1)['stock']);

        $txModel = new TransactionModel();
        $txs     = $txModel->findAll();
        $this->assertCount(1, $txs);
        $this->assertSame(30000, (int) $txs[0]['total_amount']);
        $this->assertSame(20000, (int) $txs[0]['change_amount']);

        $hist = $this->withSession(['user' => $kasirSession['user']])->get('/kasir/riwayat');
        $hist->assertOK();
        $hist->assertSee('Coffee Latte × 2');
        $hist->assertSee('QRIS');

        $oDash = $this->withSession($ownerSession)->get('/owner/dashboard');
        $oDash->assertOK();
        $oDash->assertSee('Rp30.000');

        $oRep = $this->withSession($ownerSession)->get('/owner/laporan');
        $oRep->assertOK();
        $oRep->assertSee('Kasir BookaCoffe');
        $oRep->assertSee('Rp30.000');
    }
}
