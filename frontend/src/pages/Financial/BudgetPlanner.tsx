import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import * as api from '../../services/api';
import DataTable, { type Column } from '../../components/common/DataTable';
import BudgetGrid from '../../components/Financial/BudgetGrid';
import { Plus, TrendingUp, Layers, ArrowLeft, Copy } from 'lucide-react';

interface BudgetPlannerProps {
    initialTab?: 'budgets' | 'forecasts';
}

const BudgetPlanner: React.FC<BudgetPlannerProps> = ({ initialTab = 'budgets' }) => {
    const [activeTab, setActiveTab] = useState<'budgets' | 'forecasts'>(initialTab);

    return (
        <div className="p-6">
            <h1 className="text-2xl font-bold text-gray-800 mb-6">Planning & Budgeting</h1>

            {/* Tabs */}
            <div className="flex gap-4 border-b border-gray-200 mb-6">
                <button
                    onClick={() => setActiveTab('budgets')}
                    className={`pb-3 px-4 text-sm font-medium transition-colors border-b-2 
                        ${activeTab === 'budgets' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'}`}
                >
                    Budgets
                </button>
                <button
                    onClick={() => setActiveTab('forecasts')}
                    className={`pb-3 px-4 text-sm font-medium transition-colors border-b-2 
                        ${activeTab === 'forecasts' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'}`}
                >
                    Forecasts & Scenarios
                </button>
            </div>

            {activeTab === 'budgets' ? <BudgetManager /> : <ForecastManager />}
        </div>
    );
};

