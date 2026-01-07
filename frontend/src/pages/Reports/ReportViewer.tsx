import React, { useState } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import {
    ArrowLeft,
    Download,
    Filter,
    RefreshCw,
    Table as TableIcon
} from 'lucide-react';
import {
    getProjectProfitability,
    getDepartmentSpend,
    getBudgetVariance,
    getCashFlow,
    getInvestmentPerformance,
    getResourceUtilization,
    getCapitalAllocation,
    getFinancialStatements
} from '../../services/api';
import { BarChart, Bar, LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';

const ReportViewer: React.FC = () => {
    const { reportId } = useParams<{ reportId: string }>();
    const navigate = useNavigate();
    const [filters, setFilters] = useState({
        start_date: '',
        end_date: '',
        fiscal_year: new Date().getFullYear().toString(),
        period: ''
    });

    const reportConfig: Record<string, any> = {
        'project-profitability': {
            title: 'Project Profitability Report',
            fetchFn: () => getProjectProfitability(filters),
            chartType: 'bar'
        },
        'department-spend': {
            title: 'Department Spend Analysis',
            fetchFn: () => getDepartmentSpend(filters),
            chartType: 'bar'
        },
        'budget-variance': {
            title: 'Budget Variance Report',
            fetchFn: () => getBudgetVariance(filters),
            chartType: 'bar'
        },
        'cash-flow': {
            title: 'Cash Flow Statement',
            fetchFn: () => getCashFlow(filters),
            chartType: 'bar'
        },
        'investment-performance': {
            title: 'Investment Performance Report',
            fetchFn: () => getInvestmentPerformance(filters),
            chartType: 'line'
        },
        'resource-utilization': {
            title: 'Resource Utilization Report',
            fetchFn: () => getResourceUtilization(filters),
            chartType: 'bar'
        },
        'capital-allocation': {
            title: 'Capital Allocation Report',
            fetchFn: () => getCapitalAllocation(),
            chartType: 'pie'
        },
        'financial-statements': {
            title: 'Financial Statements',
            fetchFn: () => getFinancialStatements(filters),
            chartType: 'table'
        },
    };

    const config = reportConfig[reportId || ''];
    const { data, isLoading, refetch } = useQuery<any>({
        queryKey: ['report', reportId, filters],
        queryFn: config?.fetchFn,
        enabled: !!config
    });

    const handleExport = (format: 'pdf' | 'excel' | 'csv') => {
        // TODO: Implement export functionality
        console.log(`Exporting as ${format}`);
    };

    if (!config) {
        return <div className="text-center py-12">Report not found</div>;
    }

    return (
        <div className="space-y-6">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div className="flex items-center space-x-4">
                    <button
                        onClick={() => navigate('/reports')}
                        className="p-2 hover:bg-slate-100 rounded-lg transition-colors"
                    >
                        <ArrowLeft size={20} />
                    </button>
                    <div>
                        <h1 className="text-2xl font-bold text-slate-900">{config.title}</h1>
                        <p className="text-slate-500 text-sm mt-1">
                            Generated on {new Date().toLocaleDateString()}
                        </p>
                    </div>
                </div>
                <div className="flex items-center space-x-3">
                    <button
                        onClick={() => refetch()}
                        className="inline-flex items-center px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg font-medium text-sm hover:bg-slate-50 transition-all"
                    >
                        <RefreshCw size={16} className="mr-2" />
                        Refresh
                    </button>
                    <div className="relative group">
                        <button className="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-medium text-sm hover:bg-primary-700 transition-all">
                            <Download size={16} className="mr-2" />
                            Export
                        </button>
                        <div className="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-10">
                            <button
                                onClick={() => handleExport('pdf')}
                                className="w-full text-left px-4 py-2 hover:bg-slate-50 text-sm"
                            >
                                Export as PDF
                            </button>
                            <button
                                onClick={() => handleExport('excel')}
                                className="w-full text-left px-4 py-2 hover:bg-slate-50 text-sm"
                            >
                                Export as Excel
                            </button>
                            <button
                                onClick={() => handleExport('csv')}
                                className="w-full text-left px-4 py-2 hover:bg-slate-50 text-sm"
                            >
                                Export as CSV
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {/* Filters */}
            <div className="bg-white rounded-xl border border-slate-200 p-4">
                <div className="flex items-center space-x-4">
                    <Filter size={18} className="text-slate-400" />
                    <div className="flex-1 grid grid-cols-4 gap-4">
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
                        <div>
                            <label className="block text-xs font-medium text-slate-700 mb-1">Fiscal Year</label>
                            <select
                                value={filters.fiscal_year}
                                onChange={(e) => setFilters({ ...filters, fiscal_year: e.target.value })}
                                className="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            >
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-medium text-slate-700 mb-1">Period</label>
                            <select
                                value={filters.period}
                                onChange={(e) => setFilters({ ...filters, period: e.target.value })}
                                className="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm"
                            >
                                <option value="">All Periods</option>
                                <option value="Q1">Q1</option>
                                <option value="Q2">Q2</option>
                                <option value="Q3">Q3</option>
                                <option value="Q4">Q4</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {/* Content */}
            {isLoading ? (
                <div className="flex items-center justify-center h-64">
                    <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
                </div>
            ) : (
                <div className="space-y-6">
                    {/* Summary Cards */}
                    {data?.summary && (
                        <div className="grid grid-cols-4 gap-4">
                            {Object.entries(data.summary).map(([key, value]: [string, any]) => (
                                <div key={key} className="bg-white rounded-xl border border-slate-200 p-4">
                                    <p className="text-xs font-medium text-slate-600 uppercase mb-1">
                                        {key.replace(/_/g, ' ')}
                                    </p>
                                    <p className="text-2xl font-bold text-slate-900">
                                        {typeof value === 'number' ? value.toLocaleString() : value}
                                    </p>
                                </div>
                            ))}
                        </div>
                    )}

                    {/* Chart */}
                    {config.chartType !== 'table' && data?.data && (
                        <div className="bg-white rounded-xl border border-slate-200 p-6">
                            <h3 className="text-lg font-bold text-slate-900 mb-4">Visualization</h3>
                            <ResponsiveContainer width="100%" height={400}>
                                {config.chartType === 'bar' && (
                                    <BarChart data={data.data}>
                                        <CartesianGrid strokeDasharray="3 3" />
                                        <XAxis dataKey="name" />
                                        <YAxis />
                                        <Tooltip />
                                        <Legend />
                                        <Bar dataKey={Object.keys(data.data[0] || {}).find(k => k !== 'name' && k !== 'id')} fill="#3b82f6" />
                                    </BarChart>
                                )}
                                {config.chartType === 'line' && (
                                    <LineChart data={data.data}>
                                        <CartesianGrid strokeDasharray="3 3" />
                                        <XAxis dataKey="period" />
                                        <YAxis />
                                        <Tooltip />
                                        <Legend />
                                        <Line type="monotone" dataKey="roi" stroke="#3b82f6" strokeWidth={2} />
                                    </LineChart>
                                )}
                            </ResponsiveContainer>
                        </div>
                    )}

                    {/* Data Table */}
                    <div className="bg-white rounded-xl border border-slate-200 overflow-hidden">
                        <div className="p-4 border-b border-slate-200 flex items-center justify-between">
                            <h3 className="text-lg font-bold text-slate-900">Data</h3>
                            <TableIcon size={20} className="text-slate-400" />
                        </div>
                        <div className="overflow-x-auto">
                            <table className="w-full">
                                <thead className="bg-slate-50">
                                    <tr>
                                        {data?.data && data.data.length > 0 && Object.keys(data.data[0]).map((key) => (
                                            <th key={key} className="px-4 py-3 text-left text-xs font-medium text-slate-700 uppercase tracking-wider">
                                                {key.replace(/_/g, ' ')}
                                            </th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200">
                                    {data?.data?.map((row: any, idx: number) => (
                                        <tr key={idx} className="hover:bg-slate-50">
                                            {Object.values(row).map((value: any, i) => (
                                                <td key={i} className="px-4 py-3 text-sm text-slate-900">
                                                    {typeof value === 'number' ? value.toLocaleString() : value}
                                                </td>
                                            ))}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default ReportViewer;
