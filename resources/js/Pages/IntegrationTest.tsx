import type { FormEvent } from 'react';
import { useForm } from '@inertiajs/react';

type Props = {
    message: string;
};

export default function IntegrationTest({ message }: Props) {
    const form = useForm({ value: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.reset();
    }

    return (
        <main className="min-h-screen flex items-center justify-center p-8">
            <section className="max-w-xl rounded-lg border border-slate-200 bg-white p-8 shadow-sm">
                <h1 className="text-2xl font-semibold text-slate-900">Inertia integration</h1>
                <p className="mt-3 text-slate-600">{message}</p>
                <form className="mt-6" onSubmit={submit}>
                    <label className="block text-sm font-medium text-slate-700" htmlFor="value">
                        Integration probe
                    </label>
                    <input
                        id="value"
                        className="mt-2 block w-full rounded border border-slate-300 px-3 py-2"
                        value={form.data.value}
                        onChange={(event) => form.setData('value', event.target.value)}
                    />
                    <button className="mt-4 rounded bg-slate-900 px-4 py-2 text-sm text-white" type="submit">
                        Reset
                    </button>
                </form>
            </section>
        </main>
    );
}
