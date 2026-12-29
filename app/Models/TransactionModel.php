<?php

namespace App\Models;

use App\Libraries\JsonStore;

class TransactionModel
{
    public function findAll(): array
    {
        $data = JsonStore::read();
        return $data['transactions'];
    }

    public function getFiltered(
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $cashier = null,
        ?string $search = null
    ): array {
        $rows = array_reverse($this->findAll());
        $out  = [];

        foreach ($rows as $row) {
            $day = substr((string) ($row['created_at'] ?? ''), 0, 10);

            if ($startDate !== null && $startDate !== '' && $day < $startDate) {
                continue;
            }

            if ($endDate !== null && $endDate !== '' && $day > $endDate) {
                continue;
            }

            if ($cashier !== null && $cashier !== '' && ($row['cashier_name'] ?? '') !== $cashier) {
                continue;
            }

            if ($search !== null && trim($search) !== '') {
                if (! str_contains(mb_strtolower($row['transaction_code'] ?? ''), mb_strtolower(trim($search)))) {
                    continue;
                }
            }

            $txItems              = $row['items'] ?? [];
            $row['total_qty']     = array_sum(array_map(static fn ($i) => (int) $i['qty'], $txItems));
            $row['items_summary'] = implode(', ', array_map(
                static fn ($i) => $i['menu_name'] . ' × ' . $i['qty'],
                $txItems
            ));

            $out[] = $row;
        }

        return $out;
    }

    public function getWeeklyChartData(): array
    {
        $dailyTotals = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateKey               = date('Y-m-d', strtotime("-{$i} days"));
            $dailyTotals[$dateKey] = 0;
        }

        foreach ($this->findAll() as $row) {
            $dateKey = substr((string) ($row['created_at'] ?? ''), 0, 10);
            if (isset($dailyTotals[$dateKey])) {
                $dailyTotals[$dateKey] += (int) $row['total_amount'];
            }
        }

        $maxTotal = max(array_merge([1], array_values($dailyTotals)));
        $chart    = [];

        foreach ($dailyTotals as $dateKey => $sum) {
            $ts      = strtotime($dateKey);
            $dayIdx  = (int) date('w', $ts);
            $chart[] = [
                'date'   => $dateKey,
                'label'  => indo_day_short($dayIdx),
                'total'  => $sum,
                'height' => $sum > 0 ? max(5, (int) round(($sum / $maxTotal) * 100)) : 3,
            ];
        }

        return $chart;
    }

    public function getTodaySummary(): array
    {
        $today   = date('Y-m-d');
        $todayTx = $this->getFiltered($today, $today);

        $revenue   = 0;
        $itemsSold = 0;
        foreach ($todayTx as $tx) {
            $revenue   += (int) $tx['total_amount'];
            $itemsSold += (int) $tx['total_qty'];
        }

        return [
            'tx_count'   => count($todayTx),
            'revenue'    => $revenue,
            'items_sold' => $itemsSold,
            'recent'     => array_slice($todayTx, 0, 5),
        ];
    }

    public function getDashboardSummary(): array
    {
        $menuModel     = new MenuModel();
        $categoryModel = new CategoryModel();
        $userModel     = new UserModel();

        $menuStats = $menuModel->getStats();
        $allTx     = array_reverse($this->findAll());
        $revenue   = array_sum(array_map(static fn ($t) => (int) $t['total_amount'], $allTx));

        return [
            'total_menus'        => $menuStats['total'],
            'active_menus'       => $menuStats['active'],
            'sold_out_menus'     => $menuStats['sold_out'],
            'unset_menus'        => $menuStats['unset'],
            'total_transactions' => count($allTx),
            'total_revenue'      => $revenue,
            'total_users'        => $userModel->countAllResults(),
            'total_categories'   => $categoryModel->countAllResults(),
            'recent'             => array_slice($allTx, 0, 5),
            'chart_days'         => $this->getWeeklyChartData(),
            'has_transactions'   => count($allTx) > 0,
        ];
    }

    /**
     * Validate stock, deduct inventory, and save transaction atomically in JSON store.
     *
     * @return array{ok: bool, error?: string, transaction?: array}
     */
    public function checkout(array $cart, int $paidAmount, string $paymentMethod, ?array $user): array
    {
        $data    = JsonStore::read();
        $menuIdx = [];
        foreach ($data['menus'] as $idx => $menu) {
            $menuIdx[(int) $menu['id']] = $idx;
        }

        $totalAmount = 0;
        $orderItems  = [];

        foreach ($cart as $item) {
            $menuId = (int) $item['menu_id'];
            if (! isset($menuIdx[$menuId])) {
                return ['ok' => false, 'error' => 'Salah satu menu sudah tidak tersedia.'];
            }

            $menu = $data['menus'][$menuIdx[$menuId]];
            $qty  = max(1, (int) $item['qty']);

            if ($menu['stock'] !== null && (int) $menu['stock'] < $qty) {
                return ['ok' => false, 'error' => 'Stok ' . $menu['name'] . ' tidak mencukupi.'];
            }

            $subtotal     = (int) $menu['price'] * $qty;
            $totalAmount += $subtotal;

            $orderItems[] = [
                'menu_id'   => $menuId,
                'menu_name' => $menu['name'],
                'price'     => (int) $menu['price'],
                'qty'       => $qty,
                'subtotal'  => $subtotal,
            ];
        }

        if ($paidAmount < $totalAmount) {
            return ['ok' => false, 'error' => 'Uang pembayaran belum mencukupi.'];
        }

        $now = date('Y-m-d H:i:s');
        foreach ($orderItems as $oi) {
            $idx = $menuIdx[$oi['menu_id']];
            if ($data['menus'][$idx]['stock'] !== null) {
                $data['menus'][$idx]['stock']      = (int) $data['menus'][$idx]['stock'] - $oi['qty'];
                $data['menus'][$idx]['updated_at'] = $now;
            }
        }

        $txCode = 'TRX' . date('ymdHis') . str_pad((string) random_int(1, 99), 2, '0', STR_PAD_LEFT);
        $tx     = [
            'id'               => JsonStore::nextId($data['transactions']),
            'transaction_code' => $txCode,
            'user_id'          => $user['id'] ?? null,
            'cashier_name'     => $user['name'] ?? 'Kasir',
            'total_amount'     => $totalAmount,
            'paid_amount'      => $paidAmount,
            'change_amount'    => $paidAmount - $totalAmount,
            'payment_method'   => $paymentMethod,
            'status'           => 'Selesai',
            'items'            => $orderItems,
            'created_at'       => $now,
        ];

        $data['transactions'][] = $tx;
        JsonStore::write($data);

        return ['ok' => true, 'transaction' => $tx];
    }
}
