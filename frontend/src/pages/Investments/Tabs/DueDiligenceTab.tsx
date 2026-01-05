import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { CheckCircle, Plus, X } from 'lucide-react';
import { getInvestmentDueDiligence, addInvestmentDueDiligence } from '../../../services/api';

interface DueDiligenceTabProps {
    investmentId: string;
}

interface DueDiligenceItem {
    id: number;
    type: string;
    title: string;
    description: string;
    status: string;
    findings: string;
    recommendation: string;
}

const DueDiligenceTab: React.FC<DueDiligenceTabProps> = ({ investmentId }) => {
    const queryClient = useQueryClient();
    const [isAdding, setIsAdding] = useState(false);
    const [newItem, setNewItem] = useState({
        type: 'legal',
        title: '',
        description: '',
        status: 'Not Started',
    });

    const { data: items, isLoading } = useQuery<DueDiligenceItem[]>({
        queryKey: ['investmentDD', investmentId],
        queryFn: () => getInvestmentDueDiligence(Number(investmentId)),
    });

    const mutation = useMutation({
        mutationFn: (data: any) => addInvestmentDueDiligence(Number(investmentId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['investmentDD', investmentId] });
            setIsAdding(false);
            setNewItem({ type: 'legal', title: '', description: '', status: 'Not Started' });
        },
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        mutation.mutate(newItem);
    };

    if (isLoading) return <div className="text-center py-8">Loading due diligence items...</div>;

    const groupedItems = items?.reduce((acc, item) => {
        if (!acc[item.type]) acc[item.type] = [];
        acc[item.type].push(item);
        return acc;
    }, {} as Record<string, DueDiligenceItem[]>) || {};

    const types = ['legal', 'financial', 'technical', 'commercial', 'operational'];

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Done': return 'bg-green-100 text-green-800';
            case 'In Progress': return 'bg-blue-100 text-blue-800';
            case 'Blocked': return 'bg-red-100 text-red-800';
            default: return 'bg-slate-100 text-slate-800';
        }
    };

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-bold text-slate-900">Due Diligence Tracking</h3>
                <button
                    onClick={() => setIsAdding(true)}
                    className="flex items-center px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm font-bold hover:bg-slate-50 transition-colors"
                >
                    <Plus size={16} className="mr-2" />
                    Add Item
                </button>
            </div>

            {isAdding && (
                <div className="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
                    <div className="flex justify-between items-center mb-4">
                        <h4 className="font-bold text-slate-700">Add Due Diligence Item</h4>
                        <button onClick={() => setIsAdding(false)} className="text-slate-400 hover:text-slate-600">
                            <X size={20} />
                        </button>
                    </div>
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Type</label>
                                <select
                                    value={newItem.type}
                                    onChange={e => setNewItem({ ...newItem, type: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500 uppercase"
                                >
                                    {types.map(t => <option key={t} value={t}>{t}</option>)}
                                </select>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Title</label>
                                <input
                                    type="text"
                                    value={newItem.title}
                                    onChange={e => setNewItem({ ...newItem, title: e.target.value })}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                    required
                                />
                            </div>
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-slate-700 mb-1">Description</label>
                            <textarea
                                value={newItem.description}
                                onChange={e => setNewItem({ ...newItem, description: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                rows={3}
                            />
                        </div>
                        <div className="flex justify-end pt-2">
                            <button
                                type="button"
                                onClick={() => setIsAdding(false)}
                                className="mr-3 px-4 py-2 text-slate-600 hover:text-slate-800 font-medium"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                disabled={mutation.isPending}
                                className="px-4 py-2 bg-primary-600 text-white rounded-lg font-bold hover:bg-primary-700 transition-colors disabled:opacity-50"
                            >
                                {mutation.isPending ? 'Saving...' : 'Save Item'}
                            </button>
                        </div>
                    </form>
                </div>
            )}

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                {types.map(type => (
                    <div key={type} className="bg-white border border-slate-200 rounded-xl p-4 flex flex-col h-full">
                        <div className="flex items-center justify-between mb-4">
                            <h4 className="font-bold text-slate-700 capitalize">{type}</h4>
                            <span className="text-xs bg-slate-100 text-slate-500 px-2 py-1 rounded font-bold">
                                {groupedItems[type]?.length || 0} Items
                            </span>
                        </div>
                        {groupedItems[type] && groupedItems[type].length > 0 ? (
                            <div className="space-y-3 flex-grow">
                                {groupedItems[type].map(item => (
                                    <div key={item.id} className="bg-slate-50 p-3 rounded-lg border border-slate-100 text-sm">
                                        <div className="flex justify-between items-start mb-1">
                                            <span className="font-medium text-slate-900">{item.title}</span>
                                            <span className={`text-[10px] px-2 py-0.5 rounded-full font-semibold ${getStatusColor(item.status)}`}>
                                                {item.status}
                                            </span>
                                        </div>
                                        <p className="text-slate-500 text-xs line-clamp-2">{item.description}</p>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <div className="flex flex-col items-center justify-center flex-grow bg-slate-50 rounded-lg border border-dashed border-slate-200 py-8">
                                <CheckCircle size={24} className="text-slate-300 mb-2" />
                                <span className="text-xs text-slate-400">No items</span>
                            </div>
                        )}
                    </div>
                ))}
            </div>
        </div>
    );
};

export default DueDiligenceTab;
