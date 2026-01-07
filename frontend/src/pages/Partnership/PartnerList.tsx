import React, { useState } from 'react';
import { Plus, Building, Globe, Briefcase } from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import { getPartners } from '../../services/api';
import { Link, useNavigate } from 'react-router-dom';
import { Card, Button, SearchInput, LoadingSpinner, EmptyState } from '../../components/common';

interface Partner {
    id: number;
    partner_code: string;
    name: string;
    type: string;
    tier: string;
    relationship_status: string;
    industry?: string;
    geography_focus?: string;
    contact_person?: string;
    email?: string;
}

const PartnerList: React.FC = () => {
    const navigate = useNavigate();
    const [searchTerm, setSearchTerm] = useState('');
    const [page, setPage] = useState(1);
    const limit = 12;

    const { data: response, isLoading, error } = useQuery({
        queryKey: ['partners', page, searchTerm],
        queryFn: () => getPartners({ page, limit, search: searchTerm })
    });

    const partners = response?.data || [];
    const pagination = response?.pagination || { current_page: 1, total_pages: 1, total_records: 0 };

    if (isLoading) return <LoadingSpinner text="Loading partners..." />;

    if (error) {
        return <div className="text-red-600">Error loading partners.</div>;
    }

    const getTierColor = (tier: string) => {
        switch (tier) {
            case 'Tier1': return 'bg-purple-100 text-purple-800 border-purple-200';
            case 'Tier2': return 'bg-blue-100 text-blue-800 border-blue-200';
            default: return 'bg-gray-100 text-gray-800 border-gray-200';
        }
    };

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'Active': return 'bg-emerald-100 text-emerald-800';
            case 'Prospect': return 'bg-amber-100 text-amber-800';
            default: return 'bg-slate-100 text-slate-800';
        }
    };

    return (
        <div className="space-y-6">
            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Partners</h1>
                    <p className="text-slate-500 mt-1">Manage vendor, strategic, and JV partners</p>
                </div>
                <Button icon={<Plus size={18} />} onClick={() => navigate('/partners/create')}>
                    Add Partner
                </Button>
            </div>

            <Card className="p-4 flex flex-col md:flex-row gap-4">
                <SearchInput
                    value={searchTerm}
                    onChange={(val) => { setSearchTerm(val); setPage(1); }}
                    placeholder="Search partners..."
                />
            </Card>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {partners.map((partner: Partner) => (
                    <Link
                        key={partner.id}
                        to={`/partners/${partner.id}`}
                        className="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-all overflow-hidden group"
                    >
                        <div className="p-6">
                            <div className="flex justify-between items-start mb-4">
                                <div className="p-3 bg-slate-50 rounded-lg group-hover:bg-slate-100 transition-colors">
                                    <Building size={24} className="text-slate-600" />
                                </div>
                                <span className={`px-2 py-1 rounded-full text-xs font-semibold border ${getTierColor(partner.tier)}`}>
                                    {partner.tier}
                                </span>
                            </div>

                            <h3 className="text-lg font-bold text-slate-900 mb-1">{partner.name}</h3>
                            <p className="text-sm text-slate-500 mb-4">{partner.type}</p>

                            <div className="space-y-2 mb-6">
                                {partner.industry && (
                                    <div className="flex items-center text-sm text-slate-600">
                                        <Briefcase size={16} className="mr-2 text-slate-400" />
                                        {partner.industry}
                                    </div>
                                )}
                                {partner.geography_focus && (
                                    <div className="flex items-center text-sm text-slate-600">
                                        <Globe size={16} className="mr-2 text-slate-400" />
                                        {partner.geography_focus}
                                    </div>
                                )}
                            </div>

                            <div className="pt-4 border-t border-slate-100 flex justify-between items-center">
                                <span className={`px-2 py-1 rounded-full text-xs font-medium ${getStatusColor(partner.relationship_status)}`}>
                                    {partner.relationship_status}
                                </span>
                                <span className="text-xs text-slate-400 font-mono">
                                    {partner.partner_code}
                                </span>
                            </div>
                        </div>
                    </Link>
                ))}
            </div>

            {partners.length === 0 && (
                <EmptyState
                    icon={<Building size={48} />}
                    title="No partners found"
                    description="Try adjusting your search"
                />
            )}

            {/* Simple Pagination */}
            {pagination.total_pages > 1 && (
                <div className="flex justify-between mt-4">
                    <Button variant="outline" disabled={page === 1} onClick={() => setPage(p => p - 1)}>Previous</Button>
                    <span className="text-slate-500 text-sm py-2">Page {page} of {pagination.total_pages}</span>
                    <Button variant="outline" disabled={page === pagination.total_pages} onClick={() => setPage(p => p + 1)}>Next</Button>
                </div>
            )}
        </div>
    );
};

export default PartnerList;
