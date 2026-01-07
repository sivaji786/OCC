import React, { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import {
    getCapitalRequest,
    changeCapitalRequestStatus,
    getCapitalRequestStatusHistory,
    getAllowedStatuses
} from '../../services/api';
import { ArrowLeft, DollarSign, Activity, Calendar, User, ChevronDown } from 'lucide-react';
import StatusBadge from '../../components/StatusBadge';
import StatusTimeline from '../../components/StatusTimeline';

const CapitalRequestDetail: React.FC = () => {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const [data, setData] = useState<any>(null);
    const [loading, setLoading] = useState(true);
    const [statusHistory, setStatusHistory] = useState<any[]>([]);
    const [allowedStatuses, setAllowedStatuses] = useState<any[]>([]);
    const [showStatusChange, setShowStatusChange] = useState(false);
    const [selectedStatus, setSelectedStatus] = useState('');
    const [statusComments, setStatusComments] = useState('');
    const [activeTab, setActiveTab] = useState<'details' | 'history'>('details');

    useEffect(() => {
        if (id) {
            fetchDetails(Number(id));
            fetchStatusHistory(Number(id));
            fetchAllowedStatuses(Number(id));
        }
    }, [id]);

    const fetchDetails = async (requestId: number) => {
        try {
            const result = await getCapitalRequest(requestId);
            setData(result);
        } catch (error) {
            console.error("Error fetching request details", error);
        } finally {
            setLoading(false);
        }
    };

    const fetchStatusHistory = async (requestId: number) => {
        try {
            const history = await getCapitalRequestStatusHistory(requestId);
            setStatusHistory(history);
        } catch (error) {
            console.error("Error fetching status history", error);
        }
    };

    const fetchAllowedStatuses = async (requestId: number) => {
        try {
            const statuses = await getAllowedStatuses(requestId);
            setAllowedStatuses(statuses);
        } catch (error) {
            console.error("Error fetching allowed statuses", error);
        }
    };

    const handleStatusChange = async () => {
        if (!id || !selectedStatus) return;

        try {
            await changeCapitalRequestStatus(Number(id), {
                status: selectedStatus,
                comments: statusComments,
                user_id: 1 // Should come from auth context
            });

            // Refresh data
            await fetchDetails(Number(id));
            await fetchStatusHistory(Number(id));
            await fetchAllowedStatuses(Number(id));

            // Reset form
            setShowStatusChange(false);
            setSelectedStatus('');
            setStatusComments('');
        } catch (error: any) {
            console.error("Error changing status", error);
            alert(error.response?.data?.message || 'Failed to change status');
        }
    };

    if (loading) return <div className="p-6 flex justify-center items-center h-64">Loading...</div>;
    if (!data) return <div className="p-6">Request not found</div>;

    const { request, workflow_steps, allocation } = data;

    return (
        <div className="p-6 max-w-6xl mx-auto">
            {/* Header */}
            <div className="flex items-center gap-4 mb-8">
                <button
                    onClick={() => navigate('/capital/requests')}
                    className="p-2 hover:bg-gray-100 rounded-full transition-colors"
                >
                    <ArrowLeft size={24} className="text-gray-600" />
                </button>
                <div className="flex-1">
                    <h1 className="text-2xl font-bold text-gray-800">{request.title}</h1>
                    <p className="text-sm text-gray-500">{request.request_number}</p>
                </div>
                <div className="flex items-center gap-3">
                    <StatusBadge status={request.status} />
                    {allowedStatuses.length > 0 && (
                        <button
                            onClick={() => setShowStatusChange(!showStatusChange)}
                            className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                        >
                            Change Status
                            <ChevronDown size={16} />
                        </button>
                    )}
                </div>
            </div>

            {/* Status Change Modal */}
            {showStatusChange && (
                <div className="mb-6 bg-white rounded-xl shadow-lg border border-gray-200 p-6">
                    <h3 className="text-lg font-bold text-gray-900 mb-4">Change Request Status</h3>
                    <div className="space-y-4">
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-2">
                                New Status
                            </label>
                            <select
                                value={selectedStatus}
                                onChange={(e) => setSelectedStatus(e.target.value)}
                                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                            >
                                <option value="">Select status...</option>
                                {allowedStatuses.map((status) => (
                                    <option key={status.value} value={status.value}>
                                        {status.label} - {status.description}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <label className="block text-sm font-medium text-gray-700 mb-2">
                                Comments
                            </label>
                            <textarea
                                value={statusComments}
                                onChange={(e) => setStatusComments(e.target.value)}
                                rows={3}
                                className="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                                placeholder="Add comments about this status change..."
                            />
                        </div>
                        <div className="flex gap-3 justify-end">
                            <button
                                onClick={() => setShowStatusChange(false)}
                                className="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                onClick={handleStatusChange}
                                disabled={!selectedStatus}
                                className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors"
                            >
                                Update Status
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* Tabs */}
            <div className="mb-6 border-b border-gray-200">
                <div className="flex gap-6">
                    <button
                        onClick={() => setActiveTab('details')}
                        className={`pb-3 px-1 font-medium transition-colors ${activeTab === 'details'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-gray-500 hover:text-gray-700'
                            }`}
                    >
                        Request Details
                    </button>
                    <button
                        onClick={() => setActiveTab('history')}
                        className={`pb-3 px-1 font-medium transition-colors ${activeTab === 'history'
                            ? 'text-blue-600 border-b-2 border-blue-600'
                            : 'text-gray-500 hover:text-gray-700'
                            }`}
                    >
                        Status History
                    </button>
                </div>
            </div>

            {/* Tab Content */}
            {activeTab === 'details' ? (
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {/* Main Content */}
                    <div className="lg:col-span-2 space-y-6">
                        {/* Key Information Card */}
                        <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h2 className="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <Activity size={20} className="text-blue-600" /> Request Details
                            </h2>

                            <div className="grid grid-cols-2 gap-6 mb-6">
                                <div>
                                    <p className="text-xs text-gray-500 uppercase font-semibold mb-1">Total Amount</p>
                                    <div className="flex items-center text-xl font-bold text-gray-900">
                                        <DollarSign size={20} className="text-gray-400 mr-1" />
                                        {request.currency} {parseFloat(request.requested_amount).toLocaleString()}
                                    </div>
                                </div>
                                <div>
                                    <p className="text-xs text-gray-500 uppercase font-semibold mb-1">Category</p>
                                    <p className="text-lg font-medium text-gray-900">{request.category}</p>
                                </div>
                            </div>

                            <div className="space-y-6">
                                <div>
                                    <h3 className="text-sm font-semibold text-gray-900 mb-2">Description</h3>
                                    <p className="text-gray-600 leading-relaxed bg-gray-50 p-4 rounded-lg">{request.description}</p>
                                </div>
                                <div>
                                    <h3 className="text-sm font-semibold text-gray-900 mb-2">Business Rationale</h3>
                                    <p className="text-gray-600 leading-relaxed bg-gray-50 p-4 rounded-lg">{request.rationale}</p>
                                </div>
                            </div>
                        </div>

                        {/* Allocation Status (if exists) */}
                        {allocation && (
                            <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                                <h2 className="text-lg font-bold text-gray-900 mb-4">Allocation Status</h2>
                                <div className="flex justify-between items-center p-4 bg-green-50 rounded-lg border border-green-100">
                                    <div>
                                        <p className="text-sm font-medium text-green-900">Allocated Amount</p>
                                        <p className="text-2xl font-bold text-green-700">{request.currency} {parseFloat(allocation.approved_amount).toLocaleString()}</p>
                                    </div>
                                    <div className="text-right">
                                        <p className="text-sm text-green-800">Date: {new Date(allocation.allocation_date).toLocaleDateString()}</p>
                                        <p className="text-xs text-green-600">Status: {allocation.status}</p>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>

                    {/* Sidebar */}
                    <div className="space-y-6">
                        {/* Workflow Steps */}
                        <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <h3 className="text-sm font-bold text-gray-900 uppercase mb-4">Workflow Steps</h3>
                            <div className="relative border-l-2 border-gray-200 ml-3 space-y-6 pb-2">
                                {workflow_steps && workflow_steps.map((step: any, index: number) => (
                                    <div key={index} className="ml-6 relative">
                                        <span className={`absolute -left-[31px] top-0 w-4 h-4 rounded-full border-2 border-white ${step.status === 'Completed' ? 'bg-green-500' :
                                            step.status === 'InProgress' ? 'bg-blue-500' : 'bg-gray-300'
                                            }`}></span>
                                        <div>
                                            <p className="text-sm font-bold text-gray-900">{step.step_name}</p>
                                            <p className="text-xs text-gray-400 mb-1">
                                                {step.started_at ? new Date(step.started_at).toLocaleString() : 'Not started'}
                                            </p>
                                            <span className={`inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${step.status === 'Completed' ? 'bg-green-100 text-green-800' :
                                                step.status === 'InProgress' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'
                                                }`}>
                                                {step.status}
                                            </span>
                                            {step.comments && (
                                                <p className="text-sm text-gray-600 mt-2 bg-gray-50 p-2 rounded italic border border-gray-100">
                                                    "{step.comments}"
                                                </p>
                                            )}
                                        </div>
                                    </div>
                                ))}
                                {(!workflow_steps || workflow_steps.length === 0) && (
                                    <p className="text-sm text-gray-500 italic ml-6">No steps recorded.</p>
                                )}
                            </div>
                        </div>

                        {/* Metadata */}
                        <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <div className="space-y-4">
                                <div className="flex items-center gap-3">
                                    <Calendar size={18} className="text-gray-400" />
                                    <div>
                                        <p className="text-xs text-gray-500">Created Date</p>
                                        <p className="text-sm font-medium text-gray-900">{new Date(request.created_at).toLocaleDateString()}</p>
                                    </div>
                                </div>
                                <div className="flex items-center gap-3">
                                    <User size={18} className="text-gray-400" />
                                    <div>
                                        <p className="text-xs text-gray-500">Requester</p>
                                        <p className="text-sm font-medium text-gray-900">User #{request.requester_id}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            ) : (
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h2 className="text-lg font-bold text-gray-900 mb-6">Status Change History</h2>
                    <StatusTimeline history={statusHistory} currentStatus={request.status} />
                </div>
            )}
        </div>
    );
};

export default CapitalRequestDetail;

