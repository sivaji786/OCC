import React, { useState } from 'react';
import { Users, Plus, MapPin, Mail, Briefcase } from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import { getResources } from '../../services/api';
import { Link, useNavigate } from 'react-router-dom';
import { Card, Button, SearchInput, LoadingSpinner, EmptyState } from '../../components/common/index.tsx';

interface Resource {
    id: string;
    employee_id: string;
    first_name: string;
    last_name: string;
    email: string;
    phone?: string;
    resource_type: string;
    role: string;
    department?: string;
    location?: string;
    availability_status: string;
    hourly_rate?: string;
    hire_date?: string;
    contract_end_date?: string;
    skills?: Array<{
        skill_name: string;
        proficiency_level: string;
    }>;
}

const ResourceList: React.FC = () => {
    const navigate = useNavigate();
    const [searchTerm, setSearchTerm] = useState('');
    const [filterType, setFilterType] = useState('All');
    const [filterStatus, setFilterStatus] = useState('All');

    const { data: resources = [], isLoading, error } = useQuery({
        queryKey: ['resources'],
        queryFn: getResources
    });

    if (isLoading) {
        return <LoadingSpinner text="Loading resources..." />;
    }

    if (error) {
        return (
            <div className="flex items-center justify-center h-64 text-red-600">
                Error loading resources
            </div>
        );
    }

    const filteredResources = resources.filter((resource: Resource) => {
        const matchesSearch =
            resource.first_name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            resource.last_name.toLowerCase().includes(searchTerm.toLowerCase()) ||
            resource.employee_id.toLowerCase().includes(searchTerm.toLowerCase()) ||
            resource.role.toLowerCase().includes(searchTerm.toLowerCase());

        const matchesType = filterType === 'All' || resource.resource_type === filterType;
        const matchesStatus = filterStatus === 'All' || resource.availability_status === filterStatus;

        return matchesSearch && matchesType && matchesStatus;
    });

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Available':
                return 'bg-emerald-50 text-emerald-700';
            case 'Allocated':
                return 'bg-blue-50 text-blue-700';
            case 'On Leave':
                return 'bg-amber-50 text-amber-700';
            default:
                return 'bg-slate-100 text-slate-700';
        }
    };

    const getTypeColor = (type: string) => {
        switch (type) {
            case 'Employee':
                return 'bg-primary-50 text-primary-700';
            case 'Contractor':
                return 'bg-purple-50 text-purple-700';
            case 'Consultant':
                return 'bg-indigo-50 text-indigo-700';
            default:
                return 'bg-slate-100 text-slate-700';
        }
    };

    return (
        <div className="space-y-6">
            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Resource Pool</h1>
                    <p className="text-slate-500 mt-1">Manage team members, contractors, and consultants</p>
                </div>
                <Button icon={<Plus size={18} />} onClick={() => navigate('/resources/create')}>
                    Add Resource
                </Button>
            </div>

            <Card className="p-4 flex flex-col md:flex-row gap-4">
                <SearchInput
                    value={searchTerm}
                    onChange={setSearchTerm}
                    placeholder="Search by name, ID, or role..."
                />
                <div className="flex gap-2">
                    <select
                        value={filterType}
                        onChange={(e) => setFilterType(e.target.value)}
                        className="bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    >
                        <option>All Types</option>
                        <option>Employee</option>
                        <option>Contractor</option>
                        <option>Consultant</option>
                    </select>
                    <select
                        value={filterStatus}
                        onChange={(e) => setFilterStatus(e.target.value)}
                        className="bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                    >
                        <option>All Status</option>
                        <option>Available</option>
                        <option>Allocated</option>
                        <option>On Leave</option>
                    </select>
                </div>
            </Card>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {filteredResources.map((resource: Resource) => (
                    <Link
                        key={resource.id}
                        to={`/resources/${resource.id}`}
                        className="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all overflow-hidden group"
                    >
                        <div className="p-6">
                            <div className="flex items-start justify-between mb-4">
                                <div className="flex items-center space-x-3">
                                    <div className="w-12 h-12 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white font-bold text-lg">
                                        {resource.first_name[0]}{resource.last_name[0]}
                                    </div>
                                    <div>
                                        <h3 className="font-bold text-slate-900 group-hover:text-primary-600 transition-colors">
                                            {resource.first_name} {resource.last_name}
                                        </h3>
                                        <p className="text-xs text-slate-500">{resource.employee_id}</p>
                                    </div>
                                </div>
                            </div>

                            <div className="space-y-2 mb-4">
                                <div className="flex items-center text-sm text-slate-600">
                                    <Briefcase size={14} className="mr-2 text-slate-400" />
                                    {resource.role}
                                </div>
                                {resource.location && (
                                    <div className="flex items-center text-sm text-slate-600">
                                        <MapPin size={14} className="mr-2 text-slate-400" />
                                        {resource.location}
                                    </div>
                                )}
                                <div className="flex items-center text-sm text-slate-600">
                                    <Mail size={14} className="mr-2 text-slate-400" />
                                    {resource.email}
                                </div>
                            </div>

                            <div className="flex items-center justify-between pt-4 border-t border-slate-100">
                                <span className={`inline-flex items-center px-2 py-1 rounded text-xs font-bold ${getTypeColor(resource.resource_type)}`}>
                                    {resource.resource_type}
                                </span>
                                <span className={`inline-flex items-center px-2 py-1 rounded text-xs font-bold ${getStatusColor(resource.availability_status)}`}>
                                    {resource.availability_status}
                                </span>
                            </div>

                            {resource.skills && resource.skills.length > 0 && (
                                <div className="mt-4 pt-4 border-t border-slate-100">
                                    <div className="flex flex-wrap gap-1">
                                        {resource.skills.slice(0, 3).map((skill, idx) => (
                                            <span key={idx} className="inline-flex items-center px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-xs">
                                                {skill.skill_name}
                                            </span>
                                        ))}
                                        {resource.skills.length > 3 && (
                                            <span className="inline-flex items-center px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-xs">
                                                +{resource.skills.length - 3} more
                                            </span>
                                        )}
                                    </div>
                                </div>
                            )}
                        </div>
                    </Link>
                ))}
            </div>

            {filteredResources.length === 0 && (
                <EmptyState
                    icon={<Users size={48} />}
                    title="No resources found"
                    description="Try adjusting your search or filters"
                />
            )}
        </div >
    );
};

export default ResourceList;
