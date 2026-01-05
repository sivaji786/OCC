import React from 'react';
import {
    Users,
    Briefcase,
    Target,
    TrendingUp,
    AlertCircle,
    Clock,
    ArrowUpRight,
    ArrowDownRight
} from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import { getDashboardStats } from '../services/api';

const Dashboard: React.FC = () => {
    const { data: statsData, isLoading, error } = useQuery({
        queryKey: ['dashboardStats'],
        queryFn: getDashboardStats,
    });

    if (isLoading) {
        return (
            <div className="flex items-center justify-center h-64">
                <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div>
            </div>
        );
    }

    if (error) {
        return (
            <div className="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg">
                Error loading dashboard stats. Please try again later.
            </div>
        );
    }

    const statCards = [
        { name: 'Active Projects', value: statsData?.active_projects || '0', icon: Briefcase, color: 'text-blue-600', bg: 'bg-blue-50', change: '+2', changeType: 'increase' },
        { name: 'Pipeline Value', value: statsData?.pipeline_label || '$0', icon: Target, color: 'text-emerald-600', bg: 'bg-emerald-50', change: '+12%', changeType: 'increase' },
        { name: 'Investments', value: statsData?.total_investments || '0', icon: TrendingUp, color: 'text-indigo-600', bg: 'bg-indigo-50', change: 'Stable', changeType: 'neutral' },
        { name: 'Open Issues', value: statsData?.open_issues || '0', icon: AlertCircle, color: 'text-amber-600', bg: 'bg-amber-50', change: '-3', changeType: 'decrease' },
    ];

    return (
        <div className="space-y-8">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Portfolio Dashboard</h1>
                    <p className="text-slate-500 mt-1">Operational Overview for Strategy Execution</p>
                </div>
                <div className="text-sm font-medium text-slate-500 bg-white px-4 py-2 rounded-lg border border-slate-200">
                    Last updated: Just now
                </div>
            </div>

            {/* Stats Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                {statCards.map((stat) => (
                    <div key={stat.name} className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
                        <div className="flex items-center justify-between">
                            <div className={`${stat.bg} p-3 rounded-lg`}>
                                <stat.icon className={stat.color} size={24} />
                            </div>
                            <div className={`flex items-center text-xs font-medium ${stat.changeType === 'increase' ? 'text-emerald-600' :
                                    stat.changeType === 'decrease' ? 'text-red-600' : 'text-slate-500'
                                }`}>
                                {stat.change}
                                {stat.changeType === 'increase' && <ArrowUpRight size={14} className="ml-1" />}
                                {stat.changeType === 'decrease' && <ArrowDownRight size={14} className="ml-1" />}
                            </div>
                        </div>
                        <div className="mt-4">
                            <h3 className="text-slate-500 text-sm font-medium">{stat.name}</h3>
                            <p className="text-2xl font-bold text-slate-900 mt-1">{stat.value}</p>
                        </div>
                    </div>
                ))}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {/* Recent Projects Table */}
                <div className="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm">
                    <div className="p-6 border-b border-slate-100 flex items-center justify-between hover:bg-slate-50/50 transition-colors">
                        <h2 className="font-bold text-slate-900">Active Projects Highlights</h2>
                        <button className="text-primary-600 text-sm font-semibold hover:text-primary-700">View all</button>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left">
                            <thead className="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th className="px-6 py-3 font-semibold">Project Name</th>
                                    <th className="px-6 py-3 font-semibold">Status</th>
                                    <th className="px-6 py-3 font-semibold">Progress</th>
                                    <th className="px-6 py-3 font-semibold">Budget</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100">
                                {statsData?.recent_projects?.map((row: any) => (
                                    <tr key={row.id} className="hover:bg-slate-50 transition-colors">
                                        <td className="px-6 py-4">
                                            <p className="text-sm font-semibold text-slate-900">{row.name}</p>
                                            <p className="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">{row.code}</p>
                                        </td>
                                        <td className="px-6 py-4">
                                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider ${row.status === 'In Progress' ? 'bg-emerald-50 text-emerald-700' :
                                                    row.status === 'On Hold' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600'
                                                }`}>
                                                {row.status}
                                            </span>
                                        </td>
                                        <td className="px-6 py-4">
                                            <div className="w-full bg-slate-100 rounded-full h-1.5 max-w-[100px]">
                                                <div className={`h-1.5 rounded-full ${row.percent_complete > 70 ? 'bg-emerald-500' :
                                                        row.percent_complete > 40 ? 'bg-blue-500' : 'bg-amber-500'
                                                    }`} style={{ width: `${row.percent_complete}%` }}></div>
                                            </div>
                                            <span className="text-[10px] text-slate-400 font-bold mt-1 block">{row.percent_complete}% complete</span>
                                        </td>
                                        <td className="px-6 py-4 font-bold text-slate-700 text-sm">
                                            ${numberFormat(row.current_budget)}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Action Items / Notifications */}
                <div className="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div className="p-6 border-b border-slate-100">
                        <h2 className="font-bold text-slate-900">Action Items</h2>
                    </div>
                    <div className="divide-y divide-slate-100 flex-1">
                        {[
                            { title: 'Project Charter Approval', due: 'In 2 hours', type: 'critical', icon: Clock },
                            { title: 'Weekly Risk Review', due: 'Tomorrow', type: 'normal', icon: Briefcase },
                            { title: 'New Supplier Onboarding', due: 'Jan 10', type: 'normal', icon: Users },
                            { title: 'Investment Exit Analysis', due: 'Jan 15', type: 'low', icon: TrendingUp },
                        ].map((item, idx) => (
                            <div key={idx} className="p-4 flex items-start space-x-4 hover:bg-slate-50 transition-colors cursor-pointer group">
                                <div className={`mt-1 p-1.5 rounded-lg transition-colors ${item.type === 'critical' ? 'bg-red-50 text-red-600 group-hover:bg-red-100' : 'bg-slate-50 text-slate-500 group-hover:bg-slate-100'
                                    }`}>
                                    <item.icon size={16} />
                                </div>
                                <div>
                                    <h4 className="text-sm font-bold text-slate-900 group-hover:text-primary-600 transition-colors">{item.title}</h4>
                                    <p className="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1">
                                        Due {item.due}
                                    </p>
                                </div>
                            </div>
                        ))}
                    </div>
                    <div className="p-4 bg-slate-50 text-center border-t border-slate-100">
                        <button className="text-xs font-bold text-slate-500 hover:text-slate-700 transition-colors">See all tasks</button>
                    </div>
                </div>
            </div>
        </div>
    );
};

// Helper for numbers
const numberFormat = (num: number) => {
    if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
    if (num >= 1000) return (num / 1000).toFixed(0) + 'K';
    return num.toString();
};

export default Dashboard;
