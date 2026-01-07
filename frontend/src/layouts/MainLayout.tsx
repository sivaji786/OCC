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
    Search,
    DollarSign,
    Activity,
    Layers,
    Box,
    ChevronDown,
    ChevronRight,
    FileText,
    Wrench,
    ShieldAlert,
    GitMerge,
    Trello,
    PieChart,
    Database,
    Handshake,
    MessageSquare
} from 'lucide-react';
import NotificationBell from '../components/NotificationBell';


interface SubMenuItem {
    name: string;
    href: string;
    icon: any;
}

interface MenuItem {
    name: string;
    href?: string;
    icon: any;
    subItems?: SubMenuItem[];
}

const MainLayout: React.FC = () => {
    const [sidebarOpen, setSidebarOpen] = useState(true);
    const [expandedMenus, setExpandedMenus] = useState<string[]>(['Strategy & Execution', 'Capital Management']);
    const location = useLocation();
    const navigate = useNavigate();

    const handleLogout = () => {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        navigate('/login');
    };

    const toggleMenu = (menuName: string) => {
        setExpandedMenus(prev =>
            prev.includes(menuName)
                ? prev.filter(m => m !== menuName)
                : [...prev, menuName]
        );
    };

    const navigation: MenuItem[] = [
        { name: 'Dashboard', href: '/dashboard', icon: LayoutDashboard },
        {
            name: 'Strategy & Execution',
            icon: Target,
            subItems: [
                { name: 'Projects', href: '/projects', icon: Briefcase },
                { name: 'Pipeline', href: '/pipeline', icon: Target },
                { name: 'Investments', href: '/investments', icon: TrendingUp },
            ]
        },
        {
            name: 'Capital Management',
            icon: DollarSign,
            subItems: [
                { name: 'Capital Requests', href: '/capital/requests', icon: FileText },
                { name: 'Capital Pools', href: '/pools', icon: Layers },
                { name: 'Mandates', href: '/pools/mandates', icon: Target },
                { name: 'Deal Flow', href: '/deal-flow', icon: Trello },
                { name: 'Deployment', href: '/deployment', icon: GitMerge },
                { name: 'Allocation', href: '/capital/allocation', icon: Activity },
                { name: 'Performance', href: '/capital/performance', icon: TrendingUp },
            ]
        },
        { name: 'Resources', href: '/resources', icon: Users },
        {
            name: 'Assets & Portfolio',
            icon: Box,
            subItems: [
                { name: 'Asset Register', href: '/assets', icon: Box },
                { name: 'Maintenance', href: '/assets/maintenance', icon: Wrench },
                { name: 'Portfolios', href: '/portfolios', icon: Briefcase },
                { name: 'Risk Exposure', href: '/portfolios/risk', icon: ShieldAlert },
            ]
        },
        {
            name: 'Financial Control',
            href: '/financial-dashboard',
            icon: DollarSign
        },
        {
            name: 'Partnership',
            icon: Handshake,
            subItems: [
                { name: 'Partners', href: '/partners', icon: Briefcase }, // Partner List
                { name: 'Agreements', href: '/partnerships/agreements', icon: FileText },
                { name: 'Chat Hub', href: '/chat', icon: MessageSquare },
                { name: 'Stakeholders', href: '/stakeholders', icon: Users },
            ]
        },
        {
            name: 'Administration',
            icon: Settings,
            subItems: [
                { name: 'Reports', href: '/reports', icon: PieChart },
                { name: 'Settings', href: '/settings', icon: Settings },
                { name: 'Master Data', href: '/master-data', icon: Database },
            ]
        },
    ];

    const isLinkActive = (href: string) => {
        if (location.pathname === href) return true;

        // Handle nested paths
        if (href === '/pools' && location.pathname.startsWith('/pools/mandates')) return false;
        if (href === '/pools' && location.pathname.startsWith('/deal-flow')) return false;
        if (href === '/pools' && location.pathname.startsWith('/deployment')) return false;
        if (href === '/assets' && location.pathname.startsWith('/assets/maintenance')) return false;
        if (href === '/portfolios' && location.pathname.startsWith('/portfolios/risk')) return false;

        if (location.pathname.startsWith(href)) {
            const nextChar = location.pathname.charAt(href.length);
            return !nextChar || nextChar === '/';
        }
        return false;
    };

    const isMenuActive = (item: MenuItem) => {
        if (item.href) return isLinkActive(item.href);
        if (item.subItems) {
            return item.subItems.some(subItem => isLinkActive(subItem.href));
        }
        return false;
    };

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

                <nav className="flex-1 px-4 space-y-1 pb-4">
                    {navigation.map((item) => (
                        <div key={item.name}>
                            {item.href ? (
                                // Simple link without sub-items
                                <Link
                                    to={item.href}
                                    className={`flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors ${isLinkActive(item.href)
                                        ? 'bg-primary-600 text-white'
                                        : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                        }`}
                                >
                                    <item.icon size={20} className={`${sidebarOpen ? 'mr-3' : 'mx-auto'}`} />
                                    {sidebarOpen && <span>{item.name}</span>}
                                </Link>
                            ) : (
                                // Menu with sub-items
                                <>
                                    <button
                                        onClick={() => toggleMenu(item.name)}
                                        className={`flex items-center w-full px-3 py-2.5 text-sm font-medium rounded-lg transition-colors ${isMenuActive(item)
                                            ? 'bg-slate-800 text-white'
                                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                            }`}
                                    >
                                        <item.icon size={20} className={`${sidebarOpen ? 'mr-3' : 'mx-auto'}`} />
                                        {sidebarOpen && (
                                            <>
                                                <span className="flex-1 text-left">{item.name}</span>
                                                {expandedMenus.includes(item.name) ? (
                                                    <ChevronDown size={16} />
                                                ) : (
                                                    <ChevronRight size={16} />
                                                )}
                                            </>
                                        )}
                                    </button>
                                    {sidebarOpen && expandedMenus.includes(item.name) && item.subItems && (
                                        <div className="ml-3 mt-1 space-y-1 border-l-2 border-slate-700 pl-3">
                                            {item.subItems.map((subItem) => (
                                                <Link
                                                    key={subItem.name}
                                                    to={subItem.href}
                                                    className={`flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors ${isLinkActive(subItem.href)
                                                        ? 'bg-primary-600 text-white'
                                                        : 'text-slate-400 hover:bg-slate-800 hover:text-white'
                                                        }`}
                                                >
                                                    <subItem.icon size={16} className="mr-2" />
                                                    <span>{subItem.name}</span>
                                                </Link>
                                            ))}
                                        </div>
                                    )}
                                </>
                            )}
                        </div>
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
                        <NotificationBell />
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
