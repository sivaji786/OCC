import React, { useState, useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { ArrowLeft } from 'lucide-react';
import { Button, Card, LoadingSpinner } from '../../components/common/index.tsx';
import {
    createBusinessUnit, updateBusinessUnit, getBusinessUnits,
    createProjectType, updateProjectType, getProjectTypes,
    createSkill, updateSkill, getSkills,
    createDepartment, updateDepartment, getDepartments,
    createLocation, updateLocation, getLocations,
    createScoringModel, updateScoringModel, getScoringModels,
    createSector, updateSector, getSectors,
    createRiskCategory, updateRiskCategory, getRiskCategories,
    createCurrency, updateCurrency, getCurrencies
} from '../../services/api';

const entityConfigs: any = {
    'scoring-models': {
        title: 'Scoring Model',
        apiCreate: createScoringModel,
        apiUpdate: updateScoringModel,
        apiGet: getScoringModels,
        fields: [
            { name: 'name', label: 'Model Name', required: true },
            { name: 'description', label: 'Description', type: 'textarea' },
            { name: 'active_flag', label: 'Active Status', type: 'select', options: ['true', 'false'] } // simplified for now
        ]
    },
    'business-units': {
        title: 'Business Unit',
        apiCreate: createBusinessUnit,
        apiUpdate: updateBusinessUnit,
        apiGet: getBusinessUnits,
        fields: [
            { name: 'code', label: 'Code', required: true },
            { name: 'name', label: 'Name', required: true },
            { name: 'description', label: 'Description', type: 'textarea' },
            { name: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'] }
        ]
    },
    'project-types': {
        title: 'Project Type',
        apiCreate: createProjectType,
        apiUpdate: updateProjectType,
        apiGet: getProjectTypes,
        fields: [
            { name: 'code', label: 'Code', required: true },
            { name: 'name', label: 'Name', required: true },
            { name: 'description', label: 'Description', type: 'textarea' },
            { name: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'] }
        ]
    },
    'skills': {
        title: 'Skill',
        apiCreate: createSkill,
        apiUpdate: updateSkill,
        apiGet: getSkills,
        fields: [
            { name: 'name', label: 'Name', required: true },
            { name: 'category', label: 'Category' },
            { name: 'description', label: 'Description', type: 'textarea' },
            { name: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'] }
        ]
    },
    'departments': {
        title: 'Department',
        apiCreate: createDepartment,
        apiUpdate: updateDepartment,
        apiGet: getDepartments,
        fields: [
            { name: 'code', label: 'Code', required: true },
            { name: 'name', label: 'Name', required: true },
            { name: 'manager_name', label: 'Manager Name' },
            { name: 'description', label: 'Description', type: 'textarea' },
            { name: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'] }
        ]
    },
    'locations': {
        title: 'Location',
        apiCreate: createLocation,
        apiUpdate: updateLocation,
        apiGet: getLocations,
        fields: [
            { name: 'name', label: 'Name', required: true },
            { name: 'city', label: 'City' },
            { name: 'country', label: 'Country' },
            { name: 'address', label: 'Address', type: 'textarea' },
            { name: 'status', label: 'Status', type: 'select', options: ['Active', 'Inactive'] }
        ]
    },
    'sectors': {
        title: 'Sector',
        apiCreate: createSector,
        apiUpdate: updateSector,
        apiGet: getSectors,
        fields: [
            { name: 'name', label: 'Name', required: true }
        ]
    },
    'risk-categories': {
        title: 'Risk Category',
        apiCreate: createRiskCategory,
        apiUpdate: updateRiskCategory,
        apiGet: getRiskCategories,
        fields: [
            { name: 'name', label: 'Name', required: true }
        ]
    },
    'currencies': {
        title: 'Currency',
        apiCreate: createCurrency,
        apiUpdate: updateCurrency,
        apiGet: getCurrencies,
        fields: [
            { name: 'code', label: 'Code', required: true },
            { name: 'symbol', label: 'Symbol' }
        ]
    }
};

const MasterDataForm: React.FC = () => {
    const { entity, id } = useParams<{ entity: string; id?: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [formData, setFormData] = useState<any>({ status: 'Active' });

    const config = entityConfigs[entity!];
    const isEdit = !!id;

    const { data: items = [] } = useQuery({
        queryKey: [entity],
        queryFn: config.apiGet,
        enabled: isEdit,
    });

    useEffect(() => {
        if (isEdit && items && Array.isArray(items)) {
            const item = items.find((i: any) => i.id === parseInt(id!));
            if (item) {
                setFormData(item);
            }
        }
    }, [isEdit, items, id]);

    const createMutation = useMutation({
        mutationFn: config.apiCreate,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: [entity] });
            navigate('/master-data');
        },
    });

    const updateMutation = useMutation({
        mutationFn: (data: any) => config.apiUpdate(parseInt(id!), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: [entity] });
            navigate('/master-data');
        },
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (isEdit) {
            updateMutation.mutate(formData);
        } else {
            createMutation.mutate(formData);
        }
    };

    const handleBack = () => {
        navigate('/master-data');
    };

    if (isEdit && !formData.id) {
        return <LoadingSpinner text="Loading..." />;
    }

    return (
        <div className="space-y-6">
            <div className="flex items-center gap-4">
                <button
                    onClick={handleBack}
                    className="p-2 hover:bg-slate-100 rounded-lg transition-colors"
                >
                    <ArrowLeft size={20} />
                </button>
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">
                        {isEdit ? 'Edit' : 'Create'} {config.title}
                    </h1>
                    <p className="text-slate-500 mt-1">
                        {isEdit ? 'Update' : 'Add new'} {config.title.toLowerCase()} information
                    </p>
                </div>
            </div>

            <Card className="p-6">
                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {config.fields.map((field: any) => (
                            <div key={field.name} className={field.type === 'textarea' ? 'md:col-span-2' : ''}>
                                <label className="block text-sm font-medium text-slate-700 mb-2">
                                    {field.label} {field.required && <span className="text-red-500">*</span>}
                                </label>
                                {field.type === 'textarea' ? (
                                    <textarea
                                        value={formData[field.name] || ''}
                                        onChange={(e) => setFormData({ ...formData, [field.name]: e.target.value })}
                                        required={field.required}
                                        rows={4}
                                        className="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                    />
                                ) : field.type === 'select' ? (
                                    <select
                                        value={formData[field.name] || ''}
                                        onChange={(e) => setFormData({ ...formData, [field.name]: e.target.value })}
                                        required={field.required}
                                        className="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                    >
                                        {field.options.map((opt: string) => (
                                            <option key={opt} value={opt}>{opt}</option>
                                        ))}
                                    </select>
                                ) : (
                                    <input
                                        type="text"
                                        value={formData[field.name] || ''}
                                        onChange={(e) => setFormData({ ...formData, [field.name]: e.target.value })}
                                        required={field.required}
                                        className="w-full border border-slate-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                    />
                                )}
                            </div>
                        ))}
                    </div>

                    <div className="flex justify-end gap-3 pt-6 border-t">
                        <Button type="button" variant="outline" onClick={handleBack}>
                            Cancel
                        </Button>
                        <Button type="submit" disabled={createMutation.isPending || updateMutation.isPending}>
                            {isEdit ? 'Update' : 'Create'} {config.title}
                        </Button>
                    </div>
                </form>
            </Card>
        </div>
    );
};

export default MasterDataForm;