// --- Budget Manager Component ---
const BudgetManager: React.FC = () => {
    const queryClient = useQueryClient();
    const { data: budgets, isLoading } = useQuery({ queryKey: ['budgets'], queryFn: api.getBudgets });
    const { data: accounts } = useQuery({ queryKey: ['accounts'], queryFn: () => api.getAccounts().then(res => res.data || res) });

    const [view, setView] = useState<'list' | 'create' | 'copy'>('list');
    const [header, setHeader] = useState({ fiscal_year: new Date().getFullYear(), version_name: 'Original', level: 'Company', status: 'Draft' });
    const [lines, setLines] = useState<any[]>([]);

    // Copy State
    const [sourceBudget, setSourceBudget] = useState<any>(null);
    const [copyParams, setCopyParams] = useState({ source_id: '', version_name: 'Copy' });

    const createMutation = useMutation({
        mutationFn: api.createBudget,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['budgets'] });
            setView('list');
            resetForm();
        }
    });

    const copyMutation = useMutation({
        mutationFn: api.copyBudget,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['budgets'] });
            setView('list');
            setCopyParams({ source_id: '', version_name: 'Copy' });
        }
    });

    const resetForm = () => {
        setHeader({ fiscal_year: new Date().getFullYear(), version_name: 'Original', level: 'Company', status: 'Draft' });
        setLines([]);
    };

    const handleSaveGrid = (gridData: any[]) => {
        const payload = {
            header: { ...header, created_by: 1 },
            lines: gridData
        };
        createMutation.mutate(payload);
    };

    const handleCopy = () => {
        copyMutation.mutate(copyParams);
    };

    // Helper to generate periods for the fiscal year
    const getPeriods = (year: number) => {
        return Array.from({ length: 12 }, (_, i) => `${year}-${String(i + 1).padStart(2, '0')}`);
    };

    const columns: Column<any>[] = [
        { header: 'Fiscal Year', accessor: 'fiscal_year', sortable: true },
        { header: 'Version', accessor: 'version_name', sortable: true },
        { header: 'Level', accessor: 'level', sortable: true },
        {
            header: 'Status',
            accessor: (row) => (
                <span className={`px-2 py-1 rounded-full text-xs font-semibold 
                    ${row.status === 'Approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}`}>
                    {row.status}
                </span>
            ),
            sortable: true
        },
        {
            header: 'Actions',
            accessor: (row) => (
                <div className="flex gap-2">
                    <button
                        onClick={() => {
                            setSourceBudget(row);
                            setCopyParams({ source_id: row.id, version_name: `Copy of ${row.version_name}` });
                            setView('copy');
                        }}
                        className="p-1 text-gray-500 hover:text-blue-600"
                        title="Copy Budget"
                    >
                        <Copy size={16} />
                    </button>
                </div>
            )
        }
    ];

    if (view === 'create') {
        const periods = getPeriods(header.fiscal_year);

        return (
            <div className="space-y-6">
                <div className="flex items-center gap-4">
                    <button onClick={() => setView('list')} className="text-gray-500 hover:text-gray-700">
                        <ArrowLeft size={24} />
                    </button>
                    <h2 className="text-xl font-bold">New Budget</h2>
                </div>

                <div className="bg-white p-6 rounded-xl border shadow-sm grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Fiscal Year</label>
                        <input type="number" value={header.fiscal_year} onChange={e => setHeader({ ...header, fiscal_year: Number(e.target.value) })} className="w-full px-3 py-2 border rounded-lg" />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Version Name</label>
                        <input type="text" value={header.version_name} onChange={e => setHeader({ ...header, version_name: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Level</label>
                        <select value={header.level} onChange={e => setHeader({ ...header, level: e.target.value })} className="w-full px-3 py-2 border rounded-lg">
                            <option value="Company">Company</option>
                            <option value="BusinessUnit">Business Unit</option>
                            <option value="Project">Project</option>
                        </select>
                    </div>
                </div>

                <div className="bg-white p-6 rounded-xl border shadow-sm">
                    <h3 className="font-medium text-gray-900 mb-4">Budget Matrix Input</h3>
                    <BudgetGrid
                        accounts={accounts || []}
                        periods={periods}
                        initialData={lines}
                        onSave={handleSaveGrid}
                    />
                </div>
            </div>
        );
    }

    if (view === 'copy') {
        return (
            <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mx-auto max-w-lg">
                <h2 className="text-xl font-bold mb-4">Copy Budget</h2>
                <div className="mb-4">
                    <p className="text-sm text-gray-600 mb-2">Creating a copy of <strong>{sourceBudget?.fiscal_year} - {sourceBudget?.version_name}</strong></p>
                    <label className="block text-sm font-medium text-gray-700 mb-1">New Version Name</label>
                    <input
                        type="text"
                        value={copyParams.version_name}
                        onChange={e => setCopyParams({ ...copyParams, version_name: e.target.value })}
                        className="w-full px-3 py-2 border rounded-lg"
                    />
                </div>
                <div className="flex justify-end gap-3">
                    <button onClick={() => setView('list')} className="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Cancel</button>
                    <button onClick={handleCopy} className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Copy Budget</button>
                </div>
            </div>
        );
    }

    return (
        <DataTable
            title="Budgets"
            data={budgets || []}
            columns={columns}
            loading={isLoading}
            actionButton={
                <button
                    onClick={() => setView('create')}
                    className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                >
                    <Plus size={18} /> New Budget
                </button>
            }
        />
    );
};

// --- Forecast Manager Component ---
const ForecastManager: React.FC = () => {
    const queryClient = useQueryClient();
    const { data: forecasts, isLoading } = useQuery({ queryKey: ['forecasts'], queryFn: api.getForecasts });
    const { data: accounts } = useQuery({ queryKey: ['accounts'], queryFn: () => api.getAccounts().then(res => res.data || res) });
    const { data: budgetList } = useQuery({ queryKey: ['budgets'], queryFn: api.getBudgets });

    const [view, setView] = useState<'list' | 'create' | 'generate' | 'scenario'>('list');
    const [header, setHeader] = useState({ name: '', type: 'Rolling', horizon: 'Monthly', start_period: '2026-01', end_period: '2026-12' });
    const [lines, setLines] = useState<any[]>([]);

    // Generate Forecast State
    const [generateParams, setGenerateParams] = useState({ name: '', base_budget_id: '', start_period: '2026-01', end_period: '2026-12' });

    // Scenario/Clone State
    const [scenarioParams, setScenarioParams] = useState({ source_id: '', source_type: 'Forecast', name: '', scenario_label: 'Scenario 1' });

    const createMutation = useMutation({
        mutationFn: api.createForecast,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['forecasts'] });
            setView('list');
            resetForm();
        }
    });

    const generateMutation = useMutation({
        mutationFn: api.generateForecast,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['forecasts'] });
            setView('list');
        }
    });

    const copyMutation = useMutation({
        mutationFn: api.copyForecast,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['forecasts'] });
            setView('list');
        }
    });

    const resetForm = () => {
        setHeader({ name: '', type: 'Rolling', horizon: 'Monthly', start_period: '2026-01', end_period: '2026-12' });
        setLines([]);
    };

    const handleSaveGrid = (gridData: any[]) => {
        const payload = {
            header: { ...header, created_by: 1 },
            lines: gridData
        };
        createMutation.mutate(payload);
    };

    const handleGenerate = () => {
        generateMutation.mutate(generateParams);
    };

    const handleCreateScenario = () => {
        copyMutation.mutate(scenarioParams);
    };

    // Helper to generate periods between start and end
    const getRangePeriods = (start: string, end: string) => {
        // Simple implementation assuming YYYY-MM
        let current = new Date(start + '-01');
        const endDate = new Date(end + '-01');
        const periods = [];
        while (current <= endDate) {
            periods.push(current.toISOString().slice(0, 7));
            current.setMonth(current.getMonth() + 1);
        }
        return periods;
    };

    const columns: Column<any>[] = [
        { header: 'Forecast Name', accessor: 'name', sortable: true },
        {
            header: 'Type',
            accessor: (row) => (
                <div className="flex items-center gap-2">
                    {row.type === 'Rolling' ? <TrendingUp size={16} className="text-blue-500" /> : <Layers size={16} className="text-purple-500" />}
                    <span>{row.type}</span>
                </div>
            ),
            sortable: true
        },
        { header: 'Period', accessor: (row) => `${row.start_period} to ${row.end_period}`, sortable: true },
        {
            header: 'Actions',
            accessor: (row) => (
                <div className="flex gap-2">
                    <button
                        onClick={() => {
                            setScenarioParams({ source_id: row.id, source_type: 'Forecast', name: `Scenario from ${row.name}`, scenario_label: 'Scenario 1' });
                            setView('scenario');
                        }}
                        className="p-1 text-gray-500 hover:text-purple-600"
                        title="Create Scenario"
                    >
                        <Layers size={16} />
                    </button>
                    {/* Placeholder for Edit - ideally would open Grid with existing data */}
                    {/* <button className="p-1 text-gray-500 hover:text-blue-600"><Edit3 size={16} /></button> */}
                </div>
            )
        }
    ];

    if (view === 'create') {
        const periods = getRangePeriods(header.start_period, header.end_period);
        return (
            <div className="space-y-6">
                <div className="flex items-center gap-4">
                    <button onClick={() => setView('list')} className="text-gray-500 hover:text-gray-700">
                        <ArrowLeft size={24} />
                    </button>
                    <h2 className="text-xl font-bold">New Forecast</h2>
                </div>

                <div className="bg-white p-6 rounded-xl border shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Forecast Name</label>
                        <input type="text" value={header.name} onChange={e => setHeader({ ...header, name: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select value={header.type} onChange={e => setHeader({ ...header, type: e.target.value })} className="w-full px-3 py-2 border rounded-lg">
                            <option value="Rolling">Rolling Forecast</option>
                            <option value="Scenario">Scenario Planning</option>
                        </select>
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Start Period</label>
                        <input type="month" value={header.start_period} onChange={e => setHeader({ ...header, start_period: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">End Period</label>
                        <input type="month" value={header.end_period} onChange={e => setHeader({ ...header, end_period: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                    </div>
                </div>

                <div className="bg-white p-6 rounded-xl border shadow-sm">
                    <h3 className="font-medium text-gray-900 mb-4">Forecast Matrix Input</h3>
                    <BudgetGrid
                        accounts={accounts || []}
                        periods={periods}
                        initialData={lines}
                        onSave={handleSaveGrid}
                        scenarioLabel={header.type === 'Scenario' ? 'Base' : undefined}
                    />
                </div>
            </div>
        );
    }

    if (view === 'generate') {
        // ... (Keep existing Generate UI but wrapped/styled similarly) ...
        return (
            <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mx-auto max-w-2xl">
                <div className="flex items-center gap-4 mb-6">
                    <button onClick={() => setView('list')} className="text-gray-500 hover:text-gray-700">
                        <ArrowLeft size={24} />
                    </button>
                    <h2 className="text-xl font-bold">Generate Rolling Forecast</h2>
                </div>
                <div className="space-y-4 mb-6">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Forecast Name</label>
                        <input type="text" value={generateParams.name} onChange={e => setGenerateParams({ ...generateParams, name: e.target.value })} className="w-full px-3 py-2 border rounded-lg" placeholder="e.g. Auto Rolling Forecast" />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Base Budget</label>
                        <select value={generateParams.base_budget_id} onChange={e => setGenerateParams({ ...generateParams, base_budget_id: e.target.value })} className="w-full px-3 py-2 border rounded-lg">
                            <option value="">Select Base Budget</option>
                            {budgetList?.map((b: any) => (
                                <option key={b.id} value={b.id}>{b.fiscal_year} - {b.version_name}</option>
                            ))}
                        </select>
                    </div>
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">Start Period</label>
                            <input type="month" value={generateParams.start_period} onChange={e => setGenerateParams({ ...generateParams, start_period: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-1">End Period</label>
                            <input type="month" value={generateParams.end_period} onChange={e => setGenerateParams({ ...generateParams, end_period: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                        </div>
                    </div>
                </div>
                <div className="flex justify-end gap-3">
                    <button onClick={() => setView('list')} className="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Cancel</button>
                    <button onClick={handleGenerate} className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Generate</button>
                </div>
            </div>
        );
    }

    if (view === 'scenario') {
        return (
            <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mx-auto max-w-lg">
                <div className="flex items-center gap-4 mb-6">
                    <button onClick={() => setView('list')} className="text-gray-500 hover:text-gray-700">
                        <ArrowLeft size={24} />
                    </button>
                    <h2 className="text-xl font-bold">Create Scenario</h2>
                </div>
                <div className="space-y-4 mb-6">
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Source Type</label>
                        <select value={scenarioParams.source_type} onChange={e => setScenarioParams({ ...scenarioParams, source_type: e.target.value })} className="w-full px-3 py-2 border rounded-lg">
                            <option value="Forecast">Existing Forecast</option>
                            <option value="Budget">Approved Budget</option>
                        </select>
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Source Item</label>
                        <select value={scenarioParams.source_id} onChange={e => setScenarioParams({ ...scenarioParams, source_id: e.target.value })} className="w-full px-3 py-2 border rounded-lg">
                            <option value="">Select Source</option>
                            {scenarioParams.source_type === 'Forecast'
                                ? forecasts?.map((f: any) => <option key={f.id} value={f.id}>{f.name}</option>)
                                : budgetList?.map((b: any) => <option key={b.id} value={b.id}>{b.fiscal_year} - {b.version_name}</option>)
                            }
                        </select>
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">New Scenario Name</label>
                        <input type="text" value={scenarioParams.name} onChange={e => setScenarioParams({ ...scenarioParams, name: e.target.value })} className="w-full px-3 py-2 border rounded-lg" />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-gray-700 mb-1">Scenario Label</label>
                        <select value={scenarioParams.scenario_label} onChange={e => setScenarioParams({ ...scenarioParams, scenario_label: e.target.value })} className="w-full px-3 py-2 border rounded-lg">
                            <option value="Optimistic">Optimistic</option>
                            <option value="Pessimistic">Pessimistic</option>
                            <option value="Base">Base Case</option>
                            <option value="What-If">What-If Analysis</option>
                        </select>
                    </div>
                </div>
                <div className="flex justify-end gap-3">
                    <button onClick={() => setView('list')} className="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Cancel</button>
                    <button onClick={handleCreateScenario} className="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">Create Scenario</button>
                </div>
            </div>
        );
    }

    return (
        <DataTable
            title="Forecasts & Scenarios"
            data={forecasts || []}
            columns={columns}
            loading={isLoading}
            actionButton={
                <div className="flex gap-2">
                    <button
                        onClick={() => setView('generate')}
                        className="bg-white border border-purple-200 text-purple-700 hover:bg-purple-50 px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                    >
                        <TrendingUp size={18} /> Generate Forecast
                    </button>
                    <button
                        onClick={() => setView('create')}
                        className="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                    >
                        <Plus size={18} /> New Forecast
                    </button>
                    <button
                        onClick={() => setView('scenario')}
                        className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                    >
                        <Layers size={18} /> Scenario
                    </button>
                </div>
            }
        />
    );
};

export default BudgetPlanner;
