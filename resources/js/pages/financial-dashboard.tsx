import React from 'react';
import { AppShell } from '@/components/app-shell';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Progress } from '@/components/ui/progress';

interface Transaction {
    id: number;
    reference_number: string;
    description: string;
    amount: number;
    type: string;
    transaction_date: string;
    debit_account: { name: string };
    credit_account: { name: string };
    creator: { name: string };
}

interface Invoice {
    id: number;
    invoice_number: string;
    client_name: string;
    total_amount: number;
    paid_amount: number;
    status: string;
    due_date: string;
}

interface MonthlyData {
    month: string;
    income: number;
    expenses: number;
    net: number;
}

interface Metrics {
    totalAssets: number;
    totalLiabilities: number;
    netWorth: number;
    totalRevenue: number;
    totalExpenses: number;
    netProfit: number;
    totalInvestmentValue: number;
    investmentGainLoss: number;
    totalAssetValue: number;
    totalDepreciation: number;
}

interface Props {
    metrics: Metrics;
    recentTransactions: Transaction[];
    pendingInvoices: Invoice[];
    monthlyData: MonthlyData[];
    [key: string]: unknown;
}

export default function FinancialDashboard({ 
    metrics, 
    recentTransactions, 
    pendingInvoices, 
    monthlyData 
}: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(amount);
    };

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'paid': return 'bg-green-100 text-green-800';
            case 'overdue': return 'bg-red-100 text-red-800';
            case 'sent': return 'bg-blue-100 text-blue-800';
            case 'draft': return 'bg-gray-100 text-gray-800';
            default: return 'bg-yellow-100 text-yellow-800';
        }
    };

    const getTypeColor = (type: string) => {
        switch (type) {
            case 'income': return 'bg-green-100 text-green-800';
            case 'expense': return 'bg-red-100 text-red-800';
            default: return 'bg-blue-100 text-blue-800';
        }
    };

    return (
        <AppShell>
            <div className="p-6 space-y-8">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold tracking-tight">💼 Dashboard Keuangan</h1>
                        <p className="text-muted-foreground">
                            Ringkasan finansial perusahaan dan analisis performa
                        </p>
                    </div>
                    <div className="flex gap-2">
                        <Button variant="outline">📊 Laporan</Button>
                        <Button>➕ Transaksi Baru</Button>
                    </div>
                </div>

                {/* Key Metrics */}
                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">💰 Total Aset</CardTitle>
                            <div className="h-4 w-4 text-muted-foreground">📈</div>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{formatCurrency(metrics.totalAssets)}</div>
                            <p className="text-xs text-muted-foreground">
                                Kekayaan bersih: {formatCurrency(metrics.netWorth)}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">💹 Keuntungan Bersih</CardTitle>
                            <div className="h-4 w-4 text-muted-foreground">📊</div>
                        </CardHeader>
                        <CardContent>
                            <div className={`text-2xl font-bold ${metrics.netProfit >= 0 ? 'text-green-600' : 'text-red-600'}`}>
                                {formatCurrency(metrics.netProfit)}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Pendapatan - Pengeluaran
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">📈 Investasi</CardTitle>
                            <div className="h-4 w-4 text-muted-foreground">💎</div>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{formatCurrency(metrics.totalInvestmentValue)}</div>
                            <p className={`text-xs ${metrics.investmentGainLoss >= 0 ? 'text-green-600' : 'text-red-600'}`}>
                                {metrics.investmentGainLoss >= 0 ? '↗️' : '↘️'} {formatCurrency(Math.abs(metrics.investmentGainLoss))}
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">🏢 Aset Tetap</CardTitle>
                            <div className="h-4 w-4 text-muted-foreground">🏗️</div>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{formatCurrency(metrics.totalAssetValue)}</div>
                            <p className="text-xs text-muted-foreground">
                                Depresiasi: {formatCurrency(metrics.totalDepreciation)}
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Charts */}
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>📊 Tren Keuangan 6 Bulan</CardTitle>
                            <CardDescription>Perbandingan pendapatan vs pengeluaran</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                {monthlyData.map((data, index) => (
                                    <div key={index} className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <div className="flex-1">
                                            <p className="font-medium text-sm">{data.month}</p>
                                            <div className="flex space-x-4 text-xs text-gray-600 mt-1">
                                                <span className="text-green-600">↗️ {formatCurrency(data.income)}</span>
                                                <span className="text-red-600">↘️ {formatCurrency(data.expenses)}</span>
                                            </div>
                                        </div>
                                        <div className={`text-right ${data.net >= 0 ? 'text-green-600' : 'text-red-600'}`}>
                                            <p className="font-semibold">{formatCurrency(Math.abs(data.net))}</p>
                                            <p className="text-xs">{data.net >= 0 ? 'Profit' : 'Loss'}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>💼 Komposisi Aset</CardTitle>
                            <CardDescription>Distribusi kekayaan perusahaan</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                <div className="space-y-2">
                                    <div className="flex items-center justify-between text-sm">
                                        <span>💰 Kas & Bank</span>
                                        <span>{formatCurrency(metrics.totalAssets * 0.4)}</span>
                                    </div>
                                    <Progress value={40} className="h-2" />
                                </div>
                                <div className="space-y-2">
                                    <div className="flex items-center justify-between text-sm">
                                        <span>📈 Investasi</span>
                                        <span>{formatCurrency(metrics.totalInvestmentValue)}</span>
                                    </div>
                                    <Progress value={30} className="h-2" />
                                </div>
                                <div className="space-y-2">
                                    <div className="flex items-center justify-between text-sm">
                                        <span>🏢 Aset Tetap</span>
                                        <span>{formatCurrency(metrics.totalAssetValue)}</span>
                                    </div>
                                    <Progress value={25} className="h-2" />
                                </div>
                                <div className="space-y-2">
                                    <div className="flex items-center justify-between text-sm">
                                        <span>📦 Lainnya</span>
                                        <span>{formatCurrency(metrics.totalAssets * 0.05)}</span>
                                    </div>
                                    <Progress value={5} className="h-2" />
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                {/* Recent Activity */}
                <div className="grid gap-6 lg:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>📝 Transaksi Terbaru</CardTitle>
                            <CardDescription>5 transaksi terakhir</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                {recentTransactions.map((transaction) => (
                                    <div key={transaction.id} className="flex items-center justify-between p-3 rounded-lg border">
                                        <div className="space-y-1">
                                            <p className="font-medium text-sm">{transaction.description}</p>
                                            <p className="text-xs text-muted-foreground">
                                                {transaction.debit_account.name} → {transaction.credit_account.name}
                                            </p>
                                            <p className="text-xs text-muted-foreground">
                                                {new Date(transaction.transaction_date).toLocaleDateString('id-ID')}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <Badge className={getTypeColor(transaction.type)}>
                                                {transaction.type}
                                            </Badge>
                                            <p className="text-sm font-medium mt-1">
                                                {formatCurrency(transaction.amount)}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>🧾 Invoice Tertunda</CardTitle>
                            <CardDescription>Invoice yang belum dibayar</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-4">
                                {pendingInvoices.map((invoice) => (
                                    <div key={invoice.id} className="flex items-center justify-between p-3 rounded-lg border">
                                        <div className="space-y-1">
                                            <p className="font-medium text-sm">{invoice.invoice_number}</p>
                                            <p className="text-xs text-muted-foreground">{invoice.client_name}</p>
                                            <p className="text-xs text-muted-foreground">
                                                Jatuh tempo: {new Date(invoice.due_date).toLocaleDateString('id-ID')}
                                            </p>
                                        </div>
                                        <div className="text-right">
                                            <Badge className={getStatusColor(invoice.status)}>
                                                {invoice.status}
                                            </Badge>
                                            <p className="text-sm font-medium mt-1">
                                                {formatCurrency(invoice.total_amount - invoice.paid_amount)}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppShell>
    );
}