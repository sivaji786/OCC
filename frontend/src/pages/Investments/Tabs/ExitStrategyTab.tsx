import React, { useState, useEffect } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { LogOut, Save } from 'lucide-react';
import { getInvestmentExitStrategy, updateInvestmentExitStrategy } from '../../../services/api';

interface ExitStrategyTabProps {
    investmentId: string;
}

interface ExitStrategy {
    id?: number;
    exit_type: string;
    planned_exit_date: string;
    target_irr: string;
    valuation_assumptions: any;
    status: string;
}

const ExitStrategyTab: React.FC<ExitStrategyTabProps> = ({ investmentId }) => {
    const queryClient = useQueryClient();
    const [isEditing, setIsEditing] = useState(false);
    const [strategy, setStrategy] = useState<ExitStrategy>({
        exit_type: 'trade_sale',
        planned_exit_date: '',
        target_irr: '',
        status: 'Planned',
        valuation_assumptions: null
    });

    const { data: existingStrategy, isLoading } = useQuery<ExitStrategy>({
        queryKey: ['investmentExitStrategy', investmentId],
        queryFn: () => getInvestmentExitStrategy(Number(investmentId)),
    });

    useEffect(() => {
        if (existingStrategy) {
            setStrategy(existingStrategy);
        }
    }, [existingStrategy]);

    const mutation = useMutation({
        mutationFn: (data: any) => updateInvestmentExitStrategy(Number(investmentId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['investmentExitStrategy', investmentId] });
            setIsEditing(false);
        },
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        mutation.mutate(strategy);
    };

    if (isLoading) return <div className="text-center py-8">Loading exit strategy...</div>;

    if (!existingStrategy && !isEditing) {
        return (
            <div className="space-y-6">
                <h3 className="text-lg font-bold text-slate-900">Exit Strategy</h3>
                <div className="bg-slate-50 border border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-center">
                    <LogOut size={48} className="text-slate-300 mb-4" />
                    <h4 className="font-bold text-slate-700">No Exit Strategy Defined</h4>
                    <p className="text-slate-500 text-sm mt-2 max-w-md">
                        Define the planned exit type, date, and target IRR for this investment.
                    </p>
                    <button
                        onClick={() => setIsEditing(true)}
                        className="mt-6 px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold hover:bg-primary-700 transition-colors"
                    >
                        Create Strategy
                    </button>
                </div>
            </div>
        );
    }

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-bold text-slate-900">Exit Strategy</h3>
                {!isEditing && (
                    <button
                        onClick={() => setIsEditing(true)}
                        className="text-primary-600 hover:text-primary-700 font-medium text-sm"
                    >
                        Edit Strategy
                    </button>
                )}
            </div>

            {isEditing ? (
                <div className="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <form onSubmit={handleSubmit} className="space-y-6">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Exit Type</label>
                                <select
                                    value={strategy.exit_type}
                                    onChange={e => setStrategy({ ...strategy, exit_type: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="trade_sale">Trade Sale</option>
                                    <option value="ipo">IPO</option>
                                    <option value="buyback">Buyback</option>
                                    <option value="secondary">Secondary Market</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Planned Exit Date</label>
                                <input
                                    type="date"
                                    value={strategy.planned_exit_date}
                                    onChange={e => setStrategy({ ...strategy, planned_exit_date: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                    required
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Target IRR (%)</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    value={strategy.target_irr}
                                    onChange={e => setStrategy({ ...strategy, target_irr: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Status</label>
                                <select
                                    value={strategy.status}
                                    onChange={e => setStrategy({ ...strategy, status: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="Planned">Planned</option>
                                    <option value="Under Preparation">Under Preparation</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Executed">Executed</option>
                                    <option value="Dropped">Dropped</option>
                                </select>
                            </div>
                        </div>

                        <div className="flex justify-end pt-4 space-x-3">
                            <button
                                type="button"
                                onClick={() => setIsEditing(false)}
                                className="px-4 py-2 text-slate-600 hover:text-slate-800 font-medium"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                disabled={mutation.isPending}
                                className="flex items-center px-6 py-2 bg-primary-600 text-white rounded-lg font-bold hover:bg-primary-700 transition-colors disabled:opacity-50"
                            >
                                <Save size={18} className="mr-2" />
                                {mutation.isPending ? 'Saving...' : 'Save Strategy'}
                            </button>
                        </div>
                    </form>
                </div>
            ) : (
                <div className="bg-white border border-slate-200 rounded-xl p-8">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 className="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Exit Route</h4>
                            <p className="text-xl font-bold text-slate-900 capitalize">{strategy.exit_type.replace('_', ' ')}</p>
                        </div>
                        <div>
                            <h4 className="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Target Date</h4>
                            <p className="text-xl font-bold text-slate-900">{strategy.planned_exit_date || "Not set"}</p>
                        </div>
                        <div>
                            <h4 className="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Target IRR</h4>
                            <p className="text-xl font-bold text-primary-600">{strategy.target_irr}%</p>
                        </div>
                        <div>
                            <h4 className="text-sm font-bold text-slate-500 uppercase tracking-wider mb-1">Status</h4>
                            <span className={`inline-flex items-center px-3 py-1 rounded-full text-sm font-bold 
                                ${strategy.status === 'Executed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'}
                             `}>
                                {strategy.status}
                            </span>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default ExitStrategyTab;
