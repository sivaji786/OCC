import React, { useState, useEffect } from 'react';
import { Building2, Check, Users, Shield, Key } from 'lucide-react';
import { Link, useLocation } from 'react-router-dom';

const API_URL = import.meta.env.VITE_API_URL;

const GeneralSettings: React.FC = () => {
    const location = useLocation();
    const [companyTypes, setCompanyTypes] = useState<any[]>([]);
    const [currentCompanyType, setCurrentCompanyType] = useState<any>(null);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);

    const tabs = [
        { name: 'General', path: '/settings', icon: Building2 },
        { name: 'Users', path: '/settings/users', icon: Users },
        { name: 'Roles', path: '/settings/roles', icon: Shield },
        { name: 'Rights', path: '/settings/rights', icon: Key },
    ];

    useEffect(() => {
        fetchData();
    }, []);

    const fetchData = async () => {
        try {
            const [typesRes, currentRes] = await Promise.all([
                fetch(`${API_URL}/settings/company-types`, {
                    headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
                }),
                fetch(`${API_URL}/settings/current-company-type`, {
                    headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` }
                })
            ]);
            const types = await typesRes.json();
            const current = await currentRes.json();
            setCompanyTypes(Array.isArray(types) ? types : []);
            setCurrentCompanyType(current?.company_type || null);
        } catch (error) {
            console.error('Error fetching settings:', error);
            setCompanyTypes([]);
            setCurrentCompanyType(null);
        } finally {
            setLoading(false);
        }
    };

    const handleSelectCompanyType = async (typeId: number) => {
        setSaving(true);
        try {
            await fetch(`${API_URL}/settings/company-type`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                },
                body: JSON.stringify({ company_type_id: typeId })
            });
            await fetchData();
        } catch (error) {
            console.error('Error setting company type:', error);
        } finally {
            setSaving(false);
        }
    };

    if (loading) return <div className="p-6">Loading...</div>;

    return (
        <div className="p-6">
            <div className="mb-8">
                <h1 className="text-2xl font-bold text-gray-800 mb-2">Settings</h1>
                <p className="text-gray-600">Configure your organization's settings and preferences</p>
            </div>

            {/* Tabs */}
            <div className="border-b border-gray-200 mb-6">
                <nav className="flex gap-8">
                    {tabs.map((tab) => {
                        const Icon = tab.icon;
                        const isActive = location.pathname === tab.path;
                        return (
                            <Link
                                key={tab.path}
                                to={tab.path}
                                className={`flex items-center gap-2 pb-4 border-b-2 transition-colors ${isActive
                                        ? 'border-blue-600 text-blue-600'
                                        : 'border-transparent text-gray-600 hover:text-gray-900 hover:border-gray-300'
                                    }`}
                            >
                                <Icon size={20} />
                                <span className="font-medium">{tab.name}</span>
                            </Link>
                        );
                    })}
                </nav>
            </div>

            {/* General Settings Content */}
            <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div className="flex items-center gap-3 mb-6">
                    <Building2 className="text-blue-600" size={24} />
                    <div>
                        <h2 className="text-lg font-bold text-gray-900">Company Type</h2>
                        <p className="text-sm text-gray-500">Select your organization's industry type to customize available roles</p>
                    </div>
                </div>

                {currentCompanyType && (
                    <div className="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-lg">
                        <p className="text-sm font-medium text-blue-900">Current Selection</p>
                        <p className="text-lg font-bold text-blue-700">{currentCompanyType.name}</p>
                        <p className="text-sm text-blue-600 mt-1">{currentCompanyType.core_business}</p>
                    </div>
                )}

                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {companyTypes.map((type) => (
                        <button
                            key={type.id}
                            onClick={() => handleSelectCompanyType(type.id)}
                            disabled={saving || currentCompanyType?.id === type.id}
                            className={`p-4 border-2 rounded-lg text-left transition-all ${currentCompanyType?.id === type.id
                                    ? 'border-blue-500 bg-blue-50'
                                    : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'
                                } ${saving ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'}`}
                        >
                            <div className="flex justify-between items-start">
                                <div className="flex-1">
                                    <h3 className="font-semibold text-gray-900 mb-1">{type.name}</h3>
                                    <p className="text-sm text-gray-600">{type.core_business}</p>
                                </div>
                                {currentCompanyType?.id === type.id && (
                                    <Check className="text-blue-600 flex-shrink-0" size={20} />
                                )}
                            </div>
                        </button>
                    ))}
                </div>

                {saving && (
                    <div className="mt-4 text-center text-sm text-gray-600">
                        Saving...
                    </div>
                )}
            </div>
        </div>
    );
};

export default GeneralSettings;
