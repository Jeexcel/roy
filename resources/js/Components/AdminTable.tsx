import type { ReactNode } from 'react';

export type AdminTableColumn = {
    label: string;
    key: string;
};

export default function AdminTable({
    columns,
    rows,
}: {
    columns: AdminTableColumn[];
    rows: Record<string, ReactNode>[];
}) {
    return (
        <div className="overflow-x-auto">
            <table className="admin-table">
                <thead>
                    <tr>
                        {columns.map((column) => <th key={column.key}>{column.label}</th>)}
                    </tr>
                </thead>
                <tbody>
                    {rows.map((row, rowIndex) => (
                        <tr key={rowIndex}>
                            {columns.map((column) => (
                                <td key={column.key} className="text-sm text-slate-700">
                                    {row[column.key]}
                                </td>
                            ))}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}
