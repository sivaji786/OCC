import React, { useState } from 'react';
import {
    ArrowLeft,
    CheckCircle,
    AlertTriangle,
    Users,
    Paperclip,
    Activity,
    ChevronRight
} from 'lucide-react';
import { Link, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { getProject } from '../../services/api';
import { LoadingSpinner } from '../../components/common/index.tsx';
import { TabContent } from './TabContent.tsx';

const ProjectDetail: React.FC = () => {
    const { id } = useParams<{ id: string }>();
    const [activeTab, setActiveTab] = useState('overview');

    const { data: project, isLoading, error } = useQuery({
        queryKey: ['project', id],
        queryFn: () => getProject(id!),
        enabled: !!id
    });

    if (isLoading) {
        return <LoadingSpinner text="Loading project details..." />;
    }

    if (error || !project) {
        return (
            <div className="flex items-center justify-center h-64 text-red-600">
                Error loading project details
            </div>
        );
    }

    const tabs = [
        { id: 'overview', name: 'Overview', icon: Activity },
        { id: 'milestones', name: 'Milestones & Tasks', icon: CheckCircle },
        { id: 'risks', name: 'Risks & Issues', icon: AlertTriangle },
        { id: 'resources', name: 'Resources', icon: Users },
        { id: 'suppliers', name: 'Suppliers', icon: Paperclip },
    ];

    return (
        <div className="space-y-6">
            <div className="flex items-center space-x-4">
                <Link to="/projects" className="p-2 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors">
                    <ArrowLeft size={18} className="text-slate-600" />
                </Link>
                <div>
                    <div className="flex items-center space-x-3">
                        <h1 className="text-2xl font-bold text-slate-900">{project.name}</h1>
                        <span className={`text-[10px] font-bold px-2 py-0.5 rounded border uppercase tracking-wider ${project.status === 'Healthy' || project.status === 'In Progress' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' :
                            project.status === 'At Risk' ? 'bg-amber-50 text-amber-700 border-amber-100' :
                                project.status === 'Paused' ? 'bg-slate-100 text-slate-700 border-slate-200' :
                                    'bg-blue-50 text-blue-700 border-blue-100'
                            }`}>
                            {project.status}
                        </span>
                    </div>
                    <p className="text-slate-500 text-sm mt-1">
                        {project.code} • {project.sponsor || 'No sponsor'}
                    </p>
                </div>
            </div>

            {/* Tabs */}
            <div className="border-b border-slate-200 overflow-x-auto">
                <nav className="flex space-x-8 min-w-max">
                    {tabs.map((tab) => (
                        <button
                            key={tab.id}
                            onClick={() => setActiveTab(tab.id)}
                            className={`py-4 px-1 border-b-2 font-medium text-sm flex items-center space-x-2 transition-all ${activeTab === tab.id
                                ? 'border-primary-600 text-primary-600'
                                : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'
                                }`}
                        >
                            <tab.icon size={18} />
                            <span>{tab.name}</span>
                        </button>
                    ))}
                </nav>
            </div>

            {activeTab === 'overview' && (
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div className="lg:col-span-2 space-y-8">
                        <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <h3 className="font-bold text-slate-900 border-b border-slate-100 pb-4 mb-4">Project Description</h3>
                            <p className="text-slate-600 text-sm leading-relaxed">
                                This project aims to optimize the supply chain operations across the EMEA region by implementing a new decentralized logistics hub strategy.
                                Key objectives include reducing delivery lead times by 20% and lowering operational costs by 15% within the first 12 months post-implementation.
                            </p>

                            <div className="grid grid-cols-2 md:grid-cols-4 gap-6 mt-8">
                                <div className="space-y-1">
                                    <p className="text-xs text-slate-500 font-medium">Start Date</p>
                                    <p className="text-sm font-bold text-slate-900">Jan 10, 2024</p>
                                </div>
                                <div className="space-y-1">
                                    <p className="text-xs text-slate-500 font-medium">Planned End</p>
                                    <p className="text-sm font-bold text-slate-900">Nov 15, 2024</p>
                                </div>
                                <div className="space-y-1">
                                    <p className="text-xs text-slate-500 font-medium">Baseline Budget</p>
                                    <p className="text-sm font-bold text-slate-900">$450,000</p>
                                </div>
                                <div className="space-y-1">
                                    <p className="text-xs text-slate-500 font-medium">Current Variance</p>
                                    <p className="text-sm font-bold text-emerald-600">+$12,500</p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <h3 className="font-bold text-slate-900 border-b border-slate-100 pb-4 mb-4">Recent Milestones</h3>
                            <div className="space-y-6">
                                {[
                                    { name: 'Ph 1: Strategy & Discovery', status: 'Completed', date: 'Feb 15, 2024', progress: 100 },
                                    { name: 'Ph 2: Legal & Compliance', status: 'In Progress', date: 'Mar 30, 2024', progress: 65 },
                                    { name: 'Ph 3: Tech Integration', status: 'Pending', date: 'May 15, 2024', progress: 0 },
                                ].map((m, i) => (
                                    <div key={i} className="flex items-center justify-between">
                                        <div className="flex items-center space-x-4">
                                            <div className={`h-10 w-10 rounded-full flex items-center justify-center ${m.status === 'Completed' ? 'bg-emerald-100 text-emerald-600' :
                                                m.status === 'In Progress' ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-400'
                                                }`}>
                                                {m.status === 'Completed' ? <CheckCircle size={20} /> : <Activity size={20} />}
                                            </div>
                                            <div>
                                                <p className="text-sm font-bold text-slate-900">{m.name}</p>
                                                <p className="text-xs text-slate-500 mt-0.5">Target: {m.date}</p>
                                            </div>
                                        </div>
                                        <div className="text-right">
                                            <p className="text-xs font-bold text-slate-700">{m.progress}%</p>
                                            <div className="w-24 bg-slate-100 h-1 rounded-full mt-1">
                                                <div className="bg-primary-500 h-1 rounded-full" style={{ width: `${m.progress}%` }}></div>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>

                    <div className="space-y-8">
                        <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <h3 className="font-bold text-slate-900 mb-6">Overall Progress</h3>
                            <div className="relative flex items-center justify-center h-48">
                                <div className="text-center">
                                    <p className="text-4xl font-extrabold text-slate-900">65%</p>
                                    <p className="text-xs text-slate-500 font-bold uppercase tracking-wider mt-1">Total Complete</p>
                                </div>
                                <svg className="absolute w-44 h-44 -rotate-90">
                                    <circle cx="88" cy="88" r="80" fill="transparent" stroke="#f1f5f9" strokeWidth="8" />
                                    <circle cx="88" cy="88" r="80" fill="transparent" stroke="#0ea5e9" strokeWidth="8" strokeDasharray="502.4" strokeDashoffset={502.4 * (1 - 0.65)} strokeLinecap="round" />
                                </svg>
                            </div>
                            <div className="mt-8 grid grid-cols-2 gap-4">
                                <div className="bg-slate-50 p-3 rounded-lg text-center border border-slate-100">
                                    <p className="text-xl font-bold text-slate-900">42</p>
                                    <p className="text-[10px] text-slate-500 font-bold uppercase">Tasks Done</p>
                                </div>
                                <div className="bg-slate-50 p-3 rounded-lg text-center border border-slate-100">
                                    <p className="text-xl font-bold text-slate-900">18</p>
                                    <p className="text-[10px] text-slate-500 font-bold uppercase">Open Tasks</p>
                                </div>
                            </div>
                        </div>

                        <div className="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                            <h3 className="font-bold text-slate-900 mb-4">Risk Exposure</h3>
                            <div className="space-y-4">
                                <div className="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-100">
                                    <div className="flex items-center space-x-3 text-red-700">
                                        <AlertTriangle size={18} />
                                        <span className="text-sm font-bold">1 High Risk</span>
                                    </div>
                                    <ChevronRight size={16} className="text-red-400" />
                                </div>
                                <div className="flex items-center justify-between p-3 bg-amber-50 rounded-lg border border-amber-100">
                                    <div className="flex items-center space-x-3 text-amber-700">
                                        <AlertTriangle size={18} />
                                        <span className="text-sm font-bold">3 Medium Risks</span>
                                    </div>
                                    <ChevronRight size={16} className="text-amber-400" />
                                </div>
                            </div>
                            <button className="w-full mt-6 py-2 text-primary-600 font-bold text-sm border border-primary-200 rounded-lg hover:bg-primary-50 transition-colors">
                                View Risk Register
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* Tab Content */}
            {activeTab !== 'overview' && (
                <TabContent projectId={id!} activeTab={activeTab} />
            )}
        </div>
    );
};

export default ProjectDetail;
