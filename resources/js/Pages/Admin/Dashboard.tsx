import { Head, usePage } from '@inertiajs/react';
import AdminLayout from '../../Layouts/Admin/AdminLayout';
import AdminPageHeader from '../../Components/AdminPageHeader';
import AdminCard from '../../Components/AdminCard';
import AdminTable from '../../Components/AdminTable';
import { AdminAlert } from '../../Components/AdminFeedback';

type Article = {
    title: string;
    content: string;
    visit_count: number;
};

type Props = {
    visitorData: {
        total: number;
        unique: number;
        returning: number;
        daily: Record<string, number>;
    };
    articles: Article[];
};

export default function Dashboard(props: Props) {
    const { flash } = usePage<{ flash: { error?: string } }>().props;
    const dailyEntries = Object.entries(props.visitorData.daily).slice(-14);

    return (
        <AdminLayout>
            <Head title="Admin Dashboard" />
            <AdminPageHeader
                title="Dashboard Analytics"
                description="Visitor and article activity"
                breadcrumbs={['Admin', 'Dashboard']}
            />

            {flash.error && <div className="mb-5"><AdminAlert tone="warning">{flash.error}</AdminAlert></div>}

            <div className="grid gap-5 md:grid-cols-3">
                <AdminCard title="Total Visitors">
                    <p className="text-4xl font-bold tracking-tight text-slate-950">{props.visitorData.total}</p>
                </AdminCard>
                <AdminCard title="Unique Visitors">
                    <p className="text-4xl font-bold tracking-tight text-slate-950">{props.visitorData.unique}</p>
                </AdminCard>
                <AdminCard title="Returning Visitors">
                    <p className="text-4xl font-bold tracking-tight text-slate-950">{props.visitorData.returning}</p>
                </AdminCard>
            </div>

            <div className="mt-5 grid gap-5 xl:grid-cols-[1.35fr_0.65fr]">
                <AdminCard title="Recent daily activity">
                    {dailyEntries.length > 0 ? (
                        <div className="grid grid-cols-[repeat(auto-fit,minmax(64px,1fr))] items-end gap-2 pt-4">
                            {dailyEntries.map(([date, count]) => (
                                <div key={date} className="text-center">
                                    <div
                                        className="mx-auto w-full max-w-10 rounded-t bg-blue-500"
                                        style={{ height: `${Math.max(8, Math.min(180, count))}px` }}
                                        title={`${date}: ${count}`}
                                    />
                                    <span className="mt-2 block text-[10px] text-slate-500">{date.slice(-4)}</span>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <p className="text-sm text-slate-500">No daily analytics data is available.</p>
                    )}
                </AdminCard>

                <AdminCard title="Articles">
                    {props.articles.length > 0 ? (
                        <AdminTable
                            columns={[
                                { label: 'Title', key: 'title' },
                                { label: 'Visits', key: 'visits' },
                            ]}
                            rows={props.articles.map((article) => ({
                                title: article.title,
                                visits: article.visit_count,
                            }))}
                        />
                    ) : (
                        <p className="text-sm text-slate-500">No articles have been published.</p>
                    )}
                </AdminCard>
            </div>
        </AdminLayout>
    );
}
