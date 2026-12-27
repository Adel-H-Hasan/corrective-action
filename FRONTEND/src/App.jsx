import { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import axios from 'axios';
import './journal.css';

function App() {
    const [entries, setEntries] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    useEffect(() => {
        axios.get('/api/entries')
            .then((response) => setEntries(response.data))
            .catch(() => setError('تعذّر تحميل الرحلات. جرّب تحديث الصفحة.'))
            .finally(() => setLoading(false));
    }, []);

    return (
        <main className="journal">
            <header className="journal-header">
                <h1>يوميات السفر</h1>
                <p>رحلات من الأردن وخارجه</p>
            </header>

            {loading && <p role="status">جاري تحميل الرحلات…</p>}
            {error && <p role="alert">{error}</p>}
            {!loading && !error && entries.length === 0 && <p>ما في رحلات لعرضها حاليًا.</p>}

            <div className="entries">
                {entries.map((entry) => (
                    <article className="entry" key={entry.id}>
                        <p className="location">{entry.location}</p>
                        <h2>{entry.title}</h2>
                        <time dateTime={entry.date} dir="ltr">{entry.date}</time>
                    </article>
                ))}
            </div>
        </main>
    );
}

createRoot(document.getElementById('root')).render(<App />);
