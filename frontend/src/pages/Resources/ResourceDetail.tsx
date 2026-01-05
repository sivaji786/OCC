import React, { useState } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import {
    User, Mail, Phone, MapPin, Calendar,
    ArrowLeft, Edit, Trash2
} from 'lucide-react';
import { getResource } from '../../services/api';
import { Card, Button, LoadingSpinner } from '../../components/common';

const ResourceDetail: React.FC = () => {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const [activeTab, setActiveTab] = useState<'overview' | 'skills' | 'allocations'>('overview');

    const { data: resource, isLoading, error } = useQuery({
        queryKey: ['resource', id],
        queryFn: () => getResource(id!),
        enabled: !!id
    });

    if (isLoading) return <LoadingSpinner text="Loading resource profile..." />;
    if (error || !resource) return <div className="text-center py-10 text-red-600">Resource not found or error loading data.</div>;

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Available': return 'bg-emerald-100 text-emerald-800';
            case 'Allocated': return 'bg-blue-100 text-blue-800';
            case 'On Leave': return 'bg-amber-100 text-amber-800';
            default: return 'bg-slate-100 text-slate-800';
        }
    };

    return (
        <div className="max-w-6xl mx-auto space-y-6">
            {/* Header / Navigation */}
            <div className="flex items-center justify-between">
                <Button
                    variant="ghost"
                    onClick={() => navigate('/resources')}
                    className="flex items-center text-slate-600 hover:text-slate-900"
                >
                    <ArrowLeft size={18} className="mr-2" />
                    Back to Resources
                </Button>
                <div className="flex space-x-3">
                    {/* Placeholder for Edit/Delete for now */}
                    <Button variant="outline" className="text-slate-600">
                        <Edit size={16} className="mr-2" /> Edit
                    </Button>
                    <Button variant="outline" className="text-red-600 hover:bg-red-50 border-red-200">
                        <Trash2 size={16} className="mr-2" /> Delete
                    </Button>
                </div>
            </div>

            {/* Profile Header Card */}
            <Card className="p-0 overflow-hidden">
                <div className="bg-slate-900 h-32 w-full relative">
                    <div className="absolute -bottom-12 left-8">
                        <div className="w-24 h-24 rounded-full border-4 border-white bg-white shadow-md flex items-center justify-center">
                            <div className="w-22 h-22 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 font-bold text-3xl">
                                {resource.first_name?.[0]}{resource.last_name?.[0]}
                            </div>
                        </div>
                    </div>
                </div>
                <div className="pt-16 pb-6 px-8 flex justify-between items-start">
                    <div>
                        <h1 className="text-2xl font-bold text-slate-900">{resource.first_name} {resource.last_name}</h1>
                        <p className="text-slate-500 font-medium">{resource.role} • {resource.department || 'Unassigned'}</p>
                        <div className="mt-2 flex items-center space-x-4">
                            <span className={`inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold ${getStatusColor(resource.availability_status)}`}>
                                {resource.availability_status}
                            </span>
                            <span className="text-sm text-slate-400">ID: {resource.employee_id}</span>
                        </div>
                    </div>
                    <div className="text-right">
                        {resource.hourly_rate && (
                            <div className="text-slate-900 font-medium md:text-lg">
                                ${resource.hourly_rate}/hr
                            </div>
                        )}
                        <div className="text-slate-400 text-sm">{resource.resource_type}</div>
                    </div>
                </div>
            </Card>

            {/* Details Grid */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {/* Left Sidebar Info */}
                <div className="lg:col-span-1 space-y-6">
                    <Card className="p-6">
                        <h3 className="font-bold text-slate-900 mb-4 flex items-center">
                            <User size={18} className="mr-2 text-slate-400" />
                            Contact & Info
                        </h3>
                        <div className="space-y-4">
                            <div className="flex items-start">
                                <Mail size={16} className="mt-1 mr-3 text-slate-400 shrink-0" />
                                <div>
                                    <p className="text-xs text-slate-500 uppercase font-bold">Email</p>
                                    <p className="text-sm text-slate-700 break-all">{resource.email}</p>
                                </div>
                            </div>
                            <div className="flex items-start">
                                <Phone size={16} className="mt-1 mr-3 text-slate-400 shrink-0" />
                                <div>
                                    <p className="text-xs text-slate-500 uppercase font-bold">Phone</p>
                                    <p className="text-sm text-slate-700">{resource.phone || 'N/A'}</p>
                                </div>
                            </div>
                            <div className="flex items-start">
                                <MapPin size={16} className="mt-1 mr-3 text-slate-400 shrink-0" />
                                <div>
                                    <p className="text-xs text-slate-500 uppercase font-bold">Location</p>
                                    <p className="text-sm text-slate-700">{resource.location || 'N/A'}</p>
                                </div>
                            </div>
                            <div className="flex items-start">
                                <Calendar size={16} className="mt-1 mr-3 text-slate-400 shrink-0" />
                                <div>
                                    <p className="text-xs text-slate-500 uppercase font-bold">Start Date</p>
                                    <p className="text-sm text-slate-700">{resource.hire_date || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                    </Card>
                </div>

                {/* Main Content Tabs */}
                <div className="lg:col-span-2 space-y-6">
                    {/* Tabs */}
                    <div className="flex border-b border-slate-200">
                        <button
                            onClick={() => setActiveTab('overview')}
                            className={`px-6 py-3 text-sm font-medium border-b-2 transition-colors ${activeTab === 'overview' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700'
                                }`}
                        >
                            Overview
                        </button>
                        <button
                            onClick={() => setActiveTab('skills')}
                            className={`px-6 py-3 text-sm font-medium border-b-2 transition-colors ${activeTab === 'skills' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700'
                                }`}
                        >
                            Skills ({resource.skills?.length || 0})
                        </button>
                        <button
                            onClick={() => setActiveTab('allocations')}
                            className={`px-6 py-3 text-sm font-medium border-b-2 transition-colors ${activeTab === 'allocations' ? 'border-primary-500 text-primary-600' : 'border-transparent text-slate-500 hover:text-slate-700'
                                }`}
                        >
                            Allocations
                        </button>
                    </div>

                    <div className="min-h-[300px]">
                        {activeTab === 'skills' && (
                            <Card className="p-6">
                                <div className="flex justify-between items-center mb-6">
                                    <h4 className="font-bold text-slate-900">Skills & Competencies</h4>
                                    <Button size="sm" variant="outline"><Plus size={14} className="mr-1" /> Add Skill</Button>
                                </div>

                                {resource.skills && resource.skills.length > 0 ? (
                                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        {resource.skills.map((skill: any, idx: number) => (
                                            <div key={idx} className="p-3 border border-slate-100 rounded-lg flex justify-between items-center bg-slate-50">
                                                <div>
                                                    <p className="font-bold text-slate-800">{skill.skill_name}</p>
                                                    <p className="text-xs text-slate-500">{skill.years_of_experience ? `${skill.years_of_experience} years exp` : 'No exp data'}</p>
                                                </div>
                                                <span className={`text-xs font-bold px-2 py-1 rounded bg-white border border-slate-200 text-slate-600`}>
                                                    {skill.proficiency_level}
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <div className="text-center py-8 text-slate-500 text-sm">No skills listed yet.</div>
                                )}
                            </Card>
                        )}

                        {activeTab === 'allocations' && (
                            <Card className="p-6">
                                <h4 className="font-bold text-slate-900 mb-6">Project Allocations</h4>
                                {resource.allocations && resource.allocations.length > 0 ? (
                                    <div className="space-y-4">
                                        {resource.allocations.map((alloc: any) => (
                                            <div key={alloc.id} className="flex items-center justify-between p-4 border border-slate-100 rounded-lg hover:bg-slate-50 transition-colors">
                                                <div>
                                                    <h5 className="font-bold text-slate-800">Project #{alloc.project_id}</h5> {/* Ideally fetch Project Name */}
                                                    <p className="text-xs text-slate-500">{alloc.role_in_project}</p>
                                                </div>
                                                <div className="text-right">
                                                    <div className="font-bold text-primary-600 text-lg">{alloc.allocation_percentage}%</div>
                                                    <p className="text-xs text-slate-400">{alloc.start_date} - {alloc.end_date}</p>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <div className="text-center py-8 text-slate-500 text-sm">No allocations found.</div>
                                )}
                            </Card>
                        )}

                        {activeTab === 'overview' && (
                            <Card className="p-6">
                                <h4 className="font-bold text-slate-900 mb-4">Professional Overview</h4>
                                <p className="text-slate-600 text-sm leading-relaxed">
                                    {resource.first_name} is a {resource.role} in the {resource.department} department.
                                    They joined on {resource.hire_date} as a {resource.resource_type}.
                                </p>
                            </Card>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
};

// Quick helper for icon if needed
function Plus(props: any) {
    return (
        <svg
            {...props}
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="2"
            strokeLinecap="round"
            strokeLinejoin="round"
        >
            <path d="M5 12h14" />
            <path d="M12 5v14" />
        </svg>
    );
}

export default ResourceDetail;
