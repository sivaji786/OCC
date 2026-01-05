import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ChevronLeft, Save } from 'lucide-react';
import { createInvestment } from '../../services/api';

const CreateInvestment: React.FC = () => {
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [formData, setFormData] = useState({
        name: '',
        description: '',
        asset_name_or_project: '',
        sponsor_id: '',
        type: 'equity',
        sector_id: '',
        geography: '',
        currency_id: '',
        status: 'Screening'
    });

    const mutation = useMutation({
        mutationFn: createInvestment,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['investments'] });
            navigate('/investments');
        },
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        // Convert string IDs to numbers if needed, or backend handles it
        // The backend expects integers for IDs.
        const dataToSubmit = {
            ...formData,
            sponsor_id: formData.sponsor_id ? parseInt(formData.sponsor_id) : null,
            sector_id: formData.sector_id ? parseInt(formData.sector_id) : null,
            currency_id: formData.currency_id ? parseInt(formData.currency_id) : null,
        };
        mutation.mutate(dataToSubmit);
    };

    return (
        <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <div className="flex items-center space-x-4">
                <button
                    onClick={() => navigate('/investments')}
                    className="p-2 hover:bg-slate-100 rounded-full transition-colors text-slate-500"
                >
                    <ChevronLeft size={24} />
                </button>
                <h1 className="text-2xl font-bold text-slate-900">New Investment Initiative</h1>
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div className="md:col-span-2">
                            <label className="block text-sm font-bold text-slate-700 mb-1">Investment Name</label>
                            <input
                                type="text"
                                value={formData.name}
                                onChange={e => setFormData({ ...formData, name: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                required
                            />
                        </div>

                        <div className="md:col-span-2">
                            <label className="block text-sm font-bold text-slate-700 mb-1">Description</label>
                            <textarea
                                value={formData.description}
                                onChange={e => setFormData({ ...formData, description: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                rows={3}
                            />
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Asset Name / Project</label>
                            <input
                                type="text"
                                value={formData.asset_name_or_project}
                                onChange={e => setFormData({ ...formData, asset_name_or_project: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                            />
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Type</label>
                            <select
                                value={formData.type}
                                onChange={e => setFormData({ ...formData, type: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                            >
                                <option value="equity">Equity</option>
                                <option value="debt">Debt</option>
                                <option value="JV">JV</option>
                                <option value="strategic">Strategic</option>
                            </select>
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Status</label>
                            <select
                                value={formData.status}
                                onChange={e => setFormData({ ...formData, status: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                            >
                                <option value="Screening">Screening</option>
                                <option value="Under DD">Under DD</option>
                                <option value="Approved">Approved</option>
                                <option value="Invested">Invested</option>
                                <option value="Exited">Exited</option>
                                <option value="Dropped">Dropped</option>
                            </select>
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Geography</label>
                            <input
                                type="text"
                                value={formData.geography}
                                onChange={e => setFormData({ ...formData, geography: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                            />
                        </div>

                        {/* TODO: Replace with dropdowns fetching from API */}
                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Sector ID (Integer)</label>
                            <input
                                type="number"
                                value={formData.sector_id}
                                onChange={e => setFormData({ ...formData, sector_id: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                required
                            />
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Currency ID (Integer)</label>
                            <input
                                type="number"
                                value={formData.currency_id}
                                onChange={e => setFormData({ ...formData, currency_id: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                required
                            />
                        </div>

                        <div>
                            <label className="block text-sm font-bold text-slate-700 mb-1">Sponsor ID (Integer)</label>
                            <input
                                type="number"
                                value={formData.sponsor_id}
                                onChange={e => setFormData({ ...formData, sponsor_id: e.target.value })}
                                className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                            />
                        </div>
                    </div>

                    <div className="flex justify-end pt-4 space-x-3 border-t border-slate-100 mt-6">
                        <button
                            type="button"
                            onClick={() => navigate('/investments')}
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
                            {mutation.isPending ? 'Creating...' : 'Create Investment'}
                        </button>
                    </div>
                    {mutation.isError && (
                        <div className="text-red-600 text-sm mt-2">
                            Error creating investment. Please check the inputs and try again.
                        </div>
                    )}
                </form>
            </div>
        </div>
    );
};

export default CreateInvestment;
