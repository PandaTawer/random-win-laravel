@extends('layout')

@section('content')
    <section class="panel">
        <h1>Game Page</h1>

        @if (session('status'))
            <div class="notice">{{ session('status') }}</div>
        @endif

        <div class="meta">
            <div>
                <strong>Username:</strong> {{ $accessLink->user->username }}
            </div>
            <div>
                <strong>Your unique link:</strong>
                <code>{{ route('access-links.show', ['token' => $accessLink->token]) }}</code>
            </div>
            <div>
                <strong>Valid until:</strong> {{ $accessLink->expires_at->toDayDateTimeString() }}
            </div>
        </div>

        <div class="actions">
            <button type="button" id="lucky-button">Imfeelinglucky</button>
            <button type="button" class="secondary" id="history-button">History</button>
            <button type="button" class="secondary" id="regenerate-button">Regenerate link</button>
            <button type="button" class="danger" id="deactivate-button">Deactivate link</button>
        </div>

        <div class="result" id="result"></div>
        <div class="history" id="history"></div>
    </section>

    <script>
        const token = @json($accessLink->token);
        const result = document.getElementById('result');
        const history = document.getElementById('history');

        async function request(path, options = {}) {
            const response = await fetch(`/api/links/${token}${path}`, {
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                ...options,
            });

            if (!response.ok) {
                const error = await response.json().catch(() => ({ message: 'Request failed.' }));
                throw new Error(error.message || 'Request failed.');
            }

            return response.json();
        }

        document.getElementById('lucky-button').addEventListener('click', async () => {
            try {
                const payload = await request('/lucky', { method: 'POST' });
                const attempt = payload.data;
                result.innerHTML = `<h2>${attempt.result}</h2>
                    <p>Random number: <strong>${attempt.random_number}</strong></p>
                    <p>Win amount: <strong>${attempt.win_amount}</strong></p>`;
            } catch (error) {
                result.textContent = error.message;
            }
        });

        document.getElementById('history-button').addEventListener('click', async () => {
            try {
                const payload = await request('/history');
                history.innerHTML = `<h2>Last 3 results</h2>${renderHistory(payload.data)}`;
            } catch (error) {
                history.textContent = error.message;
            }
        });

        document.getElementById('regenerate-button').addEventListener('click', async () => {
            try {
                const payload = await request('/regenerate', { method: 'POST' });
                window.location.href = payload.data.url;
            } catch (error) {
                result.textContent = error.message;
            }
        });

        document.getElementById('deactivate-button').addEventListener('click', async () => {
            try {
                await request('/deactivate', { method: 'POST' });
                window.location.href = @json(route('registration.create'));
            } catch (error) {
                result.textContent = error.message;
            }
        });

        function renderHistory(items) {
            if (items.length === 0) {
                return '<p>No attempts yet.</p>';
            }

            const rows = items.map((item) => `<tr>
                <td>${item.random_number}</td>
                <td>${item.result}</td>
                <td>${item.win_amount}</td>
                <td>${new Date(item.created_at).toLocaleString()}</td>
            </tr>`).join('');

            return `<table>
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Result</th>
                        <th>Win amount</th>
                        <th>Played at</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>`;
        }
    </script>
@endsection
