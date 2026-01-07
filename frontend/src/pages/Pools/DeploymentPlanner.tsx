import React, { useState, useEffect } from 'react';
import { getPools, getInvestmentOpportunities, getDeploymentPlans, createDeploymentPlan } from '../../services/api';
import { Plus, ArrowRight } from 'lucide-react';

const DeploymentPlanner: React.FC = () => {
    const [plans, setPlans] = useState([]);
    const [pools, setPools] = useState<any[]>([]);
    const [opps, setOpps] = useState<any[]>([]);
    const [showModal, setShowModal] = useState(false);
    const [newPlan, setNewPlan] = useState({
        investment_opportunity_id: '',
        capital_pool_id: '',
        planned_deployment_amount: 0,
        planned_deployment_date: '',
        status: 'Planned'
    });

    useEffect(() => {
        fetchData();
    }, []);

    const fetchData = async () => {
        const [p, o, d] = await Promise.all([getPools(), getInvestmentOpportunities(), getDeploymentPlans()]);
        setPools(p);
        setOpps(o);
        setPlans(d);
    };

    const handleCreate = async () => {
        try {
            await createDeploymentPlan(newPlan);
            setShowModal(false);
            fetchData();
        } catch (e) { console.error(e); }
    };

    return (
        <div className="space-y-6">
            <div className="flex justify-between items-center">
                <div>
                    <h1 className="text-2xl font-bold text-slate-900">Deployment Planner</h1>
                    <p className="text-slate-500">Plan and track capital deployment from pools to opportunities</p>
                </div>
                <button
                    onClick={() => setShowModal(true)}
                    className="flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition"
                >
                    <Plus size={20} className="mr-2" />
                    Plan Deployment
                </button>
            </div>

            <div className="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <table className="min-w-full divide-y divide-slate-200">
                    <thead className="bg-slate-50">
                        <tr>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Opportunity</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Source Pool</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Amount</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                            <th className="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-slate-200">
                        {plans.map((plan: any) => (
                            <tr key={plan.id}>
                                <td className="px-6 py-4 whitespace-nowrap font-medium text-slate-900">{plan.opportunity_title}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-slate-600">{plan.pool_name}</td>
                                <td className="px-6 py-4 whitespace-nowrap font-medium text-slate-900">${Number(plan.planned_deployment_amount).toLocaleString()}</td>
                                <td className="px-6 py-4 whitespace-nowrap text-slate-600">{plan.planned_deployment_date}</td>
                                <td className="px-6 py-4 whitespace-nowrap">
                                    <span className={`px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ${plan.status === 'Deployed' ? 'bg-green-100 text-green-800' :
                                            plan.status === 'Approved' ? 'bg-blue-100 text-blue-800' :
                                                'bg-slate-100 text-slate-800'
                                        }`}>
                                        {plan.status}
                                    </span>
                                </td>
                            </tr>
                        ))}
                        {plans.length === 0 && <tr><td colSpan={5} className="px-6 py-4 text-center text-slate-500">No deployment plans found.</td></tr>}
                    </tbody>
                </table>
            </div>

            {showModal && (
                <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div className="bg-white rounded-xl p-6 w-full max-w-lg">
                        <h2 className="text-xl font-bold mb-4">Plan Capital Deployment</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Opportunity</label>
                                <select className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPlan.investment_opportunity_id}
                                    onChange={(e) => setNewPlan({ ...newPlan, investment_opportunity_id: e.target.value })}
                                >
                                    <option value="">Select Opportunity</option>
                                    {opps.map(o => <option key={o.id} value={o.id}>{o.title}</option>)}
                                </select>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Source Pool</label>
                                <select className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPlan.capital_pool_id}
                                    onChange={(e) => setNewPlan({ ...newPlan, capital_pool_id: e.target.value })}
                                >
                                    <option value="">Select Pool</option>
                                    {pools.map(p => <option key={p.id} value={p.id}>{p.name} (Available: ${Number(p.available_amount).toLocaleString()})</option>)}
                                </select>
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Amount</label>
                                <input
                                    type="number"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPlan.planned_deployment_amount}
                                    onChange={(e) => setNewPlan({ ...newPlan, planned_deployment_amount: Number(e.target.value) })}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-slate-700 mb-1">Date</label>
                                <input
                                    type="date"
                                    className="w-full border border-slate-300 rounded-lg px-3 py-2"
                                    value={newPlan.planned_deployment_date}
                                    onChange={(e) => setNewPlan({ ...newPlan, planned_deployment_date: e.target.value })}
                                />
                            </div>
                            <div className="flex justify-end space-x-3 mt-6">
                                <button onClick={() => setShowModal(false)} className="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                                <button onClick={handleCreate} className="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700">Plan</button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default DeploymentPlanner;
