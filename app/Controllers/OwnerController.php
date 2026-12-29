<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\UserModel;

class OwnerController extends BaseController
{
    public function dashboard()
    {
        $txModel = new TransactionModel();

        return view('owner/dashboard', [
            'pageTitle' => 'Dashboard Owner - BookaCoffe',
            'activeNav' => 'dashboard',
            'summary'   => $txModel->getDashboardSummary(),
        ]);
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

        return view('owner/laporan', [
            'pageTitle'    => 'Laporan Penjualan Owner - BookaCoffe',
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
