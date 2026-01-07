import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
    Plus,
    MoreHorizontal,
    MessageSquare,
    Paperclip,
    TrendingUp,
    Search,
    GripVertical
} from 'lucide-react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getOpportunities, updateOpportunity } from '../../services/api';

interface Opportunity {
    id: string;
    name: string;
    client_name?: string;
    estimated_value: string;
    current_stage: string;
    probability?: string;
    owner?: string;
}

const PipelineBoard: React.FC = () => {
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [searchTerm, setSearchTerm] = useState('');
    const [draggedCard, setDraggedCard] = useState<Opportunity | null>(null);

    const limit = 100;
    const { data: response, isLoading, error } = useQuery({
        queryKey: ['opportunities', searchTerm],
        queryFn: () => getOpportunities({ limit, search: searchTerm })
    });

    const opportunities = response?.data || [];

    const updateStageMutation = useMutation({
        mutationFn: ({ id, stage }: { id: string; stage: string }) =>
            updateOpportunity(id, { current_stage: stage }),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['opportunities'] });
        },
    });

    const stages = [
        { id: 'prospect', name: 'Prospect', count: opportunities.filter((o: Opportunity) => o.current_stage === 'prospect').length, color: 'bg-slate-200' },
        { id: 'qualified', name: 'Qualified', count: opportunities.filter((o: Opportunity) => o.current_stage === 'qualified').length, color: 'bg-blue-200' },
        { id: 'technical_eval', name: 'Technical Eval', count: opportunities.filter((o: Opportunity) => o.current_stage === 'technical_eval').length, color: 'bg-amber-100' },
        { id: 'negotiation', name: 'Negotiation', count: opportunities.filter((o: Opportunity) => o.current_stage === 'negotiation').length, color: 'bg-indigo-100' },
        { id: 'approved', name: 'Approved', count: opportunities.filter((o: Opportunity) => o.current_stage === 'approved').length, color: 'bg-emerald-100' },
    ];

    const filteredOpportunities = opportunities.filter((o: Opportunity) =>
        o.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        o.client_name?.toLowerCase().includes(searchTerm.toLowerCase())
    );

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

    const handleDrop = (e: React.DragEvent, targetStage: string) => {
        e.preventDefault();

        if (draggedCard && draggedCard.current_stage !== targetStage) {
            updateStageMutation.mutate({
                id: draggedCard.id,
                stage: targetStage
            });
        }

        setDraggedCard(null);
    };

    const handleDragEnter = (e: React.DragEvent) => {
        e.currentTarget.classList.add('bg-primary-50', 'border-primary-300');
    };

    const handleDragLeave = (e: React.DragEvent) => {
        e.currentTarget.classList.remove('bg-primary-50', 'border-primary-300');
    };

    if (isLoading) return <div className="flex items-center justify-center h-64">Loading opportunities...</div>;
    if (error) return <div className="flex items-center justify-center h-64 text-red-600">Error loading opportunities</div>;

    return (
        <div className="space-y-6 relative">
            {/* Header */}
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Pipeline Module</h1>
                    <p className="text-slate-500 mt-1">Manage new opportunities and feasibility studies - Drag cards to change status</p>
                </div>
                <div className="flex space-x-3">
                    <button
                        onClick={() => navigate('/pipeline/analytics')}
                        className="inline-flex items-center px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg font-bold text-sm hover:bg-slate-50 shadow-sm transition-all text-nowrap"
                    >
                        <TrendingUp size={18} className="mr-2 text-primary-500" />
                        Analytics
                    </button>
                    <button
                        onClick={() => navigate('/pipeline/create')}
                        className="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg font-bold text-sm hover:bg-primary-700 shadow-md transition-all text-nowrap"
                    >
                        <Plus size={18} className="mr-2" />
                        New Opportunity
                    </button>
                </div>
            </div>

            {/* Sub-header Filter */}
            <div className="flex flex-col md:flex-row gap-4">
                <div className="flex-1 relative">
                    <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
                    <input
                        type="text"
                        placeholder="Search opportunities..."
                        value={searchTerm}
                        onChange={(e) => setSearchTerm(e.target.value)}
                        className="w-full bg-white border border-slate-200 rounded-lg py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 shadow-sm"
                    />
                </div>
            </div>

            {/* Kanban Board */}
            <div className="flex space-x-4 overflow-x-auto pb-6 -mx-8 px-8 min-h-[calc(100vh-280px)]">
                {stages.map((stage) => (
                    <div
                        key={stage.id}
                        className="flex-shrink-0 w-80 bg-slate-100/50 rounded-xl border-2 border-slate-200/60 p-4 flex flex-col transition-all"
                        onDragOver={handleDragOver}
                        onDrop={(e) => handleDrop(e, stage.id)}
                        onDragEnter={handleDragEnter}
                        onDragLeave={handleDragLeave}
                    >
                        <div className="flex items-center justify-between mb-4">
                            <div className="flex items-center space-x-2">
                                <span className={`h-2.5 w-2.5 rounded-full ${stage.id === 'approved' ? 'bg-emerald-500' : 'bg-slate-400'}`}></span>
                                <h3 className="font-bold text-slate-700 text-sm uppercase lg:tracking-wider">{stage.name}</h3>
                            </div>
                            <span className="text-xs bg-white text-slate-500 font-bold px-2 py-1 rounded-md border border-slate-200">{stage.count}</span>
                        </div>

                        <div className="space-y-4 flex-1">
                            {filteredOpportunities.filter((o: Opportunity) => o.current_stage === stage.id).map((opp: Opportunity) => (
                                <div
                                    key={opp.id}
                                    draggable
                                    onDragStart={(e) => handleDragStart(e, opp)}
                                    onDragEnd={handleDragEnd}
                                    className="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-primary-200 cursor-move transition-all group"
                                >
                                    <div className="flex justify-between items-start mb-3">
                                        <div className="flex items-center gap-2">
                                            <GripVertical size={14} className="text-slate-300 group-hover:text-slate-400" />
                                            <span className="text-[10px] font-bold text-slate-400 uppercase">{opp.client_name || 'No client'}</span>
                                        </div>
                                        <button
                                            className="text-slate-400 hover:text-slate-600"
                                            onClick={(e) => {
                                                e.stopPropagation();
                                                navigate(`/pipeline/${opp.id}`);
                                            }}
                                        >
                                            <MoreHorizontal size={14} />
                                        </button>
                                    </div>
                                    <h4
                                        className="text-sm font-bold text-slate-900 group-hover:text-primary-600 transition-colors cursor-pointer"
                                        onClick={() => navigate(`/pipeline/${opp.id}`)}
                                    >
                                        {opp.name}
                                    </h4>
                                    <p className="text-lg font-bold text-slate-900 mt-3">${parseFloat(opp.estimated_value).toLocaleString()}</p>

                                    <div className="mt-4 pt-4 border-t border-slate-50 flex items-center justify-between">
                                        <div className="flex items-center space-x-3 text-xs text-slate-500 font-medium">
                                            <div className="flex items-center">
                                                <MessageSquare size={14} className="mr-1" /> 2
                                            </div>
                                            <div className="flex items-center">
                                                <Paperclip size={14} className="mr-1" /> 1
                                            </div>
                                        </div>
                                        <div className="flex items-center text-xs font-bold text-primary-600 bg-primary-50 px-2 py-0.5 rounded">
                                            {opp.probability || 0}%
                                        </div>
                                    </div>
                                </div>
                            ))}

                            <button
                                onClick={() => navigate('/pipeline/create')}
                                className="w-full py-2 border-2 border-dashed border-slate-200 rounded-xl text-slate-400 hover:text-slate-500 hover:border-slate-300 hover:bg-white transition-all text-xs font-bold uppercase tracking-wider"
                            >
                                Add Card
                            </button>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
};

export default PipelineBoard;
