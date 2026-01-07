import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
    TrendingUp,
    DollarSign,
    PieChart,
    BarChart3,
    Activity,
    Users,
    Briefcase,
    FileText,
    Download,
    Calendar,
    ChevronRight
} from 'lucide-react';

interface ReportCard {
    id: string;
    name: string;
    description: string;
    icon: any;
    category: string;
    endpoint: string;
}

const Reports: React.FC = () => {
    const navigate = useNavigate();
    const [selectedCategory, setSelectedCategory] = useState<string>('all');

    const reportCategories = [
        { id: 'all', name: 'All Reports' },
        { id: 'financial', name: 'Financial' },
        { id: 'operational', name: 'Operational' },
        { id: 'strategic', name: 'Strategic' },
    ];

    const reports: ReportCard[] = [
        {
            id: 'project-profitability',
            name: 'Project Profitability',
            description: 'Analyze revenue vs cost by project with margin analysis',
            icon: TrendingUp,
            category: 'operational',
            endpoint: '/reports/project-profitability'
        },
        {
            id: 'department-spend',
            name: 'Department Spend Analysis',
            description: 'Track spending by department with budget comparison',
            icon: Users,
            category: 'financial',
            endpoint: '/reports/department-spend'
        },
        {
            id: 'budget-variance',
            name: 'Budget Variance',
            description: 'Compare budgeted vs actual amounts by account',
            icon: BarChart3,
            category: 'financial',
            endpoint: '/reports/budget-variance'
        },
        {
            id: 'cash-flow',
            name: 'Cash Flow Statement',
            description: 'Operating, investing, and financing activities',
            icon: DollarSign,
            category: 'financial',
            endpoint: '/reports/cash-flow'
        },
        {
            id: 'investment-performance',
            name: 'Investment Performance',
            description: 'ROI trends and portfolio performance metrics',
            icon: Activity,
            category: 'strategic',
            endpoint: '/reports/investment-performance'
        },
        {
            id: 'resource-utilization',
            name: 'Resource Utilization',
            description: 'Track resource hours, costs, and project allocations',
            icon: Users,
            category: 'operational',
            endpoint: '/reports/resource-utilization'
        },
        {
            id: 'capital-allocation',
            name: 'Capital Allocation',
            description: 'Pool allocation percentages and availability',
            icon: PieChart,
            category: 'strategic',
            endpoint: '/reports/capital-allocation'
        },
        {
            id: 'financial-statements',
            name: 'Financial Statements',
            description: 'Balance sheet and account balances',
            icon: FileText,
            category: 'financial',
            endpoint: '/reports/financial-statements'
        },
    ];

    const filteredReports = selectedCategory === 'all'
        ? reports
        : reports.filter(r => r.category === selectedCategory);

    return (
        <div className="space-y-6">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Reports & Analytics</h1>
                    <p className="text-slate-500 mt-1">Generate insights and export data</p>
                </div>
                <button className="inline-flex items-center px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg font-medium text-sm hover:bg-slate-50 shadow-sm transition-all">
                    <Calendar size={18} className="mr-2" />
                    Scheduled Reports
                </button>
            </div>

            {/* Category Filter */}
            <div className="flex space-x-2 border-b border-slate-200">
                {reportCategories.map((category) => (
                    <button
                        key={category.id}
                        onClick={() => setSelectedCategory(category.id)}
                        className={`px-4 py-2 text-sm font-medium transition-colors border-b-2 ${selectedCategory === category.id
                                ? 'border-primary-600 text-primary-600'
                                : 'border-transparent text-slate-600 hover:text-slate-900'
                            }`}
                    >
                        {category.name}
                    </button>
                ))}
            </div>

            {/* Reports Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {filteredReports.map((report) => (
                    <div
                        key={report.id}
                        onClick={() => navigate(`/reports/${report.id}`)}
                        className="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg hover:border-primary-200 transition-all cursor-pointer group"
                    >
                        <div className="flex items-start justify-between mb-4">
                            <div className={`p-3 rounded-lg bg-primary-50 text-primary-600 group-hover:bg-primary-100 transition-colors`}>
                                <report.icon size={24} />
                            </div>
                            <ChevronRight size={20} className="text-slate-400 group-hover:text-primary-600 transition-colors" />
                        </div>
                        <h3 className="text-lg font-bold text-slate-900 mb-2 group-hover:text-primary-600 transition-colors">
                            {report.name}
                        </h3>
                        <p className="text-sm text-slate-600 mb-4">
                            {report.description}
                        </p>
                        <div className="flex items-center text-xs text-slate-500">
                            <span className="px-2 py-1 bg-slate-100 rounded-md capitalize">
                                {report.category}
                            </span>
                        </div>
                    </div>
                ))}
            </div>

            {/* Quick Stats */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div className="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
                    <div className="flex items-center justify-between mb-2">
                        <Briefcase className="text-blue-600" size={24} />
                        <span className="text-xs font-medium text-blue-600 bg-blue-200 px-2 py-1 rounded">This Month</span>
                    </div>
                    <p className="text-2xl font-bold text-blue-900 mb-1">24</p>
                    <p className="text-sm text-blue-700">Reports Generated</p>
                </div>

                <div className="bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl p-6 border border-emerald-200">
                    <div className="flex items-center justify-between mb-2">
                        <Download className="text-emerald-600" size={24} />
                        <span className="text-xs font-medium text-emerald-600 bg-emerald-200 px-2 py-1 rounded">Last 7 Days</span>
                    </div>
                    <p className="text-2xl font-bold text-emerald-900 mb-1">12</p>
                    <p className="text-sm text-emerald-700">Exports Downloaded</p>
                </div>

                <div className="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                    <div className="flex items-center justify-between mb-2">
                        <Calendar className="text-purple-600" size={24} />
                        <span className="text-xs font-medium text-purple-600 bg-purple-200 px-2 py-1 rounded">Active</span>
                    </div>
                    <p className="text-2xl font-bold text-purple-900 mb-1">3</p>
                    <p className="text-sm text-purple-700">Scheduled Reports</p>
                </div>
            </div>
        </div>
    );
};

export default Reports;
