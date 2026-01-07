import React, { useState, useEffect } from 'react';

interface BudgetGridProps {
    accounts: any[];
    periods: string[];
    initialData: any[]; // Array of { account_id, period, amount, ... }
    onSave: (data: any[]) => void;
    readOnly?: boolean;
    scenarioLabel?: string; // Optional filter/context
}

const BudgetGrid: React.FC<BudgetGridProps> = ({ accounts, periods, initialData, onSave, readOnly = false, scenarioLabel }) => {
    // Matrix: { [accountId]: { [period]: amount } }
    const [matrix, setMatrix] = useState<Record<string, Record<string, number>>>({});

    useEffect(() => {
        const newMatrix: Record<string, Record<string, number>> = {};
        initialData.forEach(item => {
            if (!newMatrix[item.account_id]) newMatrix[item.account_id] = {};
            newMatrix[item.account_id][item.period] = Number(item.amount);
        });
        setMatrix(newMatrix);
    }, [initialData]);

    const handleCellChange = (accountId: string, period: string, value: string) => {
        const numValue = parseFloat(value) || 0;
        setMatrix(prev => ({
            ...prev,
            [accountId]: {
                ...prev[accountId],
                [period]: numValue
            }
        }));
    };

    const handleSave = () => {
        // Flatten matrix back to array
        const flattenedData: any[] = [];
        accounts.forEach(acc => {
            periods.forEach(period => {
                const amount = matrix[acc.id]?.[period] || 0;
                if (amount !== 0) { // Only save non-zero entries? Or save all? Let's save all for now to be safe or explicit
                    flattenedData.push({
                        account_id: acc.id,
                        period,
                        amount,
                        scenario_label: scenarioLabel
                    });
                }
            });
        });
        onSave(flattenedData);
    };

    return (
        <div className="overflow-x-auto border rounded-lg shadow-sm">
            <table className="min-w-full divide-y divide-gray-200">
                <thead className="bg-gray-50">
                    <tr>
                        <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-10">
                            Account
                        </th>
                        {periods.map(period => (
                            <th key={period} className="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">
                                {period}
                            </th>
                        ))}
                    </tr>
                </thead>
                <tbody className="bg-white divide-y divide-gray-200">
                    {accounts.map(acc => (
                        <tr key={acc.id} className="hover:bg-gray-50">
                            <td className="px-6 py-2 whitespace-nowrap text-sm font-medium text-gray-900 sticky left-0 bg-white z-10 border-r">
                                {acc.code} - {acc.name}
                            </td>
                            {periods.map(period => (
                                <td key={`${acc.id}-${period}`} className="px-1 py-1 whitespace-nowrap">
                                    <input
                                        type="number"
                                        disabled={readOnly}
                                        value={matrix[acc.id]?.[period] ?? ''}
                                        onChange={(e) => handleCellChange(acc.id, period, e.target.value)}
                                        className={`w-full text-right text-sm border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-md 
                                            ${readOnly ? 'bg-gray-50 text-gray-500' : ''}`}
                                        placeholder="0"
                                    />
                                </td>
                            ))}
                        </tr>
                    ))}
                    {/* Totals Row */}
                    <tr className="bg-gray-50 font-semibold text-gray-900">
                        <td className="px-6 py-2 whitespace-nowrap text-sm sticky left-0 bg-gray-50 z-10 border-r text-right">
                            Total
                        </td>
                        {periods.map(period => {
                            const total = accounts.reduce((sum, acc) => sum + (matrix[acc.id]?.[period] || 0), 0);
                            return (
                                <td key={`total-${period}`} className="px-3 py-2 whitespace-nowrap text-right text-sm">
                                    {total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                                </td>
                            );
                        })}
                    </tr>
                </tbody>
            </table>
            {!readOnly && (
                <div className="p-4 bg-gray-50 border-t flex justify-end">
                    <button
                        onClick={handleSave}
                        className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium"
                    >
                        Save Changes
                    </button>
                </div>
            )}
        </div>
    );
};

export default BudgetGrid;
