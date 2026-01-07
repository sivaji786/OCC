import React, { useState, useEffect } from 'react';
import { getInvestmentOpportunities, createInvestmentOpportunity, updateInvestmentOpportunity } from '../../services/api';
import { Plus, MoreHorizontal, GripVertical } from 'lucide-react';

interface Opportunity {
    id: number;
    title: string;
    stage: string;
    estimated_investment_amount: number;
    currency: string;
    risk_rating?: number;
}

const STAGES = ['InitialScreening', 'DueDiligence', 'TermSheet', 'Closing', 'PostInvestment'];

const STAGE_LABELS: Record<string, string> = {
    'InitialScreening': 'Initial Screening',
    'DueDiligence': 'Due Diligence',
    'TermSheet': 'Term Sheet',
    'Closing': 'Closing',
    'PostInvestment': 'Post Investment'
};

const DealFlowBoard: React.FC = () => {
    const [opportunities, setOpportunities] = useState<Opportunity[]>([]);
    const [showModal, setShowModal] = useState(false);
    const [draggedCard, setDraggedCard] = useState<Opportunity | null>(null);
    const [newOpp, setNewOpp] = useState({
        title: '',
        description: '',
        stage: 'InitialScreening',
        estimated_investment_amount: 0,
        currency: 'USD',
    });

    useEffect(() => {
        fetchOpportunities();
    }, []);

    const fetchOpportunities = async () => {
        try {
            const data = await getInvestmentOpportunities();
            setOpportunities(data);
        } catch (error) {
            console.error('Error fetching opportunities:', error);
        }
    };

    const handleCreate = async () => {
        try {
            await createInvestmentOpportunity(newOpp);
            setShowModal(false);
            setNewOpp({
                title: '',
                description: '',
                stage: 'InitialScreening',
                estimated_investment_amount: 0,
                currency: 'USD',
            });
            fetchOpportunities();
        } catch (e) {
            console.error(e);
        }
    };

    const handleDragStart = (e: React.DragEvent, opp: Opportunity) => {
        setDraggedCard(opp);
        e.dataTransfer.effectAllowed = 'move';
        e.currentTarget.classList.add('opacity-50');
    };

    const handleDragEnd = (e: React.DragEvent) => {
        e.currentTarget.classList.remove('opacity-50');
        setDraggedCard(null);
    };

    const handleDragOver = (e: React.DragEvent) => {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
    };

    const handleDrop = async (e: React.DragEvent, targetStage: string) => {
        e.preventDefault();

        if (draggedCard && draggedCard.stage !== targetStage) {
            // Optimistic update
            setOpportunities(opportunities.map(o =>
                o.id === draggedCard.id ? { ...o, stage: targetStage } : o
            ));

            try {
                await updateInvestmentOpportunity(draggedCard.id, { stage: targetStage });
            } catch (error) {
                console.error('Error updating stage:', error);
                fetchOpportunities(); // Revert on error
            }
        }

        setDraggedCard(null);
    };

    const handleDragEnter = (e: React.DragEvent) => {
        e.currentTarget.classList.add('bg-primary-50', 'border-primary-300');
    };

    const handleDragLeave = (e: React.DragEvent) => {
        e.currentTarget.classList.remove('bg-primary-50', 'border-primary-300');
    };

    return (
        <div className="h-[calc(100vh-8rem)] flex flex-col">
            <div className="flex justify-between items-center mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Deal Flow</h1>
                    <p className="text-slate-500">Track investment opportunities through stages - Drag cards to change status</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition shadow-md"
                >
                    <Plus size={20} className="mr-2" />
                    New Opportunity
                </button>
            </div>

            <div className="flex-1 overflow-x-auto pb-4">
                <div className="flex h-full space-x-4 min-w-[1200px]">
                    {STAGES.map(stage => (
                        <div
                            key={stage}
                            onDrop={(e) => handleDrop(e, stage)}
                            onDragOver={handleDragOver}
                            onDragEnter={handleDragEnter}
                            onDragLeave={handleDragLeave}
                            className="flex-1 bg-slate-100/50 rounded-xl border-2 border-slate-200/60 flex flex-col min-w-[280px] transition-all"
                        >
                            <div className="p-4 border-b border-slate-200 flex justify-between items-center">
                                <div className="flex items-center space-x-2">
                                    <span className={`h-2.5 w-2.5 rounded-full ${stage === 'PostInvestment' ? 'bg-emerald-500' :
                                            stage === 'Closing' ? 'bg-blue-500' : 'bg-slate-400'
                                        }`}></span>
                                    <h3 className="font-bold text-slate-700 text-sm uppercase tracking-wider">
                                        {STAGE_LABELS[stage]}
                                    </h3>
                                </div>
                                <span className="bg-white text-slate-500 text-xs font-bold px-2 py-1 rounded-md border border-slate-200">
                                    {opportunities.filter(o => o.stage === stage).length}
                                </span>
                            </div>
                            <div className="p-3 space-y-3 overflow-y-auto flex-1">
                                {opportunities.filter(o => o.stage === stage).map(opp => (
                                    <div
                                        key={opp.id}
                                        draggable
                                        onDragStart={(e) => handleDragStart(e, opp)}
                                        onDragEnd={handleDragEnd}
                                        className="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-primary-200 cursor-move transition-all group"
                                    >
                                        <div className="flex justify-between items-start mb-2">
                                            <div className="flex items-center gap-2 flex-1">
                                                <GripVertical size={14} className="text-slate-300 group-hover:text-slate-400 flex-shrink-0" />
                                                <h4 className="font-semibold text-slate-900 line-clamp-2 text-sm group-hover:text-primary-600 transition-colors">
                                                    {opp.title}
                                                </h4>
                                            </div>
                                            <button
                                                className="text-slate-400 hover:text-slate-600 ml-2"
                                                onClick={(e) => e.stopPropagation()}
                                            >
                                                <MoreHorizontal size={16} />
                                            </button>
                                        </div>
                                        <div className="flex items-center justify-between text-sm mt-3 pt-3 border-t border-slate-100">
                                            <span className="font-bold text-slate-900">
                                                {new Intl.NumberFormat('en-US', {
                                                    style: 'currency',
                                                    currency: opp.currency,
                                                    minimumFractionDigits: 0,
                                                    maximumFractionDigits: 0
                                                }).format(Number(opp.estimated_investment_amount))}
                                            </span>
                                            {opp.risk_rating && (
                                                <span className={`px-2 py-0.5 rounded text-xs font-bold ${opp.risk_rating > 7 ? 'bg-red-100 text-red-700' :
                                                        opp.risk_rating > 4 ? 'bg-amber-100 text-amber-700' :
                                                            'bg-green-100 text-green-700'
                                                    }`}>
                                                    Risk: {opp.risk_rating}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                ))}

                                {opportunities.filter(o => o.stage === stage).length === 0 && (
                                    <div className="text-center py-8 text-slate-400 text-sm">
                                        No deals in this stage
                                    </div>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg shadow-2xl">
                        <h2 className="text-xl font-bold mb-4 text-slate-900">New Investment Opportunity</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Title</label>
                                <input
                                    type="text"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                                    value={newOpp.title}
                                    onChange={(e) => setNewOpp({ ...newOpp, title: e.target.value })}
                                    placeholder="Enter opportunity title"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Estimated Amount</label>
                                <input
                                    type="number"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none"
                                    value={newOpp.estimated_investment_amount}
                                    onChange={(e) => setNewOpp({ ...newOpp, estimated_investment_amount: Number(e.target.value) })}
                                    placeholder="0"
                                />
                            </div>
                            <div className="flex justify-end space-x-3 mt-6">
                                <button
                                    onClick={() => setShowModal(false)}
                                    className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition"
                                >
                                    Cancel
                                </button>
                                <button
                                    onClick={handleCreate}
                                    className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition shadow-md"
                                    disabled={!newOpp.title}
                                >
                                    Create
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default DealFlowBoard;
