import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import { Save, X, AlertCircle } from 'lucide-react';
import { createResource as apiCreateResource, getDepartments, getLocations } from '../../services/api';
import { Card, Button, Input, LoadingSpinner } from '../../components/common';

interface ResourceFormData {
    first_name: string;
    last_name: string;
    email: string;
    employee_id: string;
    resource_type: string;
    role: string;
    department: string;
    location: string;
    hourly_rate?: number;
    phone?: string;
    hire_date?: string;
    contract_end_date?: string;
}

const CreateResource: React.FC = () => {
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [submitError, setSubmitError] = useState<string | null>(null);

    const { register, handleSubmit, formState: { errors }, watch } = useForm<ResourceFormData>({
        defaultValues: {
            resource_type: 'Employee'
        }
    });

    const resourceType = watch('resource_type');

    // Fetch Master Data
    const { data: departments = [] } = useQuery({
        queryKey: ['departments'],
        queryFn: getDepartments
    });

    const { data: locations = [] } = useQuery({
        queryKey: ['locations'],
        queryFn: getLocations
    });

    const createMutation = useMutation({
        mutationFn: (data: any) => {
            // Ensure payload matches backend expectations
            const payload = {
                ...data,
                // Add default status
                availability_status: 'Available'
            };
            return apiCreateResource(payload);
        },
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['resources'] });
            navigate('/resources');
        },
        onError: (error: any) => {
            setSubmitError(error.response?.data?.messages?.error || 'Failed to create resource. Please check the inputs.');
            console.error('Create resource error:', error);
        }
    });

    const onSubmit = (data: ResourceFormData) => {
        setSubmitError(null);
        createMutation.mutate(data);
    };

    return (
        <div className="max-w-4xl mx-auto space-y-6">
            <div className="flex items-center justify-between">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Add New Resource</h1>
                    <p className="text-slate-500 mt-1">Create a profile for a new team member, contractor, or consultant.</p>
                </div>
                <Button
                    variant="outline"
                    onClick={() => navigate('/resources')}
                    className="text-slate-600"
                >
                    <X size={18} className="mr-2" />
                    Cancel
                </Button>
            </div>

            {submitError && (
                <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center">
                    <AlertCircle size={20} className="mr-2" />
                    {submitError}
                </div>
            )}

            <form onSubmit={handleSubmit(onSubmit)}>
                <Card className="p-6 space-y-8">
                    {/* Basic Information */}
                    <div>
                        <h3 className="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-2">Basic Information</h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <Input
                                label="First Name"
                                {...register('first_name', { required: 'First name is required' })}
                                error={errors.first_name?.message}
                                placeholder="e.g. John"
                            />
                            <Input
                                label="Last Name"
                                {...register('last_name', { required: 'Last name is required' })}
                                error={errors.last_name?.message}
                                placeholder="e.g. Doe"
                            />
                            <Input
                                label="Email Address"
                                type="email"
                                {...register('email', {
                                    required: 'Email is required',
                                    pattern: {
                                        value: /^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}$/i,
                                        message: "Invalid email address"
                                    }
                                })}
                                error={errors.email?.message}
                                placeholder="john.doe@company.com"
                            />
                            <Input
                                label="Employee ID / Reference"
                                {...register('employee_id', { required: 'Employee ID is required' })}
                                error={errors.employee_id?.message}
                                placeholder="e.g. EMP-2024-001"
                            />
                            <Input
                                label="Phone Number"
                                {...register('phone')}
                                placeholder="+1 (555) 000-0000"
                            />
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Resource Type</label>
                                <select
                                    {...register('resource_type')}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="Employee">Employee</option>
                                    <option value="Contractor">Contractor</option>
                                    <option value="Consultant">Consultant</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {/* Role & Location */}
                    <div>
                        <h3 className="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-2">Role & Location</h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <Input
                                label="Job Role / Title"
                                {...register('role', { required: 'Role is required' })}
                                error={errors.role?.message}
                                placeholder="e.g. Senior Developer"
                            />
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Department</label>
                                <select // Assuming departments have a 'name' field based on master data
                                    {...register('department')}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="">Select Department</option>
                                    {departments.map((dept: any) => (
                                        <option key={dept.id} value={dept.name}>{dept.name}</option>
                                    ))}
                                    {/* Fallback if no master data */}
                                    <option value="Engineering">Engineering</option>
                                    <option value="Unassigned">Unassigned</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-sm font-bold text-slate-700 mb-1">Location</label>
                                <select
                                    {...register('location')}
                                    className="w-full rounded-lg border-slate-300 focus:ring-primary-500 focus:border-primary-500"
                                >
                                    <option value="">Select Location</option>
                                    {locations.map((loc: any) => (
                                        <option key={loc.id} value={loc.city}>{loc.city}, {loc.country}</option>
                                    ))}
                                    <option value="Remote">Remote</option>
                                </select>
                            </div>
                            <Input // Only relevant for contractors/consultants usually, but useful for costing
                                label="Hourly Rate (USD)"
                                type="number"
                                {...register('hourly_rate')}
                                placeholder="0.00"
                            />
                        </div>
                    </div>

                    {/* Dates */}
                    <div>
                        <h3 className="text-lg font-bold text-slate-900 mb-4 border-b border-slate-100 pb-2">Timeline</h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <Input
                                label="Start / Hire Date"
                                type="date"
                                {...register('hire_date')}
                            />
                            {resourceType !== 'Employee' && (
                                <Input
                                    label="Contract End Date"
                                    type="date"
                                    {...register('contract_end_date')}
                                />
                            )}
                        </div>
                    </div>

                    <div className="flex justify-end pt-6 border-t border-slate-100 space-x-4">
                        <Button
                            variant="outline"
                            type="button"
                            onClick={() => navigate('/resources')}
                            className="w-24"
                        >
                            Cancel
                        </Button>
                        <Button
                            type="submit"
                            disabled={createMutation.isPending}
                            className="bg-primary-600 hover:bg-primary-700 text-white w-32"
                        >
                            {createMutation.isPending ? <LoadingSpinner size="sm" /> : (
                                <>
                                    <Save size={18} className="mr-2" />
                                    Save
                                </>
                            )}
                        </Button>
                    </div>
                </Card>
            </form>
        </div>
    );
};

export default CreateResource;
