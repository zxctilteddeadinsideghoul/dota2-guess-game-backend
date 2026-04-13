@extends('admin.layout')

@section('content')
    <section class="panel">
        <div class="toolbar">
            <div>
                <h1>Admin Panel</h1>
                <p class="muted">Manage which users can update rating points.</p>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Best score</th>
                    <th>Admin</th>
                    <th>Score updates</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->best_score }}</td>
                        <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                        <td>{{ $user->score_updates_blocked ? 'Blocked' : 'Allowed' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.toggle-score-lock', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit">
                                    {{ $user->score_updates_blocked ? 'Allow updates' : 'Block updates' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
