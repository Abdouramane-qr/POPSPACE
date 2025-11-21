import { Head } from '@inertiajs/react';

export default function TestDashboard() {
    return (
        <>
            <Head title="Test Dashboard" />
            <div style={{ padding: '20px', fontFamily: 'Arial' }}>
                <h1>✅ Test Dashboard - Ça marche!</h1>
                <p>Si vous voyez ce message, Inertia fonctionne correctement.</p>
            </div>
        </>
    );
}
