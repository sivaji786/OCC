import React, { useState } from 'react';
import {
    Plus,
    Filter,
    ChevronRight,
    Calendar,
    DollarSign,
    Users
} from 'lucide-react';
import { Link } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { getProjects } from '../../services/api';
import { Card, Button, SearchInput, LoadingSpinner } from '../../components/common/index.tsx';
import { CreateProjectModal } from './CreateProjectModal.tsx';

interface Project {
    id: string;
    code: string;
    name: string;
    sponsor?: string;
    status: string;
    percent_complete: string;
    baseline_budget: string;
    start_date: string;
    business_unit_id?: string;
    project_type_id?: string;
}

const ProjectList: React.FC = () => {
    const [searchTerm, setSearchTerm] = useState('');
    const [statusFilter, setStatusFilter] = useState('All Status');
    const [isCreateModalOpen, setIsCreateModalOpen] = useState(false);
    const [page, setPage] = useState(1);
    const limit = 9; // Grid 3x3

    const { data: response, isLoading, error } = useQuery({
        queryKey: ['projects', page, searchTerm, statusFilter],
        queryFn: () => getProjects({
            page,
            limit,
            search: searchTerm,
            status: statusFilter === 'All Status' ? undefined : statusFilter
        })
    });

    // Handle both old (array) and new (object) format gracefully during transition if needed, 
    // but we know it returns object now.
    const projects = response?.data || [];
    const pagination = response?.pagination || { current_page: 1, total_pages: 1, total_records: 0 };

    if (isLoading) {
        return <LoadingSpinner text="Loading projects..." />;
    }

    if (error) {
        return <div className="flex items-center justify-center h-64 text-red-600">Error loading projects</div>;
    }

    // Client-side filtering is no longer needed if backend handles it, 
    // but the backend `status` filter was added. 
    // Start search/filter on Backend is implemented for search, and I added status filter to Projects.php.
    // So distinct client-side filter logic can be removed/simplified if fully relying on backend.
    // For now, I rely on backend for filtering.

    return (
        <div className="space-y-6">
            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Current Projects</h1>
                    <p className="text-slate-500 mt-1">Manage and track projects under execution</p>
                </div>
                <Button icon={<Plus size={18} />} onClick={() => setIsCreateModalOpen(true)}>
                    Create Project
                </Button>
            </div>


            <Card className="p-4 flex flex-col md:flex-row gap-4">
                <SearchInput
                    value={searchTerm}
                    onChange={(val) => { setSearchTerm(val); setPage(1); }}
                    placeholder="Search project by name or code..."
                />
                <div className="flex gap-2">
                    <button className="inline-flex items-center px-3 py-2 border border-slate-200 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50">
                        <Filter size={18} className="mr-2" />
                        Filters
                    </button>
                    <select
                        value={statusFilter}
                        onChange={(e) => { setStatusFilter(e.target.value); setPage(1); }}
                        className="bg-white border border-slate-200 rounded-lg py-2 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 outline-none"
                    >
                        <option>All Status</option>
                        <option>In Progress</option>
                        <option>Healthy</option>
                        <option>At Risk</option>
                        <option>On Hold</option>
                    </select>
                </div>
            </Card>


            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {projects.map((project: Project) => (
                    <div key={project.id} className="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col">
                        <div className="p-6 flex-1">
                            <div className="flex items-center justify-between mb-4">
                                <span className="text-xs font-bold text-slate-400 uppercase tracking-widest">{project.code}</span>
                                <span className={`inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider ${project.status === 'Healthy' || project.status === 'In Progress' ? 'bg-emerald-50 text-emerald-700' :
                                    project.status === 'At Risk' ? 'bg-amber-50 text-amber-700' :
                                        project.status === 'Paused' ? 'bg-slate-100 text-slate-700' : 'bg-blue-50 text-blue-700'
                                    }`}>
                                    {project.status}
                                </span>
                            </div>
                            <h3 className="font-bold text-slate-900 line-clamp-1">{project.name}</h3>
                            <p className="text-sm text-slate-500 mt-2 flex items-center">
                                <Users size={14} className="mr-2" />
                                {project.sponsor || 'No sponsor'}
                            </p>

                            <div className="mt-6 space-y-4">
                                <div>
                                    <div className="flex justify-between text-xs mb-1.5 font-medium">
                                        <span className="text-slate-500">Progress</span>
                                        <span className="text-slate-900">{project.percent_complete}%</span>
                                    </div>
                                    <div className="w-full bg-slate-100 rounded-full h-1.5">
                                        <div
                                            className="bg-primary-500 h-1.5 rounded-full transition-all duration-500"
                                            style={{ width: `${project.percent_complete}%` }}
                                        ></div>
                                    </div>
                                </div>

                                <div className="grid grid-cols-2 gap-4">
                                    <div className="flex items-center text-xs text-slate-500">
                                        <Calendar size={14} className="mr-2 text-slate-400" />
                                        {project.start_date}
                                    </div>
                                    <div className="flex items-center text-xs text-slate-500">
                                        <DollarSign size={14} className="mr-2 text-slate-400" />
                                        ${parseFloat(project.baseline_budget).toLocaleString()}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div className="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                            <div className="flex -space-x-2">
                                {[1, 2, 3].map(i => (
                                    <div key={i} className="h-7 w-7 rounded-full border-2 border-white bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">
                                        {i === 1 ? 'SC' : i === 2 ? 'JW' : 'ER'}
                                    </div>
                                ))}
                            </div>
                            <Link to={`/projects/${project.id}`} className="text-primary-600 hover:text-primary-700 flex items-center text-sm font-bold transition-colors">
                                Details
                                <ChevronRight size={16} className="ml-1" />
                            </Link>
                        </div>
                    </div>
                ))}
            </div>

            {/* Pagination Controls */}
            {pagination.total_pages > 1 && (
                <div className="flex justify-between items-center pt-4">
                    <span className="text-sm text-slate-500">
                        Page {pagination.current_page} of {pagination.total_pages} ({pagination.total_records} projects)
                    </span>
                    <div className="flex gap-2">
                        <Button
                            variant="outline"
                            disabled={page === 1}
                            onClick={() => setPage(p => Math.max(1, p - 1))}
                        >
                            Previous
                        </Button>
                        <Button
                            variant="outline"
                            disabled={page === pagination.total_pages}
                            onClick={() => setPage(p => Math.min(pagination.total_pages, p + 1))}
                        >
                            Next
                        </Button>
                    </div>
                </div>
            )}

            <CreateProjectModal
                isOpen={isCreateModalOpen}
                onClose={() => setIsCreateModalOpen(false)}
            />
        </div >
    );
};

export default ProjectList;
