import React from 'react';
import { useQuery } from '@tanstack/react-query';
import { getProjectMilestones, getProjectRisks, getProjectResources, getProjectSuppliers } from '../../services/api';
import { CheckCircle, AlertTriangle, Users, Briefcase } from 'lucide-react';
import { LoadingSpinner, EmptyState } from '../../components/common/index.tsx';

interface TabContentProps {
    projectId: string;
    activeTab: string;
}

export const TabContent: React.FC<TabContentProps> = ({ projectId, activeTab }) => {
    // Milestones Tab
    const { data: milestones, isLoading: milestonesLoading } = useQuery({
        queryKey: ['milestones', projectId],
        queryFn: () => getProjectMilestones(projectId),
        enabled: activeTab === 'milestones'
    });

    // Risks Tab
    const { data: risks, isLoading: risksLoading } = useQuery({
        queryKey: ['risks', projectId],
        queryFn: () => getProjectRisks(projectId),
        enabled: activeTab === 'risks'
    });

    // Resources Tab
    const { data: resources, isLoading: resourcesLoading } = useQuery({
        queryKey: ['project-resources', projectId],
        queryFn: () => getProjectResources(projectId),
        enabled: activeTab === 'resources'
    });

    // Suppliers Tab
    const { data: suppliers, isLoading: suppliersLoading } = useQuery({
        queryKey: ['suppliers', projectId],
        queryFn: () => getProjectSuppliers(projectId),
        enabled: activeTab === 'suppliers'
    });

    if (activeTab === 'milestones') {
        if (milestonesLoading) return <LoadingSpinner text="Loading milestones..." />;

        return (
            <div className="space-y-4">
                {milestones && milestones.length > 0 ? (
                    milestones.map((milestone: any) => (
                        <div key={milestone.id} className="bg-white p-6 rounded-xl border border-slate-200">
                            <div className="flex items-start justify-between">
                                <div className="flex-1">
                                    <h3 className="font-bold text-slate-900">{milestone.name}</h3>
                                    <p className="text-sm text-slate-600 mt-1">{milestone.description}</p>
                                    <div className="flex items-center gap-4 mt-4 text-sm">
                                        <span className="text-slate-500">Due: {milestone.due_date}</span>
                                        <span className={`px-2 py-1 rounded text-xs font-bold ${milestone.status === 'Completed' ? 'bg-green-100 text-green-700' :
                                            milestone.status === 'In Progress' ? 'bg-blue-100 text-blue-700' :
                                                milestone.status === 'Delayed' ? 'bg-red-100 text-red-700' :
                                                    'bg-gray-100 text-gray-700'
                                            }`}>
                                            {milestone.status}
                                        </span>
                                    </div>
                                </div>
                                <div className="text-right">
                                    <div className="text-2xl font-bold text-primary-600">{milestone.completion_percentage}%</div>
                                    <div className="text-xs text-slate-500">Complete</div>
                                </div>
                            </div>
                            <div className="mt-4 bg-slate-100 rounded-full h-2">
                                <div
                                    className="bg-primary-600 h-2 rounded-full transition-all"
                                    style={{ width: `${milestone.completion_percentage}%` }}
                                />
                            </div>
                        </div>
                    ))
                ) : (
                    <EmptyState
                        icon={<CheckCircle size={48} />}
                        title="No milestones yet"
                        description="Add milestones to track project progress"
                    />
                )}
            </div>
        );
    }

    if (activeTab === 'risks') {
        if (risksLoading) return <LoadingSpinner text="Loading risks..." />;

        return (
            <div className="space-y-4">
                {risks && risks.length > 0 ? (
                    risks.map((risk: any) => (
                        <div key={risk.id} className="bg-white p-6 rounded-xl border border-slate-200">
                            <div className="flex items-start justify-between">
                                <div className="flex-1">
                                    <div className="flex items-center gap-2">
                                        <h3 className="font-bold text-slate-900">{risk.title}</h3>
                                        <span className={`px-2 py-0.5 rounded text-xs font-bold ${risk.risk_type === 'Issue' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'
                                            }`}>
                                            {risk.risk_type}
                                        </span>
                                    </div>
                                    <p className="text-sm text-slate-600 mt-2">{risk.description}</p>
                                    {risk.mitigation_plan && (
                                        <div className="mt-3 p-3 bg-blue-50 rounded-lg">
                                            <p className="text-xs font-semibold text-blue-900">Mitigation Plan:</p>
                                            <p className="text-sm text-blue-700 mt-1">{risk.mitigation_plan}</p>
                                        </div>
                                    )}
                                    <div className="flex items-center gap-4 mt-4 text-sm">
                                        <span className="text-slate-500">Owner: {risk.owner || 'Unassigned'}</span>
                                        <span className={`px-2 py-1 rounded text-xs font-bold ${risk.severity === 'Critical' ? 'bg-red-100 text-red-700' :
                                            risk.severity === 'High' ? 'bg-orange-100 text-orange-700' :
                                                risk.severity === 'Medium' ? 'bg-yellow-100 text-yellow-700' :
                                                    'bg-green-100 text-green-700'
                                            }`}>
                                            {risk.severity}
                                        </span>
                                        <span className={`px-2 py-1 rounded text-xs font-bold ${risk.status === 'Open' ? 'bg-red-100 text-red-700' :
                                            risk.status === 'Mitigated' ? 'bg-green-100 text-green-700' :
                                                'bg-gray-100 text-gray-700'
                                            }`}>
                                            {risk.status}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))
                ) : (
                    <EmptyState
                        icon={<AlertTriangle size={48} />}
                        title="No risks or issues"
                        description="No risks have been identified for this project"
                    />
                )}
            </div>
        );
    }

    if (activeTab === 'resources') {
        if (resourcesLoading) return <LoadingSpinner text="Loading resources..." />;

        return (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {resources && resources.length > 0 ? (
                    resources.map((resource: any) => (
                        <div key={resource.id} className="bg-white p-6 rounded-xl border border-slate-200">
                            <div className="flex items-center gap-4">
                                <div className="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold">
                                    {resource.first_name[0]}{resource.last_name[0]}
                                </div>
                                <div className="flex-1">
                                    <h3 className="font-bold text-slate-900">{resource.first_name} {resource.last_name}</h3>
                                    <p className="text-sm text-slate-600">{resource.role_in_project || resource.role}</p>
                                </div>
                            </div>
                            <div className="mt-4 space-y-2 text-sm">
                                <div className="flex justify-between">
                                    <span className="text-slate-500">Allocation:</span>
                                    <span className="font-semibold">{resource.allocation_percentage}%</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-slate-500">Type:</span>
                                    <span className="font-semibold">{resource.resource_type}</span>
                                </div>
                                {resource.start_date && (
                                    <div className="flex justify-between">
                                        <span className="text-slate-500">Period:</span>
                                        <span className="font-semibold">{resource.start_date} - {resource.end_date || 'Ongoing'}</span>
                                    </div>
                                )}
                            </div>
                        </div>
                    ))
                ) : (
                    <div className="col-span-2">
                        <EmptyState
                            icon={<Users size={48} />}
                            title="No resources assigned"
                            description="Assign team members to this project"
                        />
                    </div>
                )}
            </div>
        );
    }

    if (activeTab === 'suppliers') {
        if (suppliersLoading) return <LoadingSpinner text="Loading suppliers..." />;

        return (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {suppliers && suppliers.length > 0 ? (
                    suppliers.map((supplier: any) => (
                        <div key={supplier.id} className="bg-white p-6 rounded-xl border border-slate-200">
                            <div className="flex items-start justify-between">
                                <div className="flex-1">
                                    <h3 className="font-bold text-slate-900">{supplier.supplier_name}</h3>
                                    <p className="text-sm text-slate-600">{supplier.service_category}</p>
                                </div>
                                <span className={`px-2 py-1 rounded text-xs font-bold ${supplier.status === 'Active' ? 'bg-green-100 text-green-700' :
                                    supplier.status === 'Pending' ? 'bg-yellow-100 text-yellow-700' :
                                        'bg-gray-100 text-gray-700'
                                    }`}>
                                    {supplier.status}
                                </span>
                            </div>
                            <div className="mt-4 space-y-2 text-sm">
                                {supplier.contact_person && (
                                    <div>
                                        <span className="text-slate-500">Contact: </span>
                                        <span className="font-semibold">{supplier.contact_person}</span>
                                    </div>
                                )}
                                {supplier.email && (
                                    <div>
                                        <span className="text-slate-500">Email: </span>
                                        <span className="font-semibold">{supplier.email}</span>
                                    </div>
                                )}
                                {supplier.contract_value && (
                                    <div>
                                        <span className="text-slate-500">Contract Value: </span>
                                        <span className="font-semibold text-primary-600">${parseFloat(supplier.contract_value).toLocaleString()}</span>
                                    </div>
                                )}
                                {supplier.contract_start_date && (
                                    <div>
                                        <span className="text-slate-500">Contract Period: </span>
                                        <span className="font-semibold">{supplier.contract_start_date} - {supplier.contract_end_date}</span>
                                    </div>
                                )}
                            </div>
                        </div>
                    ))
                ) : (
                    <div className="col-span-2">
                        <EmptyState
                            icon={<Briefcase size={48} />}
                            title="No suppliers"
                            description="Add suppliers and vendors for this project"
                        />
                    </div>
                )}
            </div>
        );
    }

    return null;
};
