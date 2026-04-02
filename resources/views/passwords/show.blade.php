@extends('layouts/default')

@section('title')
{{ $entry->name }}
@parent
@stop

@section('content')
<x-container>
    <x-box>
        <x-slot:header>
            {{ $entry->name }}
        </x-slot:header>

        <x-slot:content>
            <div class="row" style="margin-bottom: 12px;">
                <div class="col-sm-6">
                    <button type="button" class="btn btn-default btn-sm" id="toggle-password-visibility" data-hidden="false">
                        <x-icon type="locked" /> Hide Passwords
                    </button>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('passwords.index') }}" class="btn btn-default btn-sm">
                        <x-icon type="home" /> Back to Passwords
                    </a>
                    <a href="{{ route('passwords.edit', ['passwordEntry' => $entry, 'return_to' => 'entry']) }}" class="btn btn-warning btn-sm">
                        <x-icon type="edit" /> Edit
                    </a>
                </div>
            </div>

            @if (empty($entry->fields))
                <p class="text-muted">No logins saved for this entry.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped" style="width: 100%; table-layout: fixed;">
                        <thead>
                        <tr>
                            <th style="width: 26%;">Login Title</th>
                            <th style="width: 24%;">Username</th>
                            <th style="width: 25%;">Password</th>
                            <th style="width: 25%;">OTP Secret</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach (($entry->fields ?? []) as $login)
                            <tr>
                                <td style="word-break: break-word;">{{ $login['title'] ?? '' }}</td>
                                <td style="word-break: break-word;">{{ $login['username'] ?? '' }}</td>
                                <td style="word-break: break-word;">
                                    <span data-password-cell data-password-value="{{ e($login['password'] ?? '') }}">{{ $login['password'] ?? '' }}</span>
                                </td>
                                <td style="word-break: break-word;">{{ $login['otp_secret'] ?? '' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-slot:content>
    </x-box>
</x-container>
@stop

@section('moar_scripts')
<script>
    (function () {
        var toggleButton = document.getElementById('toggle-password-visibility');
        if (!toggleButton) {
            return;
        }

        function renderPasswords(hidden) {
            var cells = document.querySelectorAll('[data-password-cell]');
            cells.forEach(function (cell) {
                var value = cell.getAttribute('data-password-value') || '';
                if (hidden && value !== '') {
                    cell.textContent = '************';
                } else {
                    cell.textContent = value;
                }
            });
        }

        toggleButton.addEventListener('click', function () {
            var hidden = toggleButton.getAttribute('data-hidden') === 'true';
            var nextHidden = !hidden;
            toggleButton.setAttribute('data-hidden', nextHidden ? 'true' : 'false');
            toggleButton.innerHTML = nextHidden
                ? '<i class="fas fa-lock"></i> Show Passwords'
                : '<i class="fas fa-lock"></i> Hide Passwords';
            renderPasswords(nextHidden);
        });
    })();
</script>
@endsection
