import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend,
} from 'chart.js';
import { Bar } from 'react-chartjs-2';
import { Plus, Building2, Wallet, ArrowUpCircle, ArrowDownCircle } from 'lucide-react';

ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend
);

const TreasuryDashboard: React.FC = () => {
    const queryClient = useQueryClient();
    const { data: position } = useQuery({ queryKey: ['cash-position'], queryFn: api.getCashPosition });
    const { data: accounts } = useQuery({ queryKey: ['bank-accounts'], queryFn: api.getBankAccounts });

    const [isModalOpen, setIsModalOpen] = useState(false);
    const [newAccount, setNewAccount] = useState({
        name: '',
        bank_name: '',
        account_number: '',
        currency: 'USD',
        opening_balance: 0
    });

    const createMutation = useMutation({
        mutationFn: api.createBankAccount,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['bank-accounts'] });
            queryClient.invalidateQueries({ queryKey: ['cash-position'] });
            setIsModalOpen(false);
            setNewAccount({ name: '', bank_name: '', account_number: '', currency: 'USD', opening_balance: 0 });
        }
    });

    const handleCreate = (e: React.FormEvent) => {
        e.preventDefault();
        createMutation.mutate({
            ...newAccount,
            current_balance: newAccount.opening_balance,
            status: 'Active'
        });
    };

    const chartData = {
        labels: position?.history?.map((h: any) => h.name) || [],
        datasets: [
            {
                label: 'Inflows',
                data: position?.history?.map((h: any) => h.inflows) || [],
                backgroundColor: 'rgba(34, 197, 94, 0.6)',
            },
            {
                label: 'Outflows',
                data: position?.history?.map((h: any) => h.outflows) || [],
                backgroundColor: 'rgba(239, 68, 68, 0.6)',
            },
        ],
    };

    const options = {
        responsive: true,
        plugins: {
            legend: {
                position: 'top' as const,
            },
            title: {
                display: true,
                text: 'Cash Flow Trends (Last 6 Months)',
            },
        },
    };

    return (
        <div className="p-6 space-y-6">
            <div className="flex justify-between items-center">
                <h1 className="text-2xl font-bold text-gray-800">Treasury & Cash Flow</h1>
                <button
                    onClick={() => setIsModalOpen(true)}
                    className="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                >
                    <Plus size={20} />
                    Add Bank Account
                </button>
            </div>

            {/* KPI Cards */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <div className="flex items-center gap-4">
                        <div className="p-3 bg-green-100 rounded-lg">
                            <Wallet className="text-green-600" size={24} />
                        </div>
                        <div>
                            <p className="text-sm text-gray-500">Total Liquidity</p>
                            <h3 className="text-2xl font-bold text-gray-900">
                                ${position?.total_balance_base?.toLocaleString() || '0.00'}
                            </h3>
                        </div>
                    </div>
                </div>
                {/* Placeholder Cards for Run Rate / etc if needed */}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Chart Section */}
                <div className="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <Bar options={options} data={chartData} />
                </div>

                {/* Accounts List (Brief) */}
                <div className="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 className="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <Building2 size={20} />
                        Bank Accounts
                    </h3>
                    <div className="space-y-4">
                        {accounts?.map((acc: any) => (
                            <div key={acc.id} className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p className="font-medium text-gray-900">{acc.bank_name}</p>
                                    <p className="text-xs text-gray-500">{acc.account_number}</p>
                                </div>
                                <div className="text-right">
                                    <p className="font-bold text-gray-900">
                                        {Number(acc.current_balance).toLocaleString()} {acc.currency}
                                    </p>
                                    <span className={`text-xs px-2 py-0.5 rounded-full ${acc.status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'}`}>
                                        {acc.status}
                                    </span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>

            {/* Modal */}
            {isModalOpen && (
                <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
                        <h2 className="text-xl font-bold mb-4">Add Bank Account</h2>
                        <form onSubmit={handleCreate} className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Account Name</label>
                                <input required type="text" className="w-full border rounded p-2" value={newAccount.name} onChange={e => setNewAccount({ ...newAccount, name: e.target.value })} placeholder="e.g. Operating Account" />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Bank Name</label>
                                <input required type="text" className="w-full border rounded p-2" value={newAccount.bank_name} onChange={e => setNewAccount({ ...newAccount, bank_name: e.target.value })} placeholder="e.g. Chase" />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-gray-700">Account Number</label>
                                <input required type="text" className="w-full border rounded p-2" value={newAccount.account_number} onChange={e => setNewAccount({ ...newAccount, account_number: e.target.value })} />
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Currency</label>
                                    <select className="w-full border rounded p-2" value={newAccount.currency} onChange={e => setNewAccount({ ...newAccount, currency: e.target.value })}>
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-gray-700">Opening Balance</label>
                                    <input required type="number" step="0.01" className="w-full border rounded p-2" value={newAccount.opening_balance} onChange={e => setNewAccount({ ...newAccount, opening_balance: parseFloat(e.target.value) })} />
                                </div>
                            </div>
                            <div className="flex justify-end gap-3 mt-6">
                                <button type="button" onClick={() => setIsModalOpen(false)} className="text-gray-600 hover:text-gray-800">Cancel</button>
                                <button type="submit" className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create Account</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
};
export default TreasuryDashboard;
