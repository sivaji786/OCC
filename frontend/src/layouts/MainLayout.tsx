import React, { useState } from 'react';
import { Outlet, Link, useLocation, useNavigate } from 'react-router-dom';
import {
    LayoutDashboard,
    Briefcase,
    Target,
    TrendingUp,
    Settings,
    Users,
    LogOut,
    Menu,
    X,
    Bell,
    Search
} from 'lucide-react';

const MainLayout: React.FC = () => {
    const [sidebarOpen, setSidebarOpen] = useState(true);
    const location = useLocation();
    const navigate = useNavigate();

    const handleLogout = () => {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        navigate('/login');
    };

    const navigation = [
        { name: 'Dashboard', href: '/dashboard', icon: LayoutDashboard },
        { name: 'Projects', href: '/projects', icon: Briefcase },
        { name: 'Pipeline', href: '/pipeline', icon: Target },
        { name: 'Investments', href: '/investments', icon: TrendingUp },
        { name: 'Resource Pool', href: '/resources', icon: Users },
    ];

    const adminNav = [
        { name: 'Master Data', href: '/master-data', icon: Settings },
    ];

    return (
        <div className="min-h-screen bg-slate-50 flex">
            {/* Sidebar */}
            <aside className={`${sidebarOpen ? 'w-64' : 'w-20'} bg-slate-900 text-white transition-all duration-300 flex flex-col sticky top-0 h-screen overflow-y-auto z-50`}>
                <div className="p-6 flex items-center justify-between">
                    <h1 className={`${!sidebarOpen && 'hidden'} font-bold text-xl tracking-tight`}>OCC</h1>
                    {!sidebarOpen && <span className="font-bold text-xl">S</span>}
                    <button onClick={() => setSidebarOpen(!sidebarOpen)} className="p-1 hover:bg-slate-800 rounded">
                        {sidebarOpen ? <X size={20} /> : <Menu size={20} />}
                    </button>
                </div>

                <nav className="flex-1 px-4 space-y-1">
                    {navigation.map((item) => (
                        <Link
                            key={item.name}
                            to={item.href}
                            className={`flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors ${location.pathname.startsWith(item.href)
                                ? 'bg-primary-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                }`}
                        >
                            <item.icon size={20} className={`${sidebarOpen ? 'mr-3' : 'mx-auto'}`} />
                            {sidebarOpen && <span>{item.name}</span>}
                        </Link>
                    ))}

                    <div className="pt-8 pb-2">
                        <p className={`${!sidebarOpen && 'hidden'} px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider`}>Administration</p>
                    </div>

                    {adminNav.map((item) => (
                        <Link
                            key={item.name}
                            to={item.href}
                            className={`flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors ${location.pathname.startsWith(item.href)
                                ? 'bg-primary-600 text-white'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                }`}
                        >
                            <item.icon size={20} className={`${sidebarOpen ? 'mr-3' : 'mx-auto'}`} />
                            {sidebarOpen && <span>{item.name}</span>}
                        </Link>
                    ))}
                </nav>

                <div className="p-4 border-t border-slate-800">
                    <button
                        onClick={handleLogout}
                        className="flex items-center w-full px-3 py-2.5 text-sm font-medium text-slate-300 rounded-lg hover:bg-slate-800 hover:text-white transition-colors"
                    >
                        <LogOut size={20} className={`${sidebarOpen ? 'mr-3' : 'mx-auto'}`} />
                        {sidebarOpen && <span>Logout</span>}
                    </button>
                </div>
            </aside>

            {/* Main Content */}
            <div className="flex-1 flex flex-col min-w-0">
                <header className="bg-white border-b border-slate-200 h-16 sticky top-0 z-40 flex items-center justify-between px-8">
                    <div className="max-w-md w-full relative">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={18} />
                        <input
                            type="text"
                            placeholder="Search anything..."
                            className="w-full bg-slate-50 border border-slate-200 rounded-lg py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                        />
                    </div>

                    <div className="flex items-center space-x-4">
                        <button className="p-2 text-slate-500 hover:bg-slate-50 rounded-full relative">
                            <Bell size={20} />
                            <span className="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                        </button>
                        <div className="h-8 w-px bg-slate-200 mx-2"></div>
                        <div className="flex items-center space-x-3">
                            <div className="text-right">
                                <p className="text-sm font-semibold text-slate-900 leading-none">System Admin</p>
                                <p className="text-xs text-slate-500 mt-1">Administrator</p>
                            </div>
                            <div className="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-700 font-bold border border-primary-200 shadow-sm">
                                SA
                            </div>
                        </div>
                    </div>
                </header>

                <main className="p-8">
                    <div className="max-w-7xl mx-auto">
                        <Outlet />
                    </div>
                </main>
            </div>
        </div>
    );
};

export default MainLayout;
