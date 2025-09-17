<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Asset;
use App\Models\Investment;
use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FinancialDashboardController extends Controller
{
    /**
     * Display the financial dashboard.
     */
    public function index()
    {
        // Get key financial metrics
        $totalAssets = Account::where('type', 'asset')->sum('balance');
        $totalLiabilities = Account::where('type', 'liability')->sum('balance');
        $totalRevenue = Account::where('type', 'revenue')->sum('balance');
        $totalExpenses = Account::where('type', 'expense')->sum('balance');
        
        // Calculate net worth and profit
        $netWorth = $totalAssets - $totalLiabilities;
        $netProfit = $totalRevenue - $totalExpenses;
        
        // Recent transactions
        $recentTransactions = Transaction::with(['debitAccount', 'creditAccount', 'creator'])
            ->latest()
            ->take(5)
            ->get();
        
        // Pending invoices
        $pendingInvoices = Invoice::where('status', '!=', 'paid')
            ->with('creator')
            ->latest()
            ->take(5)
            ->get();
        
        // Investment summary
        $totalInvestmentValue = Investment::sum('current_value');
        $totalInvestmentCost = Investment::sum('total_invested');
        $investmentGainLoss = $totalInvestmentValue - $totalInvestmentCost;
        
        // Assets summary
        $totalAssetValue = Asset::where('status', 'active')->sum('current_value');
        $totalDepreciation = Asset::where('status', 'active')->sum('accumulated_depreciation');
        
        // Monthly income/expense trend (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $income = Transaction::where('type', 'income')
                ->whereMonth('transaction_date', $month->month)
                ->whereYear('transaction_date', $month->year)
                ->sum('amount');
            $expenses = Transaction::where('type', 'expense')
                ->whereMonth('transaction_date', $month->month)
                ->whereYear('transaction_date', $month->year)
                ->sum('amount');
            
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'income' => $income,
                'expenses' => $expenses,
                'net' => $income - $expenses,
            ];
        }
        
        return Inertia::render('financial-dashboard', [
            'metrics' => [
                'totalAssets' => $totalAssets,
                'totalLiabilities' => $totalLiabilities,
                'netWorth' => $netWorth,
                'totalRevenue' => $totalRevenue,
                'totalExpenses' => $totalExpenses,
                'netProfit' => $netProfit,
                'totalInvestmentValue' => $totalInvestmentValue,
                'investmentGainLoss' => $investmentGainLoss,
                'totalAssetValue' => $totalAssetValue,
                'totalDepreciation' => $totalDepreciation,
            ],
            'recentTransactions' => $recentTransactions,
            'pendingInvoices' => $pendingInvoices,
            'monthlyData' => $monthlyData,
        ]);
    }


}