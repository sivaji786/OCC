import React from 'react';
import { Outlet } from 'react-router-dom';
import { Lock as LockIcon } from 'lucide-react';

const AuthLayout: React.FC = () => {
    return (
        <div className="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
            <div className="sm:mx-auto sm:w-full sm:max-w-md">
                <div className="flex justify-center">
                    <div className="bg-primary-600 p-3 rounded-xl shadow-lg shadow-primary-200 mb-6">
                        <LockIcon className="text-white w-8 h-8" />
                    </div>
                </div>
                <h2 className="text-center text-3xl font-extrabold text-slate-900 tracking-tight">
                    Strategic Command System
                </h2>
                <p className="mt-2 text-center text-sm text-slate-600 font-medium tracking-wide uppercase">
                    OCC Portfolio & Projects
                </p>
            </div>

            <div className="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
                <div className="bg-white py-10 px-6 shadow-xl shadow-slate-200/50 sm:rounded-2xl sm:px-12 border border-slate-100">
                    <Outlet />
                </div>
            </div>
        </div>
    );
};

export default AuthLayout;
