import React, { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { getAuditLogs } from '../../services/api';
import { Shield, User, Calendar, Filter, Download, Eye } from 'lucide-react';

interface AuditLog {
    id: number;
    user_name: string;
    action: string;
    entity_type: string;
    entity_id: number;
    old_values: string;
    new_values: string;
    ip_address: string;
    created_at: string;
}

const AuditLogs: React.FC = () => {
    const [filters, setFilters] = useState({
        entity_type: '',
        action: '',
        start_date: '',
        end_date: '',
        user_id: '',
    });

    const { data: logs, isLoading } = useQuery<AuditLog[]>({
        queryKey: ['audit-logs', filters],
        queryFn: () => getAuditLogs(filters),
    });

    const getActionBadge = (action: string) => {
        const badges: Record<string, string> = {
            create: 'bg-emerald-100 text-emerald-700',
            update: 'bg-blue-100 text-blue-700',
            delete: 'bg-red-100 text-red-700',
            login_success: 'bg-green-100 text-green-700',
            login_failed: 'bg-red-100 text-red-700',
            logout: 'bg-slate-100 text-slate-700',
        };
        return badges[action] || 'bg-slate-100 text-slate-700';
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleString();
    };

    return (
        <div className="space-y-6">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Audit Logs</h1>
                    <p className="text-slate-500 mt-1">System-wide activity tracking and compliance</p>
                </div>
                <button className="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-medium text-sm hover:bg-primary-700 transition-all">
                    <Download size={16} className="mr-2" />
                    Export Logs
                </button>
            </div>

            {/* Filters */}
            <div className="bg-white rounded-xl border border-slate-200 p-4">
                <div className="flex items-center space-x-4">
                    <Filter size={18} className="text-slate-400" />
                    <div className="flex-1 grid grid-cols-5 gap-4">
                        <div>
                            <label className="block text-xs font-medium text-slate-700 mb-1">Entity Type</label>
                            <select
                                value={filters.entity_type}
                                onChange={(e) => setFilters({ ...filters, entity_type: e.target.value })}
                                className="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            >
                                <option value="">All Types</option>
                                <option value="project">Projects</option>
                                <option value="capital_request">Capital Requests</option>
                                <option value="user">Users</option>
                                <option value="opportunity">Opportunities</option>
                                <option value="investment">Investments</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-medium text-slate-700 mb-1">Action</label>
                            <select
                                value={filters.action}
                                onChange={(e) => setFilters({ ...filters, action: e.target.value })}
                                className="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            >
                                <option value="">All Actions</option>
                                <option value="create">Create</option>
                                <option value="update">Update</option>
                                <option value="delete">Delete</option>
                                <option value="login_success">Login Success</option>
                                <option value="login_failed">Login Failed</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-medium text-slate-700 mb-1">Start Date</label>
                            <input
                                type="date"
                                value={filters.start_date}
                                onChange={(e) => setFilters({ ...filters, start_date: e.target.value })}
                                className="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label className="block text-xs font-medium text-slate-700 mb-1">End Date</label>
                            <input
                                type="date"
                                value={filters.end_date}
                                onChange={(e) => setFilters({ ...filters, end_date: e.target.value })}
                                className="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            />
                        </div>
                        <div className="flex items-end">
                            <button
                                onClick={() => setFilters({ entity_type: '', action: '', start_date: '', end_date: '', user_id: '' })}
                                className="w-full px-4 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm font-medium hover:bg-slate-200 transition-colors"
                            >
                                Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-4 gap-4">
                <div className="bg-white rounded-xl border border-slate-200 p-4">
                    <div className="flex items-center justify-between mb-2">
                        <Shield className="text-blue-600" size={20} />
                        <span className="text-xs font-medium text-blue-600 bg-blue-100 px-2 py-1 rounded">Today</span>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">{logs?.length || 0}</p>
                    <p className="text-sm text-slate-600">Total Events</p>
                </div>
                <div className="bg-white rounded-xl border border-slate-200 p-4">
                    <div className="flex items-center justify-between mb-2">
                        <User className="text-emerald-600" size={20} />
                        <span className="text-xs font-medium text-emerald-600 bg-emerald-100 px-2 py-1 rounded">Active</span>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">
                        {new Set(logs?.map((l: AuditLog) => l.user_name)).size || 0}
                    </p>
                    <p className="text-sm text-slate-600">Active Users</p>
                </div>
                <div className="bg-white rounded-xl border border-slate-200 p-4">
                    <div className="flex items-center justify-between mb-2">
                        <Calendar className="text-purple-600" size={20} />
                        <span className="text-xs font-medium text-purple-600 bg-purple-100 px-2 py-1 rounded">Week</span>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">847</p>
                    <p className="text-sm text-slate-600">This Week</p>
                </div>
                <div className="bg-white rounded-xl border border-slate-200 p-4">
                    <div className="flex items-center justify-between mb-2">
                        <Eye className="text-amber-600" size={20} />
                        <span className="text-xs font-medium text-amber-600 bg-amber-100 px-2 py-1 rounded">Critical</span>
                    </div>
                    <p className="text-2xl font-bold text-slate-900">12</p>
                    <p className="text-sm text-slate-600">Failed Logins</p>
                </div>
            </div>

            {/* Logs Table */}
            <div className="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <div className="overflow-x-auto">
                    <table className="w-full">
                        <thead className="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                    Timestamp
                                </th>
                                <th className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                    User
                                </th>
                                <th className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                    Action
                                </th>
                                <th className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                    Entity
                                </th>
                                <th className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                    IP Address
                                </th>
                                <th className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                    Details
                                </th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-200">
                            {isLoading ? (
                                <tr>
                                    <td colSpan={6} className="px-4 py-12 text-center">
                                        <div className="flex items-center justify-center">
                                            <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600"></div>
                                        </div>
                                    </td>
                                </tr>
                            ) : logs && logs.length > 0 ? (
                                logs.map((log: AuditLog) => (
                                    <tr key={log.id} className="hover:bg-slate-50">
                                        <td className="px-4 py-3 text-sm text-slate-900">
                                            {formatDate(log.created_at)}
                                        </td>
                                        <td className="px-4 py-3 text-sm text-slate-900">
                                            {log.user_name || 'System'}
                                        </td>
                                        <td className="px-4 py-3">
                                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getActionBadge(log.action)}`}>
                                                {log.action}
                                            </span>
                                        </td>
                                        <td className="px-4 py-3 text-sm text-slate-900">
                                            <div>
                                                <p className="font-medium">{log.entity_type}</p>
                                                {log.entity_id && (
                                                    <p className="text-xs text-slate-500">ID: {log.entity_id}</p>
                                                )}
                                            </div>
                                        </td>
                                        <td className="px-4 py-3 text-sm text-slate-600">
                                            {log.ip_address}
                                        </td>
                                        <td className="px-4 py-3">
                                            <button className="text-primary-600 hover:text-primary-700 text-sm font-medium">
                                                View
                                            </button>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan={6} className="px-4 py-12 text-center text-slate-500">
                                        No audit logs found
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

export default AuditLogs;
