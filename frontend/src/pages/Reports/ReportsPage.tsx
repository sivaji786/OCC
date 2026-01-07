import React, { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { getProjectProfitability, getDepartmentSpend } from '../../services/api';
import { Card, LoadingSpinner } from '../../components/common';
import {
    BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer,
    PieChart, Pie, Cell
} from 'recharts';
import { TrendingUp, Settings } from 'lucide-react';

const COLORS = ['#0088FE', '#00C49F', '#FFBB28', '#FF8042', '#8884d8'];

const ReportsPage: React.FC = () => {
    const [activeTab, setActiveTab] = useState<'profitability' | 'spend'>('profitability');

    const { data: profitabilityData, isLoading: loadingProfit } = useQuery({
        queryKey: ['reports-profitability'],
        queryFn: getProjectProfitability
    });

    const { data: spendData, isLoading: loadingSpend } = useQuery({
        queryKey: ['reports-spend'],
        queryFn: getDepartmentSpend
    });

    if (loadingProfit || loadingSpend) return <LoadingSpinner text="Loading reports..." />;

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Advanced Reports</h1>
                    <p className="text-slate-500">Analytics and insights for Projects and Departments</p>
                </div>
                <div className="flex space-x-2 bg-white p-1 rounded-lg border border-slate-200">
                    <button
                        onClick={() => setActiveTab('profitability')}
                        className={`px-4 py-2 rounded-md text-sm font-medium transition-colors ${activeTab === 'profitability'
                            ? 'bg-primary-50 text-primary-700'
                            : 'text-slate-600 hover:bg-slate-50'
                            }`}
                    >
                        Project Profitability
                    </button>
                    <button
                        onClick={() => setActiveTab('spend')}
                        className={`px-4 py-2 rounded-md text-sm font-medium transition-colors ${activeTab === 'spend'
                            ? 'bg-primary-50 text-primary-700'
                            : 'text-slate-600 hover:bg-slate-50'
                            }`}
                    >
                        Department Spend
                    </button>
                </div>
            </div>

            {activeTab === 'profitability' && (
                <div className="space-y-6">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <Card className="p-6">
                            <h3 className="text-lg font-bold text-slate-800 mb-4">Revenue vs Cost</h3>
                            <div className="h-80 w-full">
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={profitabilityData}>
                                        <CartesianGrid strokeDasharray="3 3" />
                                        <XAxis dataKey="code" />
                                        <YAxis />
                                        <Tooltip formatter={(value: any) => `$${Number(value).toLocaleString()}`} />
                                        <Legend />
                                        <Bar dataKey="revenue" fill="#10b981" name="Revenue" />
                                        <Bar dataKey="cost" fill="#ef4444" name="Cost" />
                                    </BarChart>
                                </ResponsiveContainer>
                            </div>
                        </Card>

                        <Card className="p-6">
                            <h3 className="text-lg font-bold text-slate-800 mb-4">Profit Margin %</h3>
                            <div className="h-80 w-full">
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={profitabilityData} layout="vertical">
                                        <CartesianGrid strokeDasharray="3 3" />
                                        <XAxis type="number" unit="%" />
                                        <YAxis dataKey="code" type="category" width={80} />
                                        <Tooltip formatter={(value) => `${Number(value).toFixed(1)}%`} />
                                        <Bar dataKey="margin_percentage" fill="#3b82f6" name="Margin %" />
                                    </BarChart>
                                </ResponsiveContainer>
                            </div>
                        </Card>
                    </div>

                    <Card className="overflow-hidden">
                        <div className="overflow-x-auto">
                            <table className="w-full text-sm text-left">
                                <thead className="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                                    <tr>
                                        <th className="px-6 py-3">Project Code</th>
                                        <th className="px-6 py-3">Name</th>
                                        <th className="px-6 py-3 text-right">Revenue</th>
                                        <th className="px-6 py-3 text-right">Cost</th>
                                        <th className="px-6 py-3 text-right">Profit</th>
                                        <th className="px-6 py-3 text-right">Margin</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100">
                                    {profitabilityData?.map((item: any) => (
                                        <tr key={item.id} className="hover:bg-slate-50">
                                            <td className="px-6 py-3 font-medium text-slate-900">{item.code}</td>
                                            <td className="px-6 py-3 text-slate-600">{item.name}</td>
                                            <td className="px-6 py-3 text-right text-emerald-600 font-medium">
                                                ${parseFloat(item.revenue).toLocaleString()}
                                            </td>
                                            <td className="px-6 py-3 text-right text-red-500 font-medium">
                                                ${parseFloat(item.cost).toLocaleString()}
                                            </td>
                                            <td className={`px-6 py-3 text-right font-bold ${item.profit >= 0 ? 'text-slate-900' : 'text-red-600'}`}>
                                                ${parseFloat(item.profit).toLocaleString()}
                                            </td>
                                            <td className="px-6 py-3 text-right">
                                                <span className={`inline-flex px-2 py-0.5 rounded text-xs font-bold ${parseFloat(item.margin_percentage) > 20
                                                    ? 'bg-emerald-100 text-emerald-800'
                                                    : parseFloat(item.margin_percentage) > 0
                                                        ? 'bg-blue-100 text-blue-800'
                                                        : 'bg-red-100 text-red-800'
                                                    }`}>
                                                    {parseFloat(item.margin_percentage).toFixed(1)}%
                                                </span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </Card>
                </div>
            )}

            {activeTab === 'spend' && (
                <div className="space-y-6">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <Card className="p-6">
                            <h3 className="text-lg font-bold text-slate-800 mb-4">Spend by Department</h3>
                            <div className="h-80 w-full flex justify-center">
                                <ResponsiveContainer width="100%" height="100%">
                                    <PieChart>
                                        <Pie
                                            data={spendData}
                                            dataKey="total_spend"
                                            nameKey="department_name"
                                            cx="50%"
                                            cy="50%"
                                            outerRadius={100}
                                            label={({ name, percent }) => `${name} ${(percent * 100).toFixed(0)}%`}
                                        >
                                            {spendData?.map((entry: any, index: number) => (
                                                <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                                            ))}
                                        </Pie>
                                        <Tooltip formatter={(value) => `$${Number(value).toLocaleString()}`} />
                                    </PieChart>
                                </ResponsiveContainer>
                            </div>
                        </Card>
                        <Card className="p-6">
                            <h3 className="text-lg font-bold text-slate-800 mb-4">Spend Details</h3>
                            <table className="w-full text-sm text-left">
                                <thead className="bg-slate-50 text-slate-500 font-medium border-b border-slate-200">
                                    <tr>
                                        <th className="px-6 py-3">Department</th>
                                        <th className="px-6 py-3 text-right">Expense Count</th>
                                        <th className="px-6 py-3 text-right">Total Spend</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-100">
                                    {spendData?.map((item: any, idx: number) => (
                                        <tr key={idx} className="hover:bg-slate-50">
                                            <td className="px-6 py-3 font-medium text-slate-900">{item.department_name}</td>
                                            <td className="px-6 py-3 text-right text-slate-600">{item.expense_count}</td>
                                            <td className="px-6 py-3 text-right font-bold text-slate-900">
                                                ${parseFloat(item.total_spend).toLocaleString()}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </Card>
                    </div>
                </div>
            )}
        </div>
    );
};

export default ReportsPage;
