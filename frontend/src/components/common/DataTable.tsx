import React, { useState, useMemo } from 'react';
import { ChevronLeft, ChevronRight, ChevronsLeft, ChevronsRight, Download, Search, ArrowUpDown, ArrowUp, ArrowDown } from 'lucide-react';

export interface Column<T> {
    header: string;
    accessor: keyof T | ((row: T) => React.ReactNode);
    sortable?: boolean;
    className?: string; // For cell styling
}

interface DataTableProps<T> {
    data: T[];
    columns: Column<T>[];
    title?: string;
    initialPageSize?: number;
    actionButton?: React.ReactNode;

    // Server-Side Props
    serverSide?: boolean;
    loading?: boolean;
    totalRecords?: number;
    onPageChange?: (page: number) => void;
    onPageSizeChange?: (size: number) => void;
    onSortChange?: (column: string, direction: 'asc' | 'desc') => void;
    onSearchChange?: (term: string) => void;
}

function DataTable<T extends { id?: number | string }>({
    data,
    columns,
    title,
    initialPageSize = 10,
    actionButton,
    serverSide = false,
    loading = false,
    totalRecords = 0,
    onPageChange,
    onPageSizeChange,
    onSortChange,
    onSearchChange
}: DataTableProps<T>) {
    // State
    const [currentPage, setCurrentPage] = useState(1);
    const [pageSize, setPageSize] = useState(initialPageSize);
    const [sortColumn, setSortColumn] = useState<string | null>(null);
    const [sortDirection, setSortDirection] = useState<'asc' | 'desc'>('asc');
    const [searchTerm, setSearchTerm] = useState('');

    // Handlers
    const handleSearch = (term: string) => {
        setSearchTerm(term);
        setCurrentPage(1);
        if (serverSide && onSearchChange) {
            onSearchChange(term);
        }
    };

    const handleSort = (accessor: string) => {
        let newDirection: 'asc' | 'desc' = 'asc';
        if (sortColumn === accessor) {
            newDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            setSortDirection(newDirection);
        } else {
            setSortColumn(accessor);
            setSortDirection('asc');
        }

        if (serverSide && onSortChange) {
            onSortChange(accessor, newDirection);
        }
    };

    const handlePageChange = (page: number) => {
        setCurrentPage(page);
        if (serverSide && onPageChange) {
            onPageChange(page);
        }
    };

    const handlePageSizeChange = (size: number) => {
        setPageSize(size);
        setCurrentPage(1);
        if (serverSide && onPageSizeChange) {
            onPageSizeChange(size);
        }
    };

    // Client-Side Logic (Conditioned) --

    // Filter
    const filteredData = useMemo(() => {
        if (serverSide) return data; // Server handles filtering
        if (!searchTerm) return data;
        const lowerTerm = searchTerm.toLowerCase();
        return data.filter(row =>
            Object.values(row as any).some(val =>
                String(val).toLowerCase().includes(lowerTerm)
            )
        );
    }, [data, searchTerm, serverSide]);

    // Sort
    const sortedData = useMemo(() => {
        if (serverSide) return filteredData; // Server handles sorting
        if (!sortColumn) return filteredData;

        return [...filteredData].sort((a: any, b: any) => {
            const aValue = a[sortColumn];
            const bValue = b[sortColumn];

            if (aValue === bValue) return 0;

            const comparison = aValue > bValue ? 1 : -1;
            return sortDirection === 'asc' ? comparison : -comparison;
        });
    }, [filteredData, sortColumn, sortDirection, serverSide]);

    // Paginate
    const totalCount = serverSide ? totalRecords : sortedData.length;
    const totalPages = Math.ceil(totalCount / pageSize);

    const paginatedData = useMemo(() => {
        if (serverSide) return sortedData; // Server returns only current page data
        const start = (currentPage - 1) * pageSize;
        return sortedData.slice(start, start + pageSize);
    }, [sortedData, currentPage, pageSize, serverSide]);


    const handleExport = () => {
        if (!data.length) return;

        // Simple CSV Export - Note: For server-side, this only exports CURRENT page data unless we add a specific export API
        const headers = columns.map(c => c.header).join(',');
        const rows = paginatedData.map(row =>
            columns.map(c => {
                const val = typeof c.accessor === 'function' ? '' : (row as any)[c.accessor];
                return `"${val}"`;
            }).join(',')
        );

        const csvContent = "data:text/csv;charset=utf-8," + [headers, ...rows].join("\n");
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", `${title || 'data'}_export.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    return (
        <div className="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            {/* Header / Toolbar */}
            <div className="p-4 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <div className="flex items-center gap-4 w-full md:w-auto">
                    {title && <h2 className="text-xl font-bold text-gray-800">{title}</h2>}
                    <div className="relative flex-1 md:w-64">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" size={18} />
                        <input
                            type="text"
                            placeholder="Search..."
                            className="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            value={searchTerm}
                            onChange={(e) => handleSearch(e.target.value)}
                        />
                    </div>
                </div>

                <div className="flex items-center gap-3 w-full md:w-auto justify-end">
                    <button
                        onClick={handleExport}
                        className="flex items-center gap-2 px-3 py-2 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors border border-gray-200"
                        title="Export Current Page to CSV"
                    >
                        <Download size={18} /> <span className="hidden sm:inline">Export Page</span>
                    </button>
                    {actionButton}
                </div>
            </div>

            {/* Table */}
            <div className="overflow-x-auto relative">
                {loading && (
                    <div className="absolute inset-0 bg-white bg-opacity-70 flex justify-center items-center z-10">
                        <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    </div>
                )}
                <table className="min-w-full divide-y divide-gray-200">
                    <thead className="bg-gray-50">
                        <tr>
                            {columns.map((col, idx) => {
                                const isSortable = col.sortable !== false && typeof col.accessor !== 'function';
                                const accessorKey = col.accessor as string;

                                return (
                                    <th
                                        key={idx}
                                        className={`px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider ${isSortable ? 'cursor-pointer hover:bg-gray-100' : ''}`}
                                        onClick={() => isSortable && handleSort(accessorKey)}
                                    >
                                        <div className="flex items-center gap-2">
                                            {col.header}
                                            {isSortable && (
                                                <span className="text-gray-400">
                                                    {sortColumn === accessorKey ? (
                                                        sortDirection === 'asc' ? <ArrowUp size={14} /> : <ArrowDown size={14} />
                                                    ) : (
                                                        <ArrowUpDown size={14} />
                                                    )}
                                                </span>
                                            )}
                                        </div>
                                    </th>
                                );
                            })}
                        </tr>
                    </thead>
                    <tbody className="bg-white divide-y divide-gray-200">
                        {paginatedData.length > 0 ? (
                            paginatedData.map((row, rIdx) => (
                                <tr key={row.id || rIdx} className="hover:bg-gray-50 transition-colors">
                                    {columns.map((col, cIdx) => (
                                        <td key={cIdx} className={`px-6 py-4 whitespace-nowrap text-sm text-gray-700 ${col.className || ''}`}>
                                            {typeof col.accessor === 'function'
                                                ? col.accessor(row)
                                                : (row as any)[col.accessor]}
                                        </td>
                                    ))}
                                </tr>
                            ))
                        ) : (
                            <tr>
                                <td colSpan={columns.length} className="px-6 py-8 text-center text-gray-500">
                                    {!loading && "No records found."}
                                </td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            {/* Pagination */}
            <div className="px-6 py-4 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <div className="flex items-center gap-2 text-sm text-gray-600">
                    <span>Rows per page:</span>
                    <select
                        value={pageSize}
                        onChange={(e) => handlePageSizeChange(Number(e.target.value))}
                        className="border border-gray-200 rounded px-2 py-1 focus:outline-none focus:ring-1 focus:ring-blue-500"
                    >
                        {[5, 10, 20, 50, 100].map(size => (
                            <option key={size} value={size}>{size}</option>
                        ))}
                    </select>
                    <span className="ml-2">
                        Showing {totalCount === 0 ? 0 : ((currentPage - 1) * pageSize) + 1} to {Math.min(currentPage * pageSize, totalCount)} of {totalCount} records
                    </span>
                </div>

                <div className="flex items-center gap-2">
                    <button
                        onClick={() => handlePageChange(1)}
                        disabled={currentPage === 1 || loading}
                        className="p-1 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        title="First Page"
                    >
                        <ChevronsLeft size={20} />
                    </button>
                    <button
                        onClick={() => handlePageChange(Math.max(currentPage - 1, 1))}
                        disabled={currentPage === 1 || loading}
                        className="p-1 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        title="Previous"
                    >
                        <ChevronLeft size={20} />
                    </button>

                    <span className="px-4 text-sm font-medium">
                        Page {currentPage} of {Math.max(totalPages, 1)}
                    </span>

                    <button
                        onClick={() => handlePageChange(Math.min(currentPage + 1, totalPages))}
                        disabled={currentPage === totalPages || totalPages === 0 || loading}
                        className="p-1 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        title="Next"
                    >
                        <ChevronRight size={20} />
                    </button>
                    <button
                        onClick={() => handlePageChange(totalPages)}
                        disabled={currentPage === totalPages || totalPages === 0 || loading}
                        className="p-1 rounded hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
                        title="Last Page"
                    >
                        <ChevronsRight size={20} />
                    </button>
                </div>
            </div>
        </div>
    );
}

export default DataTable;
