import React from 'react';
import {
    Building2,
    MapPin,
    TrendingUp,
    CheckCircle2,
    Clock,
    ArrowUpRight,
    Filter,
    Plus
} from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import { getInvestments } from '../../services/api';

interface Investment {
    id: string;
    name: string;
    type: string;
    sector?: string;
    location?: string;
    status: string;
    amount: string;
    expected_roi?: string;
}

import { useNavigate } from 'react-router-dom';

const InvestmentList: React.FC = () => {
    const navigate = useNavigate();
    const { data: investments = [], isLoading, error } = useQuery({
        queryKey: ['investments'],
        queryFn: getInvestments
    });

    if (isLoading) {
        return <div className="flex items-center justify-center h-64">Loading investments...</div>;
    }

    if (error) {
        return <div className="flex items-center justify-center h-64 text-red-600">Error loading investments</div>;
    }

    return (
        <div className="space-y-6">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Investment Initiatives</h1>
                    <p className="text-slate-500 mt-1">Portfolio management of equity, debt, and strategic investments</p>
                </div>
                <button
                    onClick={() => navigate('/investments/create')}
                    className="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-bold text-sm hover:bg-primary-700 shadow-md transition-all"
                >
                    <Plus size={18} className="mr-2" />
                    New Investment
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {[
                    { label: 'Total Invested', value: '$45.2M', detail: 'Across 8 assets', icon: TrendingUp, color: 'text-blue-600' },
                    { label: 'Average ROI', value: '12.4%', detail: '+1.2% from LY', icon: ArrowUpRight, color: 'text-emerald-600' },
                    { label: 'Active DD', value: '3', detail: 'Items pending review', icon: Clock, color: 'text-amber-600' },
                    { label: 'Pending Approvals', value: '2', detail: 'Board level', icon: CheckCircle2, color: 'text-indigo-600' },
                ].map((s, idx) => (
                    <div key={idx} className="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                        <div className="flex items-center justify-between mb-3">
                            <span className="text-xs font-bold text-slate-500 uppercase tracking-wider">{s.label}</span>
                            <s.icon size={18} className={s.color} />
                        </div>
                        <p className="text-2xl font-bold text-slate-900">{s.value}</p>
                        <p className="text-xs text-slate-400 font-medium mt-1">{s.detail}</p>
                    </div>
                ))}
            </div>

            <div className="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div className="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h2 className="font-bold text-slate-900">Portfolio Assets</h2>
                    <div className="flex items-center space-x-3">
                        <button className="p-2 text-slate-500 hover:bg-white hover:shadow-sm rounded-lg border border-transparent hover:border-slate-200 transition-all">
                            <Filter size={18} />
                        </button>
                        <select className="bg-transparent border border-slate-200 rounded-lg py-1.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 outline-none">
                            <option>All Assets</option>
                            <option>Equity</option>
                            <option>Debt</option>
                            <option>JV</option>
                        </select>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full text-left">
                        <thead className="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th className="px-8 py-4 font-semibold">Asset Name</th>
                                <th className="px-8 py-4 font-semibold">Type & Sector</th>
                                <th className="px-8 py-4 font-semibold">Status</th>
                                <th className="px-8 py-4 font-semibold">Investment</th>
                                <th className="px-8 py-4 font-semibold text-right">ROI</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100">
                            {investments.map((inv: Investment) => (
                                <tr
                                    key={inv.id}
                                    onClick={() => navigate(`/investments/${inv.id}`)}
                                    className="hover:bg-slate-50 transition-colors group cursor-pointer"
                                >
                                    <td className="px-8 py-5">
                                        <div className="flex items-center space-x-3">
                                            <div className="h-10 w-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500 group-hover:bg-primary-50 group-hover:text-primary-600 transition-colors">
                                                <Building2 size={20} />
                                            </div>
                                            <div>
                                                <p className="text-sm font-bold text-slate-900">{inv.name}</p>
                                                <p className="text-xs text-slate-500 mt-1 flex items-center">
                                                    <MapPin size={12} className="mr-1" /> {inv.location}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-8 py-5">
                                        <p className="text-sm font-medium text-slate-700">{inv.type}</p>
                                        <p className="text-xs text-slate-500 mt-1">{inv.sector}</p>
                                    </td>
                                    <td className="px-8 py-5">
                                        <span className={`inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold ${inv.status === 'Invested' ? 'bg-emerald-50 text-emerald-700' :
                                            inv.status === 'Under DD' ? 'bg-amber-50 text-amber-700' :
                                                inv.status === 'Approved' ? 'bg-indigo-50 text-indigo-700' : 'bg-slate-100 text-slate-600'
                                            }`}>
                                            {inv.status}
                                        </span>
                                    </td>
                                    <td className="px-8 py-5">
                                        <p className="text-sm font-bold text-slate-900">{inv.amount}</p>
                                        <p className="text-[10px] text-slate-400 font-bold uppercase mt-1">Sector: {inv.sector || 'N/A'}</p>
                                    </td>
                                    <td className="px-8 py-5 text-right">
                                        <div className="inline-flex items-center font-bold text-sm text-slate-500">
                                            {inv.expected_roi || 'N/A'}
                                            {inv.expected_roi && inv.expected_roi.startsWith('+') && <ArrowUpRight size={14} className="ml-1" />}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div >
    );
};

export default InvestmentList;
