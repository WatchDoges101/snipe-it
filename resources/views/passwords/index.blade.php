@extends('layouts/default')

@section('title')
Passwords
@parent
@stop

@section('content')
<x-container>
    <x-box>
        <x-slot:header>
            Passwords Dashboard
        </x-slot:header>

        <x-slot:content>
            <div class="row" style="margin-bottom: 12px;">
                <div class="col-sm-8">
                    <form method="GET" action="{{ route('passwords.index') }}" class="form-inline" role="search">
                        <div class="form-group" style="margin-right: 8px; margin-bottom: 8px;">
                            <label for="search" class="sr-only">Search Names, Login Titles, or Usernames</label>
                            <input type="text" class="form-control" id="search" name="search" value="{{ $search ?? '' }}" placeholder="Search names, login titles, or usernames" style="min-width: 280px;">
                        </div>
                        <button type="submit" class="btn btn-default btn-sm" style="margin-bottom: 8px;">
                            <x-icon type="search" /> Search
                        </button>
                        @if (!empty($search))
                            <a href="{{ route('passwords.index') }}" class="btn btn-link btn-sm" style="margin-bottom: 8px;">Clear</a>
                        @endif
                    </form>
                </div>
                <div class="col-sm-4 text-right">
                    <a href="{{ route('passwords.create') }}" class="btn btn-primary btn-sm">
                        <x-icon type="plus" /> New Entry
                    </a>
                </div>
            </div>

            @if ($entries->isEmpty())
                @if (!empty($search))
                    <p class="text-muted">No password entries found for "{{ $search }}".</p>
                @else
                    <p class="text-muted">No password entries yet. Create one to start storing logins.</p>
                @endif
            @else
                <div class="table-responsive">
                    <table class="table table-striped" style="width: 100%; table-layout: fixed;">
                        <thead>
                        <tr>
                            <th style="width: 260px;">Name</th>
                            <th>Logins</th>
                            <th style="width: 150px;" class="text-right">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($entries as $entry)
                            <tr>
                                <td>
                                    <strong>
                                        <a href="{{ route('passwords.show', $entry) }}">{{ $entry->name }}</a>
                                    </strong>
                                </td>
                                @php
                                    $iconClassMap = [
                                        'key' => 'fas fa-key',
                                        'computer' => 'fas fa-computer',
                                        'link' => 'fas fa-link',
                                        'globe' => 'fas fa-globe',
                                        'envelope' => 'fas fa-envelope',
                                        'chart-line' => 'fas fa-chart-line',
                                        'store' => 'fas fa-store',
                                        'cart-shopping' => 'fas fa-cart-shopping',
                                        'printer' => 'fas fa-print',
                                        'database' => 'fas fa-database',
                                        'video' => 'fas fa-video',
                                        'qrcode' => 'fas fa-qrcode',
                                        'shield' => 'fas fa-shield-halved',
                                        'truck' => 'fas fa-truck',
                                        'adobe' => 'fas fa-link',
                                        'alexa' => 'fas fa-link',
                                        'facebook' => 'fab fa-facebook-f',
                                        'x-twitter' => 'fab fa-x-twitter',
                                        'google' => 'fab fa-google',
                                        'github' => 'fab fa-github',
                                        'basecamp' => 'fas fa-link',
                                        'buffer' => 'fab fa-buffer',
                                        'etsy' => 'fab fa-etsy',
                                        'feedly' => 'fas fa-link',
                                        'ibm' => 'fas fa-computer',
                                        'linkedin' => 'fab fa-linkedin-in',
                                        'magento' => 'fab fa-magento',
                                        'microsoft' => 'fab fa-microsoft',
                                        'apple' => 'fab fa-apple',
                                        'amazon' => 'fab fa-amazon',
                                        'oracle' => 'fas fa-database',
                                        'pinterest' => 'fab fa-pinterest-p',
                                        'skype' => 'fab fa-skype',
                                        'slack' => 'fab fa-slack',
                                        'snapchat' => 'fab fa-snapchat',
                                        'squarespace' => 'fab fa-squarespace',
                                        'teamviewer' => 'fas fa-computer',
                                        'tumblr' => 'fab fa-tumblr',
                                        'vimeo' => 'fab fa-vimeo-v',
                                        'youtube' => 'fab fa-youtube',
                                        'zendesk' => 'fas fa-link',
                                        'discord' => 'fab fa-discord',
                                        'dropbox' => 'fab fa-dropbox',
                                        'instagram' => 'fab fa-instagram',
                                        'chrome' => 'fab fa-chrome',
                                        'firefox' => 'fab fa-firefox-browser',
                                    ];
                                @endphp
                                <td style="word-break: break-word; text-align: left;">
                                    @if (!empty($entry->fields))
                                        <div style="display: flex; flex-wrap: wrap; justify-content: flex-start; gap: 8px;">
                                            @foreach (($entry->fields ?? []) as $login)
                                                @php
                                                    $iconKey = $login['icon'] ?? 'key';
                                                    $iconClass = $iconClassMap[$iconKey] ?? $iconClassMap['key'];
                                                @endphp
                                                <div style="display: inline-flex; align-items: center; gap: 6px; border: 1px solid #d2d6de; border-radius: 999px; padding: 4px 10px; max-width: 100%; background: #f9fafc;">
                                                    <i class="{{ $iconClass }}" aria-hidden="true" style="color: #000;"></i>
                                                    <strong style="white-space: nowrap; color: #000;">{{ $login['title'] ?? ($login['key'] ?? 'Login') }}</strong>
                                                    @if (!empty($login['username']))
                                                        <span class="text-muted" style="white-space: nowrap;">{{ $login['username'] }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">No logins saved.</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('passwords.edit', $entry) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('passwords.destroy', $entry) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this entry?');">Delete</button>
                                    </form>
                                </td>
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
