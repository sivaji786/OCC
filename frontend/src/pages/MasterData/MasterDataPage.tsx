import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import { Building2, FolderKanban, Award, Users, MapPin, Plus, Search, Edit2, Trash2, Target, Wallet } from 'lucide-react';
import {
    getBusinessUnits, deleteBusinessUnit,
    getProjectTypes, deleteProjectType,
    getSkills, deleteSkill,
    getDepartments, deleteDepartment,
    getLocations, deleteLocation,
    getSectors, deleteSector,
    getRiskCategories, deleteRiskCategory,
    getCurrencies, deleteCurrency,
    getScoringModels, deleteScoringModel
} from '../../services/api';
import { LoadingSpinner, EmptyState, Button, Card } from '../../components/common/index.tsx';

const MasterDataPage: React.FC = () => {
    const [activeTab, setActiveTab] = useState('business-units');
    const [searchTerm, setSearchTerm] = useState('');
    const queryClient = useQueryClient();
    const navigate = useNavigate();

    const tabs = [
        { id: 'business-units', name: 'Business Units', icon: Building2, apiGet: getBusinessUnits, apiDelete: deleteBusinessUnit },
        { id: 'project-types', name: 'Project Types', icon: FolderKanban, apiGet: getProjectTypes, apiDelete: deleteProjectType },
        { id: 'scoring-models', name: 'Scoring Models', icon: Award, apiGet: getScoringModels, apiDelete: deleteScoringModel },
        { id: 'skills', name: 'Skills', icon: Award, apiGet: getSkills, apiDelete: deleteSkill },
        { id: 'departments', name: 'Departments', icon: Users, apiGet: getDepartments, apiDelete: deleteDepartment },
        { id: 'locations', name: 'Locations', icon: MapPin, apiGet: getLocations, apiDelete: deleteLocation },
        { id: 'sectors', name: 'Sectors', icon: Target, apiGet: getSectors, apiDelete: deleteSector },
        { id: 'risk-categories', name: 'Risk Categories', icon: Award, apiGet: getRiskCategories, apiDelete: deleteRiskCategory },
        { id: 'currencies', name: 'Currencies', icon: Wallet, apiGet: getCurrencies, apiDelete: deleteCurrency },
    ];

    const tabConfig: any = {
        'business-units': { singular: 'Business Unit', columns: ['Code', 'Name', 'Status'] },
        'project-types': { singular: 'Project Type', columns: ['Code', 'Name', 'Status'] },
        'scoring-models': { singular: 'Scoring Model', columns: ['Name', 'Description', 'Active'] },
        'skills': { singular: 'Skill', columns: ['Name', 'Category', 'Status'] },
        'departments': { singular: 'Department', columns: ['Code', 'Name', 'Manager', 'Status'] },
        'locations': { singular: 'Location', columns: ['Name', 'City', 'Country', 'Status'] },
        'sectors': { singular: 'Sector', columns: ['Name'] },
        'risk-categories': { singular: 'Risk Category', columns: ['Name'] },
        'currencies': { singular: 'Currency', columns: ['Code', 'Symbol'] },
    };

    const currentTab = tabs.find(t => t.id === activeTab)!;
    const config = tabConfig[activeTab];

    const { data: items = [], isLoading } = useQuery({
        queryKey: [activeTab],
        queryFn: currentTab.apiGet,
    });

    const deleteMutation = useMutation({
        mutationFn: currentTab.apiDelete,
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: [activeTab] });
        },
    });

    const filteredItems = items.filter((item: any) => {
        const searchLower = searchTerm.toLowerCase();
        return (
            item.name?.toLowerCase().includes(searchLower) ||
            item.code?.toLowerCase().includes(searchLower) ||
            item.category?.toLowerCase().includes(searchLower)
        );
    });

    const handleAdd = () => {
        navigate(`/master-data/${activeTab}/create`);
    };

    const handleEdit = (id: number) => {
        navigate(`/master-data/${activeTab}/edit/${id}`);
    };

    const handleDelete = (id: number) => {
        if (confirm('Are you sure you want to delete this item?')) {
            deleteMutation.mutate(id);
        }
    };

    return (
        <div className="space-y-6">
            <div>
                <h1 className="text-2xl font-bold text-slate-900">Master Data Management</h1>
                <p className="text-slate-500 mt-1">Manage reference data and lookup values</p>
            </div>

            {/* Tabs */}
            <div className="border-b border-slate-200">
                <nav className="flex space-x-8 overflow-x-auto">
                    {tabs.map((tab) => (
                        <button
                            key={tab.id}
                            onClick={() => {
                                setActiveTab(tab.id);
                                setSearchTerm('');
                            }}
                            className={`py-4 px-1 border-b-2 font-medium text-sm flex items-center space-x-2 transition-all whitespace-nowrap ${activeTab === tab.id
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

            {/* Search and Actions */}
            <Card className="p-4">
                <div className="flex items-center justify-between gap-4">
                    <div className="flex-1 relative max-w-md">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
                        <input
                            type="text"
                            placeholder={`Search ${currentTab.name.toLowerCase()}...`}
                            value={searchTerm}
                            onChange={(e) => setSearchTerm(e.target.value)}
                            className="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500"
                        />
                    </div>
                    <Button icon={<Plus size={18} />} onClick={handleAdd}>
                        Add {config.singular}
                    </Button>
                </div>
            </Card>

            {/* Data Table */}
            {isLoading ? (
                <LoadingSpinner text={`Loading ${currentTab.name.toLowerCase()}...`} />
            ) : filteredItems.length > 0 ? (
                <Card>
                    <div className="overflow-x-auto">
                        <table className="w-full">
                            <thead className="bg-slate-50 border-b border-slate-200">
                                <tr>
                                    {config.columns.map((col: string) => (
                                        <th key={col} className="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase">
                                            {col}
                                        </th>
                                    ))}
                                    <th className="px-6 py-3 text-right text-xs font-semibold text-slate-600 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-200">
                                {filteredItems.map((item: any) => (
                                    <tr key={item.id} className="hover:bg-slate-50">
                                        {config.columns.map((col: string) => {
                                            let content = '-';
                                            if (col === 'Code') content = item.code;
                                            else if (col === 'Name') content = item.name;
                                            else if (col === 'Status') {
                                                content = (
                                                    <span className={`inline-flex px-2 py-1 text-xs font-semibold rounded ${item.status === 'Active'
                                                        ? 'bg-green-100 text-green-800'
                                                        : 'bg-gray-100 text-gray-800'
                                                        }`}>
                                                        {item.status}
                                                    </span>
                                                ) as any;
                                            }
                                            else if (col === 'Active') {
                                                content = (
                                                    <span className={`inline-flex px-2 py-1 text-xs font-semibold rounded ${item.active_flag == 1
                                                        ? 'bg-green-100 text-green-800'
                                                        : 'bg-red-100 text-red-800'
                                                        }`}>
                                                        {item.active_flag == 1 ? 'Yes' : 'No'}
                                                    </span>
                                                ) as any;
                                            }
                                            else if (col === 'Category') content = item.category;
                                            else if (col === 'Manager') content = item.manager_name;
                                            else if (col === 'City') content = item.city;
                                            else if (col === 'Country') content = item.country;
                                            else if (col === 'Symbol') content = item.symbol;
                                            else if (col === 'Description') content = item.description;

                                            return (
                                                <td key={col} className="px-6 py-4 text-sm text-slate-900">
                                                    {content}
                                                </td>
                                            );
                                        })}
                                        <td className="px-6 py-4 text-right">
                                            <button
                                                onClick={() => handleEdit(item.id)}
                                                className="text-primary-600 hover:text-primary-800 font-medium mr-3 inline-flex items-center gap-1"
                                            >
                                                <Edit2 size={14} /> Edit
                                            </button>
                                            <button
                                                onClick={() => handleDelete(item.id)}
                                                className="text-red-600 hover:text-red-800 font-medium inline-flex items-center gap-1"
                                            >
                                                <Trash2 size={14} /> Delete
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </Card>
            ) : (
                <Card className="p-12">
                    <EmptyState
                        icon={React.createElement(currentTab.icon, { size: 48 })}
                        title={`No ${currentTab.name.toLowerCase()} found`}
                        description={searchTerm ? 'Try adjusting your search' : `Add your first ${config.singular.toLowerCase()}`}
                    />
                </Card>
            )}
        </div>
    );
};

export default MasterDataPage;
