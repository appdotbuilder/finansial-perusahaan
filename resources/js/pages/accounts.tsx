import React from 'react';
import { AppShell } from '@/components/app-shell';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';

interface Account {
    id: number;
    name: string;
    account_number: string;
    type: string;
    balance: number;
    is_active: boolean;
    description?: string;
}

interface Props {
    accounts: {
        [key: string]: Account[];
    };
    [key: string]: unknown;
}

export default function Accounts({ accounts }: Props) {
    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(amount);
    };

    const getTypeIcon = (type: string) => {
        switch (type) {
            case 'asset': return '💰';
            case 'liability': return '💳';
            case 'equity': return '🏦';
            case 'revenue': return '📈';
            case 'expense': return '📉';
            default: return '📋';
        }
    };

    const getTypeColor = (type: string) => {
        switch (type) {
            case 'asset': return 'bg-green-100 text-green-800';
            case 'liability': return 'bg-red-100 text-red-800';
            case 'equity': return 'bg-blue-100 text-blue-800';
            case 'revenue': return 'bg-purple-100 text-purple-800';
            case 'expense': return 'bg-orange-100 text-orange-800';
            default: return 'bg-gray-100 text-gray-800';
        }
    };

    const getTypeName = (type: string) => {
        switch (type) {
            case 'asset': return 'Aset';
            case 'liability': return 'Kewajiban';
            case 'equity': return 'Modal';
            case 'revenue': return 'Pendapatan';
            case 'expense': return 'Pengeluaran';
            default: return type;
        }
    };

    return (
        <AppShell>
            <div className="p-6 space-y-8">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold tracking-tight">💳 Chart of Accounts</h1>
                        <p className="text-muted-foreground">
                            Kelola dan monitor semua akun keuangan perusahaan
                        </p>
                    </div>
                    <div className="flex gap-2">
                        <Button variant="outline">📊 Laporan</Button>
                        <Button>➕ Akun Baru</Button>
                    </div>
                </div>

                {/* Accounts by Type */}
                <div className="space-y-6">
                    {Object.entries(accounts).map(([type, accountList]) => (
                        <Card key={type}>
                            <CardHeader>
                                <div className="flex items-center justify-between">
                                    <div className="flex items-center space-x-2">
                                        <span className="text-2xl">{getTypeIcon(type)}</span>
                                        <div>
                                            <CardTitle className="text-xl">{getTypeName(type)}</CardTitle>
                                            <CardDescription>
                                                {accountList.length} akun • Total: {formatCurrency(accountList.reduce((sum, acc) => sum + acc.balance, 0))}
                                            </CardDescription>
                                        </div>
                                    </div>
                                    <Badge className={getTypeColor(type)}>
                                        {getTypeName(type)}
                                    </Badge>
                                </div>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-3">
                                    {accountList.map((account) => (
                                        <div
                                            key={account.id}
                                            className="flex items-center justify-between p-4 rounded-lg border hover:shadow-sm transition-shadow"
                                        >
                                            <div className="flex-1">
                                                <div className="flex items-center space-x-3">
                                                    <div>
                                                        <h3 className="font-semibold text-gray-900">{account.name}</h3>
                                                        <p className="text-sm text-gray-600">
                                                            {account.account_number}
                                                        </p>
                                                        {account.description && (
                                                            <p className="text-xs text-gray-500 mt-1">
                                                                {account.description}
                                                            </p>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div className="flex items-center space-x-4">
                                                <div className="text-right">
                                                    <p className="text-lg font-semibold text-gray-900">
                                                        {formatCurrency(account.balance)}
                                                    </p>
                                                    {account.is_active ? (
                                                        <Badge variant="outline" className="text-xs bg-green-50 text-green-700 border-green-200">
                                                            Aktif
                                                        </Badge>
                                                    ) : (
                                                        <Badge variant="outline" className="text-xs bg-gray-50 text-gray-700 border-gray-200">
                                                            Non-aktif
                                                        </Badge>
                                                    )}
                                                </div>
                                                
                                                <div className="flex space-x-1">
                                                    <Button variant="ghost" size="sm">
                                                        👁️
                                                    </Button>
                                                    <Button variant="ghost" size="sm">
                                                        ✏️
                                                    </Button>
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                {/* Summary Cards */}
                <div className="grid gap-6 md:grid-cols-3">
                    <Card>
                        <CardHeader className="pb-3">
                            <CardTitle className="text-sm font-medium">💰 Total Aset</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {formatCurrency((accounts.asset || []).reduce((sum, acc) => sum + acc.balance, 0))}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                {(accounts.asset || []).length} akun aset
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-3">
                            <CardTitle className="text-sm font-medium">💳 Total Kewajiban</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {formatCurrency((accounts.liability || []).reduce((sum, acc) => sum + acc.balance, 0))}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                {(accounts.liability || []).length} akun kewajiban
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-3">
                            <CardTitle className="text-sm font-medium">🏦 Kekayaan Bersih</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-green-600">
                                {formatCurrency(
                                    (accounts.asset || []).reduce((sum, acc) => sum + acc.balance, 0) -
                                    (accounts.liability || []).reduce((sum, acc) => sum + acc.balance, 0)
                                )}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Aset - Kewajiban
                            </p>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppShell>
    );
}