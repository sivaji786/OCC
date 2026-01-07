import React from 'react';
import { Link } from 'react-router-dom';

const FMSDashboard: React.FC = () => {
    return (
        <div className="p-6">
            <h1 className="text-3xl font-bold text-gray-800 mb-6">Financial Command & Control</h1>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {/* Financial Management System */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                    <h2 className="text-xl font-semibold mb-4 text-blue-600">Financial Management System</h2>
                    <p className="text-gray-600 mb-4">General Ledger, Chart of Accounts, and Journal Entries.</p>
                    <div className="flex flex-col space-y-2">
                        <Link to="/fms/coa" className="text-sm text-blue-500 hover:text-blue-700 font-medium">Manage Chart of Accounts</Link>
                        <Link to="/fms/journals" className="text-sm text-blue-500 hover:text-blue-700 font-medium">Journal Entries</Link>
                    </div>
                </div>

                {/* Planning & Budgeting */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                    <h2 className="text-xl font-semibold mb-4 text-green-600">Planning & Budgeting</h2>
                    <p className="text-gray-600 mb-4">Budgets, Forecasts, and Scenario Planning.</p>
                    <div className="flex flex-col space-y-2">
                        <Link to="/planning/budgets" className="text-sm text-green-500 hover:text-green-700 font-medium">Budget Planner</Link>
                        <Link to="/planning/forecasts" className="text-sm text-green-500 hover:text-green-700 font-medium">Rolling Forecasts</Link>
                    </div>
                </div>

                {/* Treasury */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                    <h2 className="text-xl font-semibold mb-4 text-amber-600">Treasury & Cash Flow</h2>
                    <p className="text-gray-600 mb-4">Bank Accounts, Cash Position, and Liquidity.</p>
                    <div className="flex flex-col space-y-2">
                        <Link to="/treasury/cash-position" className="text-sm text-amber-500 hover:text-amber-700 font-medium">Cash Dashboard</Link>
                        <Link to="/treasury/bank-accounts" className="text-sm text-amber-500 hover:text-amber-700 font-medium">Bank Accounts</Link>
                    </div>
                </div>

                {/* Revenue Management */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                    <h2 className="text-xl font-semibold mb-4 text-indigo-600">Revenue Management</h2>
                    <p className="text-gray-600 mb-4">Contracts, Billing, and Revenue Recognition.</p>
                    <div className="flex flex-col space-y-2">
                        <Link to="/revenue/contracts" className="text-sm text-indigo-500 hover:text-indigo-700 font-medium">Contract Lifecycle</Link>
                        <Link to="/revenue/invoices" className="text-sm text-indigo-500 hover:text-indigo-700 font-medium">Invoicing</Link>
                    </div>
                </div>

                {/* Cost Control */}
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow">
                    <h2 className="text-xl font-semibold mb-4 text-red-600">Cost Control</h2>
                    <p className="text-gray-600 mb-4">Cost Centers, Expenses, and Procurement.</p>
                    <div className="flex flex-col space-y-2">
                        <Link to="/cost/expenses" className="text-sm text-red-500 hover:text-red-700 font-medium">Expense Tracking</Link>
                        <Link to="/cost/cost-centers" className="text-sm text-red-500 hover:text-red-700 font-medium">Cost Centers</Link>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default FMSDashboard;
