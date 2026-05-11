@extends('layout')

@section('content')
    <section class="panel">
        <h1>Register</h1>
        <p>Enter your username and phone number to receive a unique seven-day access link.</p>

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('registration.store') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" required maxlength="255" autocomplete="username">
            </div>

            <div class="field">
                <label for="phone_number">Phonenumber</label>
                <input id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required maxlength="30" autocomplete="tel">
            </div>

            <div class="actions">
                <button type="submit">Register</button>
            </div>
        </form>
    </section>
@endsection
