import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { TrendingUp, Plus, DollarSign, X } from 'lucide-react';
import { getInvestmentFinancials, addInvestmentFinancialRecord, addInvestmentFinancialScenario } from '../../../services/api';

interface FinancialsTabProps {
    investmentId: string;
}

interface FinancialKPIRecord {
    id: number;
    period_start_date: string;
    period_end_date: string;
    revenue: string;
    cost: string;
    ebitda: string;
    net_profit: string;
    cash_flow: string;
}

interface FinancialScenario {
    id: number;
    name: string;
    projected_ebitda: string;
    projected_net_profit: string;
    assumptions: any;
}

const FinancialsTab: React.FC<FinancialsTabProps> = ({ investmentId }) => {
    const queryClient = useQueryClient();
    const [showKPIForm, setShowKPIForm] = useState(false);
    const [showScenarioForm, setShowScenarioForm] = useState(false);

    const [newKPI, setNewKPI] = useState({
        period_start_date: '',
        period_end_date: '',
        revenue: '',
        cost: '',
        ebitda: '',
        net_profit: '',
        cash_flow: '',
    });

    const [newScenario, setNewScenario] = useState({
        name: 'Base Case',
        projected_ebitda: '',
        projected_net_profit: '',
    });

    const { data: financials, isLoading } = useQuery<{ kpi_records: FinancialKPIRecord[], scenarios: FinancialScenario[] }>({
        queryKey: ['investmentFinancials', investmentId],
        queryFn: () => getInvestmentFinancials(Number(investmentId)),
    });

    const kpiMutation = useMutation({
        mutationFn: (data: any) => addInvestmentFinancialRecord(Number(investmentId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['investmentFinancials', investmentId] });
            setShowKPIForm(false);
            setNewKPI({
                period_start_date: '',
                period_end_date: '',
                revenue: '',
                cost: '',
                ebitda: '',
                net_profit: '',
                cash_flow: '',
            });
        },
    });

    const scenarioMutation = useMutation({
        mutationFn: (data: any) => addInvestmentFinancialScenario(Number(investmentId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['investmentFinancials', investmentId] });
            setShowScenarioForm(false);
            setNewScenario({ name: 'Base Case', projected_ebitda: '', projected_net_profit: '' });
        },
    });

    const handleKPISubmit = (e: React.FormEvent) => {
        e.preventDefault();
        kpiMutation.mutate(newKPI);
    };

    const handleScenarioSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        scenarioMutation.mutate(newScenario);
    };

    if (isLoading) return <div className="text-center py-8">Loading financials...</div>;

    return (
        <div className="space-y-8">
            {/* KPI Records Section */}
            <div>
                <div className="flex justify-between items-center mb-4">
                    <h3 className="text-lg font-bold text-slate-900">Financial Performance Records</h3>
                    <button
                        onClick={() => setShowKPIForm(true)}
                        className="flex items-center px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-50 transition-colors"
                    >
                        <Plus size={16} className="mr-2" />
                        Add Record
                    </button>
                </div>

                {showKPIForm && (
                    <div className="bg-white border border-slate-200 rounded-xl p-6 shadow-sm mb-6">
                        <div className="flex justify-between items-center mb-4">
                            <h4 className="font-bold text-slate-700">Add KPI Record</h4>
                            <button onClick={() => setShowKPIForm(false)} className="text-slate-400 hover:text-slate-600">
                                <X size={20} />
                            </button>
                        </div>
                        <form onSubmit={handleKPISubmit} className="space-y-4">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Start Date</label>
                                    <input type="date" value={newKPI.period_start_date} onChange={e => setNewKPI({ ...newKPI, period_start_date: e.target.value })} className="w-full rounded-lg border-slate-300" required />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">End Date</label>
                                    <input type="date" value={newKPI.period_end_date} onChange={e => setNewKPI({ ...newKPI, period_end_date: e.target.value })} className="w-full rounded-lg border-slate-300" required />
                                </div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Revenue</label><input type="number" step="0.01" value={newKPI.revenue} onChange={e => setNewKPI({ ...newKPI, revenue: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Cost</label><input type="number" step="0.01" value={newKPI.cost} onChange={e => setNewKPI({ ...newKPI, cost: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">EBITDA</label><input type="number" step="0.01" value={newKPI.ebitda} onChange={e => setNewKPI({ ...newKPI, ebitda: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Net Profit</label><input type="number" step="0.01" value={newKPI.net_profit} onChange={e => setNewKPI({ ...newKPI, net_profit: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Cash Flow</label><input type="number" step="0.01" value={newKPI.cash_flow} onChange={e => setNewKPI({ ...newKPI, cash_flow: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                            </div>
                            <div className="flex justify-end pt-2">
                                <button type="submit" className="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold hover:bg-primary-700 transition-colors">Save Record</button>
                            </div>
                        </form>
                    </div>
                )}

                {financials?.kpi_records && financials.kpi_records.length > 0 ? (
                    <div className="overflow-x-auto border border-slate-200 rounded-xl">
                        <table className="min-w-full divide-y divide-slate-200">
                            <thead className="bg-slate-50">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Period</th>
                                    <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Revenue</th>
                                    <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Cost</th>
                                    <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">EBITDA</th>
                                    <th className="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Net Profit</th>
                                </tr>
                            </thead>
                            <tbody className="bg-white divide-y divide-slate-200">
                                {financials.kpi_records.map(record => (
                                    <tr key={record.id}>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-slate-900 border-r border-slate-100">
                                            {record.period_start_date} - {record.period_end_date}
                                        </td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-slate-700">{Number(record.revenue).toLocaleString()}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-right text-slate-500">{Number(record.cost).toLocaleString()}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-primary-600">{Number(record.ebitda).toLocaleString()}</td>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-green-600">{Number(record.net_profit).toLocaleString()}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                ) : (
                    <div className="bg-slate-50 border border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-center">
                        <DollarSign size={48} className="text-slate-300 mb-4" />
                        <p className="text-slate-500">No financial records yet.</p>
                    </div>
                )}
            </div>

            {/* Scenarios Section */}
            <div>
                <div className="flex justify-between items-center mb-4">
                    <h3 className="text-lg font-bold text-slate-900">Financial Scenarios</h3>
                    <button
                        onClick={() => setShowScenarioForm(true)}
                        className="flex items-center px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-50 transition-colors"
                    >
                        <Plus size={16} className="mr-2" />
                        Add Scenario
                    </button>
                </div>

                {showScenarioForm && (
                    <div className="bg-white border border-slate-200 rounded-xl p-6 shadow-sm mb-6">
                        <div className="flex justify-between items-center mb-4">
                            <h4 className="font-bold text-slate-700">Add Scenario</h4>
                            <button onClick={() => setShowScenarioForm(false)} className="text-slate-400 hover:text-slate-600">
                                <X size={20} />
                            </button>
                        </div>
                        <form onSubmit={handleScenarioSubmit} className="space-y-4">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Scenario Name</label><input type="text" value={newScenario.name} onChange={e => setNewScenario({ ...newScenario, name: e.target.value })} className="w-full rounded-lg border-slate-300" required /></div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Proj. EBITDA</label><input type="number" step="0.01" value={newScenario.projected_ebitda} onChange={e => setNewScenario({ ...newScenario, projected_ebitda: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                                <div><label className="block text-sm font-medium text-slate-700 mb-1">Proj. Net Profit</label><input type="number" step="0.01" value={newScenario.projected_net_profit} onChange={e => setNewScenario({ ...newScenario, projected_net_profit: e.target.value })} className="w-full rounded-lg border-slate-300" /></div>
                            </div>
                            <div className="flex justify-end pt-2">
                                <button type="submit" className="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold hover:bg-primary-700 transition-colors">Save Scenario</button>
                            </div>
                        </form>
                    </div>
                )}

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {financials?.scenarios && financials.scenarios.map(scenario => (
                        <div key={scenario.id} className="bg-white border border-slate-200 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow">
                            <h4 className="font-bold text-slate-900 mb-4 text-lg">{scenario.name}</h4>
                            <div className="space-y-3">
                                <div className="flex justify-between">
                                    <span className="text-slate-500 text-sm">Proj. EBITDA</span>
                                    <span className="font-medium text-slate-900">{Number(scenario.projected_ebitda).toLocaleString()}</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-slate-500 text-sm">Proj. Net Profit</span>
                                    <span className="font-medium text-green-600">{Number(scenario.projected_net_profit).toLocaleString()}</span>
                                </div>
                            </div>
                        </div>
                    ))}
                    {(!financials?.scenarios || financials.scenarios.length === 0) && (
                        <div className="md:col-span-3 bg-slate-50 border border-slate-200 rounded-xl p-8 text-center text-slate-500">
                            <TrendingUp size={48} className="mx-auto text-slate-300 mb-4" />
                            <p>No investment scenarios defined.</p>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
};

export default FinancialsTab;
