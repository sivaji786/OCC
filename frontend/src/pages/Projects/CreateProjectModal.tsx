import React, { useState } from 'react';
import { Modal } from '../../components/common/Modal.tsx';
import { Button } from '../../components/common/index.tsx';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { createProject } from '../../services/api';

interface CreateProjectModalProps {
    isOpen: boolean;
    onClose: () => void;
}

export const CreateProjectModal: React.FC<CreateProjectModalProps> = ({ isOpen, onClose }) => {
    const queryClient = useQueryClient();
    const [formData, setFormData] = useState({
        code: '',
        name: '',
        sponsor: '',
        status: 'In Progress',
        start_date: '',
        baseline_budget: '',
        percent_complete: '0'
    });

    const [errors, setErrors] = useState<Record<string, string>>({});

    const createMutation = useMutation({
        mutationFn: createProject,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['projects'] });
            onClose();
            resetForm();
        },
        onError: (error: any) => {
            console.error('Error creating project:', error);
            setErrors({ submit: 'Failed to create project. Please try again.' });
        }
    });

    const resetForm = () => {
        setFormData({
            code: '',
            name: '',
            sponsor: '',
            status: 'In Progress',
            start_date: '',
            baseline_budget: '',
            percent_complete: '0'
        });
        setErrors({});
    };

    const validate = () => {
        const newErrors: Record<string, string> = {};

        if (!formData.code.trim()) newErrors.code = 'Project code is required';
        if (!formData.name.trim()) newErrors.name = 'Project name is required';
        if (!formData.start_date) newErrors.start_date = 'Start date is required';
        if (!formData.baseline_budget || parseFloat(formData.baseline_budget) <= 0) {
            newErrors.baseline_budget = 'Valid budget is required';
        }

        setErrors(newErrors);
        return Object.keys(newErrors).length === 0;
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        if (!validate()) return;

        createMutation.mutate(formData);
    };

    const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => {
        const { name, value } = e.target;
        setFormData(prev => ({ ...prev, [name]: value }));
        // Clear error for this field
        if (errors[name]) {
            setErrors(prev => ({ ...prev, [name]: '' }));
        }
    };

    return (
        <Modal isOpen={isOpen} onClose={onClose} title="Create New Project" size="lg">
            <form onSubmit={handleSubmit} className="space-y-4">
                <div className="grid grid-cols-2 gap-4">
                    {/* Project Code */}
                    <div>
                        <label className="block text-sm font-medium text-slate-700 mb-1">
                            Project Code <span className="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="code"
                            value={formData.code}
                            onChange={handleChange}
                            className={`w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 ${errors.code ? 'border-red-500' : 'border-slate-300'
                                }`}
                            placeholder="PRJ-2024-001"
                        />
                        {errors.code && <p className="text-red-500 text-xs mt-1">{errors.code}</p>}
                    </div>

                    {/* Status */}
                    <div>
                        <label className="block text-sm font-medium text-slate-700 mb-1">
                            Status
                        </label>
                        <select
                            name="status"
                            value={formData.status}
                            onChange={handleChange}
                            className="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        >
                            <option>In Progress</option>
                            <option>Healthy</option>
                            <option>At Risk</option>
                            <option>On Hold</option>
                            <option>Paused</option>
                        </select>
                    </div>
                </div>

                {/* Project Name */}
                <div>
                    <label className="block text-sm font-medium text-slate-700 mb-1">
                        Project Name <span className="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        value={formData.name}
                        onChange={handleChange}
                        className={`w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 ${errors.name ? 'border-red-500' : 'border-slate-300'
                            }`}
                        placeholder="Strategic Expansion Initiative"
                    />
                    {errors.name && <p className="text-red-500 text-xs mt-1">{errors.name}</p>}
                </div>

                {/* Sponsor */}
                <div>
                    <label className="block text-sm font-medium text-slate-700 mb-1">
                        Sponsor
                    </label>
                    <input
                        type="text"
                        name="sponsor"
                        value={formData.sponsor}
                        onChange={handleChange}
                        className="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                        placeholder="John Doe"
                    />
                </div>

                <div className="grid grid-cols-2 gap-4">
                    {/* Start Date */}
                    <div>
                        <label className="block text-sm font-medium text-slate-700 mb-1">
                            Start Date <span className="text-red-500">*</span>
                        </label>
                        <input
                            type="date"
                            name="start_date"
                            value={formData.start_date}
                            onChange={handleChange}
                            className={`w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 ${errors.start_date ? 'border-red-500' : 'border-slate-300'
                                }`}
                        />
                        {errors.start_date && <p className="text-red-500 text-xs mt-1">{errors.start_date}</p>}
                    </div>

                    {/* Baseline Budget */}
                    <div>
                        <label className="block text-sm font-medium text-slate-700 mb-1">
                            Baseline Budget <span className="text-red-500">*</span>
                        </label>
                        <input
                            type="number"
                            name="baseline_budget"
                            value={formData.baseline_budget}
                            onChange={handleChange}
                            className={`w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 ${errors.baseline_budget ? 'border-red-500' : 'border-slate-300'
                                }`}
                            placeholder="1000000"
                            step="0.01"
                        />
                        {errors.baseline_budget && <p className="text-red-500 text-xs mt-1">{errors.baseline_budget}</p>}
                    </div>
                </div>

                {/* Error Message */}
                {errors.submit && (
                    <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        {errors.submit}
                    </div>
                )}

                {/* Actions */}
                <div className="flex justify-end space-x-3 pt-4 border-t border-slate-200">
                    <Button
                        type="button"
                        variant="outline"
                        onClick={() => {
                            onClose();
                            resetForm();
                        }}
                    >
                        Cancel
                    </Button>
                    <Button
                        type="submit"
                        disabled={createMutation.isPending}
                    >
                        {createMutation.isPending ? 'Creating...' : 'Create Project'}
                    </Button>
                </div>
            </form>
        </Modal>
    );
};
