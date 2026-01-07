import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { ClipboardCheck, Save, AlertCircle, CheckCircle } from 'lucide-react';
import { getFeasibility, saveFeasibility } from '../../../services/api';
import { LoadingSpinner, Button, Card } from '../../../components/common/index.tsx';

interface FeasibilityTabProps {
    opportunityId: string;
}

const FeasibilityTab: React.FC<FeasibilityTabProps> = ({ opportunityId }) => {
    const queryClient = useQueryClient();
    const [isEditing, setIsEditing] = useState(false);
    const [formData, setFormData] = useState<any>({});

    const { data: feasibility, isLoading } = useQuery({
        queryKey: ['feasibility', opportunityId],
        queryFn: () => getFeasibility(Number(opportunityId)),
        enabled: !!opportunityId,
    });

    const mutation = useMutation({
        mutationFn: (data: any) => saveFeasibility(Number(opportunityId), data),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: ['feasibility', opportunityId] });
            setIsEditing(false);
        },
    });

    const handleStart = () => {
        setFormData({
            status: 'Draft',
            scope_summary: '',
            technical_analysis: '',
            financial_analysis: '',
            operational_analysis: '',
            risks_summary: '',
            recommendation: 'Proceed',
        });
        setIsEditing(true);
    };

    const handleEdit = () => {
        setFormData(feasibility);
        setIsEditing(true);
    };

    const handleCancel = () => {
        setIsEditing(false);
        setFormData({});
    };

    const handleSave = () => {
        mutation.mutate(formData);
    };

    if (isLoading) return <LoadingSpinner />;

    if (!feasibility && !isEditing) {
        return (
            <div className="space-y-6">
                <h3 className="text-lg font-bold text-slate-900">Feasibility Study</h3>
                <div className="bg-white border border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-center">
                    <ClipboardCheck size={48} className="text-slate-300 mb-4" />
                    <h4 className="font-bold text-slate-700">No Feasibility Study Started</h4>
                    <p className="text-slate-500 text-sm mt-2 max-w-md">
                        Initialize a feasibility study to assess scope, technical requirements, and financial viability.
                    </p>
                    <button
                        onClick={handleStart}
                        className="mt-6 px-4 py-2 bg-primary-600 text-white rounded-lg text-sm font-bold hover:bg-primary-700 transition-colors"
                    >
                        Start Feasibility Study
                    </button>
                </div>
            </div>
        );
    }

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <h3 className="text-lg font-bold text-slate-900">Feasibility Study</h3>
                {!isEditing && (
                    <Button onClick={handleEdit} variant="outline" size="sm">
                        Edit Study
                    </Button>
                )}
            </div>

            {isEditing ? (
                <div className="space-y-6">
                    <Card className="p-6">
                        <div className="grid grid-cols-1 gap-6">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Scope Summary</label>
                                <textarea
                                    value={formData.scope_summary || ''}
                                    onChange={(e) => setFormData({ ...formData, scope_summary: e.target.value })}
                                    rows={3}
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                    placeholder="Define the scope of the project..."
                                />
                            </div>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Technical Analysis</label>
                                    <textarea
                                        value={formData.technical_analysis || ''}
                                        onChange={(e) => setFormData({ ...formData, technical_analysis: e.target.value })}
                                        rows={4}
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                        placeholder="Technical requirements and feasibility..."
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Financial Analysis</label>
                                    <textarea
                                        value={formData.financial_analysis || ''}
                                        onChange={(e) => setFormData({ ...formData, financial_analysis: e.target.value })}
                                        rows={4}
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                        placeholder="Cost estimation and ROI analysis..."
                                    />
                                </div>
                            </div>
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Operational Analysis</label>
                                    <textarea
                                        value={formData.operational_analysis || ''}
                                        onChange={(e) => setFormData({ ...formData, operational_analysis: e.target.value })}
                                        rows={4}
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                        placeholder="Operational impact and resource needs..."
                                    />
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Risk Summary</label>
                                    <textarea
                                        value={formData.risks_summary || ''}
                                        onChange={(e) => setFormData({ ...formData, risks_summary: e.target.value })}
                                        rows={4}
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                        placeholder="Key risks and mitigation strategies..."
                                    />
                                </div>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Final Recommendation</label>
                                    <select
                                        value={formData.recommendation || 'Proceed'}
                                        onChange={(e) => setFormData({ ...formData, recommendation: e.target.value })}
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                    >
                                        <option value="Proceed">Proceed with Project</option>
                                        <option value="Hold">Hold / More Info Needed</option>
                                        <option value="Reject">Reject / Not Feasible</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-sm font-medium text-slate-700 mb-1">Status</label>
                                    <select
                                        value={formData.status || 'Draft'}
                                        onChange={(e) => setFormData({ ...formData, status: e.target.value })}
                                        className="w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary-500 focus:outline-none"
                                    >
                                        <option value="Draft">Draft</option>
                                        <option value="Under Review">Under Review</option>
                                        <option value="Approved">Approved</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div className="mt-6 flex justify-end space-x-3 border-t pt-4">
                            <Button variant="outline" onClick={handleCancel}>Cancel</Button>
                            <Button onClick={handleSave} disabled={mutation.isPending}>
                                <Save size={16} className="mr-2" />
                                {mutation.isPending ? 'Saving...' : 'Save Study'}
                            </Button>
                        </div>
                    </Card>
                </div>
            ) : (
                <div className="grid grid-cols-1 gap-6">
                    {/* Status Card */}
                    <div className={`p-4 rounded-lg border flex items-center justify-between ${feasibility.recommendation === 'Proceed' ? 'bg-green-50 border-green-200' :
                            feasibility.recommendation === 'Reject' ? 'bg-red-50 border-red-200' :
                                'bg-amber-50 border-amber-200'
                        }`}>
                        <div className="flex items-center">
                            {feasibility.recommendation === 'Proceed' ? <CheckCircle className="text-green-600 mr-3" /> : <AlertCircle className="text-amber-600 mr-3" />}
                            <div>
                                <h4 className="font-bold text-slate-900">Recommendation: {feasibility.recommendation}</h4>
                                <p className="text-sm text-slate-600">Status: <span className="font-medium">{feasibility.status}</span> • Version: {feasibility.version_number}</p>
                            </div>
                        </div>
                        <div className="text-right text-xs text-slate-500">
                            Last Updated: {new Date(feasibility.updated_at || feasibility.created_at).toLocaleDateString()}
                        </div>
                    </div>

                    <Card className="p-6 space-y-6">
                        <Section title="Scope Summary" content={feasibility.scope_summary} />
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <Section title="Technical Analysis" content={feasibility.technical_analysis} />
                            <Section title="Financial Analysis" content={feasibility.financial_analysis} />
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <Section title="Operational Analysis" content={feasibility.operational_analysis} />
                            <Section title="Risk Summary" content={feasibility.risks_summary} />
                        </div>
                    </Card>
                </div>
            )}
        </div>
    );
};

const Section = ({ title, content }: { title: string, content: string }) => (
    <div>
        <h5 className="font-bold text-slate-800 mb-2 border-b pb-1">{title}</h5>
        <p className="text-slate-600 text-sm whitespace-pre-wrap leading-relaxed">
            {content || <span className="italic text-slate-400">No content provided.</span>}
        </p>
    </div>
);

export default FeasibilityTab;
