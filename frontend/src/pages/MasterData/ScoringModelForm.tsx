import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { ArrowLeft, Plus, Trash2 } from 'lucide-react';
import { Button, Card } from '../../components/common/index.tsx';
import {
    createScoringModel,
    updateScoringModel,
    getScoringModels,
    getScoringCriteria
} from '../../services/api';
import api from '../../services/api'; // Direct access for criteria management if not exported

const ScoringModelForm: React.FC = () => {
    const { id } = useParams<{ id?: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const isEdit = !!id;

    const [formData, setFormData] = useState({
        name: '',
        description: '',
        active_flag: true
    });

    const [criteriaList, setCriteriaList] = useState<any[]>([]);

    // Fetch Model Details
    const { data: models = [] } = useQuery({
        queryKey: ['scoring-models'],
        queryFn: getScoringModels,
        enabled: isEdit
    });

    // Fetch Criteria Details
    const { data: serverCriteria = [] } = useQuery({
        queryKey: ['scoring-criteria', id],
        queryFn: () => getScoringCriteria(Number(id)),
        enabled: isEdit
    });

    useEffect(() => {
        if (isEdit && models.length > 0) {
            const model = models.find((m: any) => m.id === Number(id));
            if (model) {
                setFormData({
                    name: model.name,
                    description: model.description || '',
                    active_flag: model.active_flag == 1
                });
            }
        }
    }, [isEdit, models, id]);

    useEffect(() => {
        if (isEdit && serverCriteria.length > 0) {
            setCriteriaList(serverCriteria);
        }
    }, [isEdit, serverCriteria]);

    const createMutation = useMutation({
        mutationFn: createScoringModel,
        onSuccess: async (newModel: any) => {
            // If we have criteria, add them now
            if (criteriaList.length > 0) {
                for (const criteria of criteriaList) {
                    await api.post(`/master-data/scoring-models/${newModel.id}/criteria`, criteria);
                }
            }
            queryClient.invalidateQueries({ queryKey: ['scoring-models'] });
            navigate('/master-data');
        },
    });

    const updateMutation = useMutation({
        mutationFn: (data: any) => updateScoringModel(Number(id), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['scoring-models'] });
            navigate('/master-data');
        },
    });

    // Criteria Mutations (for Edit Mode specific actions if we wanted real-time, 
    // but for simplicity let's handle criteria additions strictly via a separate flow or 
    // just allow adding new ones. 
    // For this implementation: 
    // - Create: Send Model -> Get ID -> Send Criteria Loop
    // - Edit: Update Model -> (Critiera management is tricky without bulk update). 
    // Let's implement valid "Add Criteria" immediately in Edit mode.

    const addCriteriaMutation = useMutation({
        mutationFn: (criteria: any) => api.post(`/master-data/scoring-models/${id}/criteria`, criteria),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['scoring-criteria', id] });
        }
    });

    const deleteCriteriaMutation = useMutation({
        mutationFn: (criteriaId: number) => api.delete(`/master-data/scoring-models/${id}/criteria/${criteriaId}`),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['scoring-criteria', id] });
        }
    });


    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        const payload = {
            ...formData,
            active_flag: formData.active_flag ? 1 : 0
        };

        if (isEdit) {
            updateMutation.mutate(payload);
        } else {
            createMutation.mutate(payload);
        }
    };



    const [newCriteria, setNewCriteria] = useState({ name: '', weight: '', max_score: 10 });

    const handleAddCriteriaDirectly = () => {
        if (!newCriteria.name || !newCriteria.weight) return;

        if (isEdit) {
            addCriteriaMutation.mutate({
                name: newCriteria.name,
                weight: Number(newCriteria.weight),
                max_score: Number(newCriteria.max_score)
            });
            setNewCriteria({ name: '', weight: '', max_score: 10 });
        } else {
            setCriteriaList([...criteriaList, {
                name: newCriteria.name,
                weight: Number(newCriteria.weight),
                max_score: Number(newCriteria.max_score)
            }]);
            setNewCriteria({ name: '', weight: '', max_score: 10 });
        }
    };

    const handleDeleteLocalCriteria = (index: number) => {
        const updated = [...criteriaList];
        updated.splice(index, 1);
        setCriteriaList(updated);
    };

    return (
        <div className="space-y-6">
            <div className="flex items-center gap-4">
                <button
                    onClick={() => navigate('/master-data')}
                    className="p-2 hover:bg-slate-100 rounded-lg transition-colors"
                >
                    <ArrowLeft size={20} />
                </button>
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">
                        {isEdit ? 'Edit' : 'Create'} Scoring Model
                    </h1>
                    <p className="text-slate-500 mt-1">
                        Define evaluation criteria and weighting
                    </p>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Left Column: Model Details */}
                <div className="lg:col-span-1 space-y-6">
                    <Card className="p-6">
                        <h3 className="font-bold text-lg text-slate-900 mb-4">Model Details</h3>
                        <form id="modelForm" onSubmit={handleSubmit} className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">
                                    Model Name <span className="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    required
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">
                                    Description
                                </label>
                                <textarea
                                    value={formData.description}
                                    onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                                    rows={3}
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                />
                            </div>
                            <div className="flex items-center">
                                <input
                                    type="checkbox"
                                    id="active_flag"
                                    checked={formData.active_flag}
                                    onChange={(e) => setFormData({ ...formData, active_flag: e.target.checked })}
                                    className="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded"
                                />
                                <label htmlFor="active_flag" className="ml-2 block text-sm text-slate-900">
                                    Active
                                </label>
                            </div>

                            <div className="pt-4 border-t">
                                <Button type="submit" disabled={createMutation.isPending || updateMutation.isPending} className="w-full">
                                    {isEdit ? 'Update Model Details' : 'Create Model & Criteria'}
                                </Button>
                            </div>
                        </form>
                    </Card>
                </div>

                {/* Right Column: Criteria Management */}
                <div className="lg:col-span-2 space-y-6">
                    <Card className="p-6">
                        <div className="flex justify-between items-center mb-4">
                            <h3 className="font-bold text-lg text-slate-900">Scoring Criteria</h3>
                        </div>

                        {/* Add Criteria Form */}
                        <div className="bg-slate-50 p-4 rounded-lg border border-slate-200 mb-6">
                            <h4 className="text-sm font-bold text-slate-700 mb-3">Add New Criteria</h4>
                            <div className="grid grid-cols-12 gap-3 items-end">
                                <div className="col-span-6">
                                    <label className="block text-xs font-medium text-slate-500 mb-1">Name</label>
                                    <input
                                        type="text"
                                        placeholder="e.g. Market Size"
                                        value={newCriteria.name}
                                        onChange={(e) => setNewCriteria({ ...newCriteria, name: e.target.value })}
                                        className="w-full border border-slate-300 rounded px-2 py-1.5 text-sm"
                                    />
                                </div>
                                <div className="col-span-2">
                                    <label className="block text-xs font-medium text-slate-500 mb-1">Weight</label>
                                    <input
                                        type="number"
                                        placeholder="0-100"
                                        value={newCriteria.weight}
                                        onChange={(e) => setNewCriteria({ ...newCriteria, weight: e.target.value })}
                                        className="w-full border border-slate-300 rounded px-2 py-1.5 text-sm"
                                    />
                                </div>
                                <div className="col-span-2">
                                    <label className="block text-xs font-medium text-slate-500 mb-1">Max Score</label>
                                    <input
                                        type="number"
                                        value={newCriteria.max_score}
                                        onChange={(e) => setNewCriteria({ ...newCriteria, max_score: parseInt(e.target.value) })}
                                        className="w-full border border-slate-300 rounded px-2 py-1.5 text-sm"
                                    />
                                </div>
                                <div className="col-span-2">
                                    <Button size="sm" onClick={handleAddCriteriaDirectly} disabled={!newCriteria.name || !newCriteria.weight}>
                                        <Plus size={16} className="mr-1" /> Add
                                    </Button>
                                </div>
                            </div>
                        </div>

                        {/* Criteria List */}
                        <div className="space-y-3">
                            {criteriaList.length === 0 ? (
                                <p className="text-center text-slate-500 py-4 italic">No criteria added yet.</p>
                            ) : (
                                criteriaList.map((item, index) => (
                                    <div key={item.id || index} className="flex items-center justify-between bg-white border border-slate-200 p-3 rounded-lg shadow-sm">
                                        <div className="flex-1">
                                            <p className="font-bold text-slate-900 text-sm">{item.name}</p>
                                        </div>
                                        <div className="flex items-center gap-6 mr-4">
                                            <div className="text-right">
                                                <span className="block text-xs text-slate-500 uppercase">Weight</span>
                                                <span className="font-mono font-bold text-slate-700">{item.weight}</span>
                                            </div>
                                            <div className="text-right">
                                                <span className="block text-xs text-slate-500 uppercase">Max</span>
                                                <span className="font-mono font-bold text-slate-700">{item.max_score}</span>
                                            </div>
                                        </div>
                                        {isEdit && item.id ? (
                                            <button
                                                onClick={() => deleteCriteriaMutation.mutate(item.id)}
                                                className="text-slate-400 hover:text-red-600 transition-colors"
                                            >
                                                <Trash2 size={16} />
                                            </button>
                                        ) : (
                                            <button
                                                onClick={() => handleDeleteLocalCriteria(index)}
                                                className="text-slate-400 hover:text-red-600 transition-colors"
                                            >
                                                <Trash2 size={16} />
                                            </button>
                                        )}
                                    </div>
                                ))
                            )}

                            {criteriaList.length > 0 && (
                                <div className="mt-4 pt-4 border-t flex justify-between items-center text-sm">
                                    <span className="font-medium text-slate-600">Total Weight:</span>
                                    <span className={`font-bold ${criteriaList.reduce((acc, c) => acc + Number(c.weight), 0) === 100
                                        ? 'text-green-600'
                                        : 'text-amber-600'
                                        }`}>
                                        {criteriaList.reduce((acc, c) => acc + Number(c.weight), 0)}
                                    </span>
                                </div>
                            )}
                        </div>
                    </Card>
                </div>
            </div>
        </div>
    );
};

export default ScoringModelForm;
