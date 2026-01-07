import React from 'react';
import { Card, Button } from '../../components/common';
import { useQuery } from '@tanstack/react-query';
import { getInventory, getPOs } from '../../services/api';
import { Package, ShoppingCart, Truck } from 'lucide-react';

const SupplyChainDashboard: React.FC = () => {
    const { data: inventory } = useQuery({ queryKey: ['inventory'], queryFn: () => getInventory() });
    const { data: pos } = useQuery({ queryKey: ['pos'], queryFn: () => getPOs() });

    const lowStockItems = inventory?.filter((i: any) => i.current_stock <= i.min_stock) || [];

    return (
        <div className="space-y-6">
            <h1 className="text-2xl font-bold text-slate-900">Supply Chain Control Tower</h1>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card className="p-6">
                    <div className="flex justify-between items-center mb-4">
                        <div className="p-3 bg-blue-100 rounded-lg text-blue-600">
                            <Package size={24} />
                        </div>
                        <span className="text-2xl font-bold">{inventory?.length || 0}</span>
                    </div>
                    <h3 className="font-bold text-slate-700">Inventory Items</h3>
                </Card>

                <Card className="p-6">
                    <div className="flex justify-between items-center mb-4">
                        <div className="p-3 bg-purple-100 rounded-lg text-purple-600">
                            <ShoppingCart size={24} />
                        </div>
                        <span className="text-2xl font-bold">{pos?.filter((p: any) => p.status === 'Issued').length || 0}</span>
                    </div>
                    <h3 className="font-bold text-slate-700">Active POs</h3>
                </Card>

                <Card className="p-6">
                    <div className="flex justify-between items-center mb-4">
                        <div className="p-3 bg-orange-100 rounded-lg text-orange-600">
                            <Truck size={24} />
                        </div>
                        <span className="text-2xl font-bold">{lowStockItems.length}</span>
                    </div>
                    <h3 className="font-bold text-slate-700">Low Stock Alerts</h3>
                </Card>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <Card className="p-6">
                    <div className="flex justify-between items-center mb-4">
                        <h3 className="font-bold text-lg">Inventory Overview</h3>
                        <Button variant="outline" size="sm">Manage Stock</Button>
                    </div>
                    <div className="space-y-3">
                        {inventory?.slice(0, 5).map((item: any) => (
                            <div key={item.id} className="flex justify-between items-center p-3 border-b border-slate-50">
                                <div>
                                    <div className="font-medium text-slate-800">{item.name}</div>
                                    <div className="text-xs text-slate-500">{item.item_code}</div>
                                </div>
                                <div className="text-right">
                                    <div className={`font-bold ${item.current_stock <= item.min_stock ? 'text-red-500' : 'text-slate-700'}`}>
                                        {item.current_stock} {item.unit}
                                    </div>
                                    <div className="text-xs text-slate-400">Min: {item.min_stock}</div>
                                </div>
                            </div>
                        ))}
                    </div>
                </Card>

                <Card className="p-6">
                    <div className="flex justify-between items-center mb-4">
                        <h3 className="font-bold text-lg">Purchase Orders</h3>
                        <Button variant="outline" size="sm">New PO</Button>
                    </div>
                    <div className="space-y-3">
                        {pos?.slice(0, 5).map((po: any) => (
                            <div key={po.id} className="flex justify-between items-center p-3 border-b border-slate-50">
                                <div>
                                    <div className="font-medium text-slate-800">{po.po_number}</div>
                                    <div className="text-xs text-slate-500">Vendor ID: {po.vendor_id}</div>
                                </div>
                                <div>
                                    <span className={`px-2 py-1 rounded text-xs font-bold ${po.status === 'Draft' ? 'bg-gray-100' :
                                        po.status === 'Issued' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'
                                        }`}>{po.status}</span>
                                </div>
                            </div>
                        ))}
                        {(!pos || pos.length === 0) && <div className="text-center text-gray-400">No active POs</div>}
                    </div>
                </Card>
            </div>
        </div>
    );
};

export default SupplyChainDashboard;
