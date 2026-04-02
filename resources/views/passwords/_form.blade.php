<div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-3 control-label">Name</label>
    <div class="col-md-7 required">
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $entry->name ?? '') }}" required>
        {!! $errors->first('name', '<span class="alert-msg"><i class="fas fa-times"></i> :message</span>') !!}
    </div>
</div>

<div class="form-group">
    <label class="col-md-3 control-label">Logins</label>
    <div class="col-md-7">
        <p class="help-block" style="margin-top:0;">Add one or more logins. Each login can include a title, username, password, and OTP secret. None of these fields are required.</p>
        @php
            $storedLogins = is_array($entry->fields ?? null) ? $entry->fields : [];
            $defaultLogins = [['title' => '', 'username' => '', 'password' => '', 'otp_secret' => '', 'icon' => 'auto']];
            $iconOptions = [
                'auto' => 'Auto Detect',
                'key' => 'Key',
                'facebook' => 'Facebook',
                'x-twitter' => 'X / Twitter',
                'google' => 'Google',
                'github' => 'GitHub',
                'linkedin' => 'LinkedIn',
                'microsoft' => 'Microsoft',
                'apple' => 'Apple',
                'amazon' => 'Amazon',
                'slack' => 'Slack',
                'discord' => 'Discord',
                'dropbox' => 'Dropbox',
                'instagram' => 'Instagram',
                'chrome' => 'Chrome',
                'firefox' => 'Firefox',
            ];

            $existingLogins = old('logins', count($storedLogins) > 0
                ? array_map(function ($login) {
                    return [
                        'title' => $login['title'] ?? ($login['key'] ?? ''),
                        'username' => $login['username'] ?? '',
                        'password' => $login['password'] ?? ($login['value'] ?? ''),
                        'otp_secret' => $login['otp_secret'] ?? '',
                        'icon' => $login['icon'] ?? 'auto',
                    ];
                }, $storedLogins)
                : $defaultLogins
            );
        @endphp
        <div id="logins-wrapper">
            @foreach ($existingLogins as $index => $login)
                <div class="row" style="margin-bottom:8px;" data-row>
                    <div class="col-xs-2">
                        <input type="text" class="form-control" name="logins[{{ $index }}][title]" value="{{ $login['title'] ?? '' }}" placeholder="Login title">
                    </div>
                    <div class="col-xs-2">
                        <input type="text" class="form-control" name="logins[{{ $index }}][username]" value="{{ $login['username'] ?? '' }}" placeholder="Username">
                    </div>
                    <div class="col-xs-3">
                        <div class="input-group">
                            <input type="password" class="form-control" name="logins[{{ $index }}][password]" value="{{ $login['password'] ?? '' }}" placeholder="Password" data-password-input>
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-default" data-toggle-password title="Show/Hide password" aria-label="Show or hide password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                    <div class="col-xs-2">
                        <input type="text" class="form-control" name="logins[{{ $index }}][otp_secret]" value="{{ $login['otp_secret'] ?? '' }}" placeholder="OTP secret">
                    </div>
                    <div class="col-xs-2">
                        <select class="form-control" name="logins[{{ $index }}][icon]" data-icon-select>
                            @foreach ($iconOptions as $iconValue => $iconLabel)
                                <option value="{{ $iconValue }}" {{ (($login['icon'] ?? 'auto') === $iconValue) ? 'selected' : '' }}>{{ $iconLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xs-1">
                        <button type="button" class="btn btn-danger btn-sm" data-remove-row aria-label="Remove login" title="Remove login" style="width: 34px; padding: 6px 0;">
                            <x-icon type="delete" />
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-default" id="add-login-row">
            <x-icon type="plus" /> Add Login
        </button>
    </div>
</div>

@section('moar_scripts')
<script>
    (function () {
        var wrapper = document.getElementById('logins-wrapper');
        var addButton = document.getElementById('add-login-row');
        var iconOptions = @json($iconOptions);

        if (!wrapper || !addButton) {
            return;
        }

        function detectIcon(title) {
            var value = (title || '').toLowerCase();
            var normalized = value.replace(/[-_]/g, ' ').replace(/\s+/g, ' ').trim();
            if (value.indexOf('facebook') !== -1) return 'facebook';
            if (normalized.indexOf('twitter') !== -1 || normalized === 'x' || normalized.indexOf('x.com') !== -1 || normalized.indexOf(' x ') !== -1 || /^x\s*\/\s*twitter$/.test(normalized)) return 'x-twitter';
            if (value.indexOf('google') !== -1 || value.indexOf('gmail') !== -1) return 'google';
            if (value.indexOf('github') !== -1) return 'github';
            if (value.indexOf('linkedin') !== -1) return 'linkedin';
            if (value.indexOf('microsoft') !== -1 || value.indexOf('outlook') !== -1) return 'microsoft';
            if (value.indexOf('apple') !== -1 || value.indexOf('icloud') !== -1) return 'apple';
            if (value.indexOf('amazon') !== -1 || value.indexOf('aws') !== -1) return 'amazon';
            if (value.indexOf('slack') !== -1) return 'slack';
            if (value.indexOf('discord') !== -1) return 'discord';
            if (value.indexOf('dropbox') !== -1) return 'dropbox';
            if (value.indexOf('instagram') !== -1) return 'instagram';
            if (value.indexOf('chrome') !== -1 || value.indexOf('google chrome') !== -1) return 'chrome';
            if (value.indexOf('firefox') !== -1 || value.indexOf('mozilla') !== -1) return 'firefox';
            return 'key';
        }

        function buildIconSelectHtml(index) {
            var html = '<select class="form-control" name="logins[' + index + '][icon]" data-icon-select>';
            Object.keys(iconOptions).forEach(function (value) {
                html += '<option value="' + value + '">' + iconOptions[value] + '</option>';
            });
            html += '</select>';
            return html;
        }

        function nextIndex() {
            return wrapper.querySelectorAll('[data-row]').length;
        }

        function addRow() {
            var index = nextIndex();
            var row = document.createElement('div');
            row.className = 'row';
            row.style.marginBottom = '8px';
            row.setAttribute('data-row', '');
            row.innerHTML = [
                '<div class="col-xs-2">',
                '  <input type="text" class="form-control" name="logins[' + index + '][title]" placeholder="Login title">',
                '</div>',
                '<div class="col-xs-2">',
                '  <input type="text" class="form-control" name="logins[' + index + '][username]" placeholder="Username">',
                '</div>',
                '<div class="col-xs-3">',
                '  <div class="input-group">',
                '    <input type="password" class="form-control" name="logins[' + index + '][password]" placeholder="Password" data-password-input>',
                '    <span class="input-group-btn">',
                '      <button type="button" class="btn btn-default" data-toggle-password title="Show/Hide password" aria-label="Show or hide password"><i class="fas fa-eye"></i></button>',
                '    </span>',
                '  </div>',
                '</div>',
                '<div class="col-xs-2">',
                '  <input type="text" class="form-control" name="logins[' + index + '][otp_secret]" placeholder="OTP secret">',
                '</div>',
                '<div class="col-xs-2">',
                buildIconSelectHtml(index),
                '</div>',
                '<div class="col-xs-1">',
                '  <button type="button" class="btn btn-danger btn-sm" data-remove-row aria-label="Remove login" title="Remove login" style="width: 34px; padding: 6px 0;"><i class="fas fa-trash"></i></button>',
                '</div>'
            ].join('');
            wrapper.appendChild(row);
        }

        addButton.addEventListener('click', addRow);

        wrapper.addEventListener('click', function (event) {
            var removeButton = event.target.closest('[data-remove-row]');
            if (removeButton) {
                var row = removeButton.closest('[data-row]');
                if (row) {
                    row.remove();
                }
                return;
            }

            var toggleButton = event.target.closest('[data-toggle-password]');
            if (toggleButton) {
                var passwordInput = toggleButton.closest('.input-group').querySelector('[data-password-input]');
                if (!passwordInput) {
                    return;
                }
                passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
                return;
            }
        });

        wrapper.addEventListener('input', function (event) {
            var titleInput = event.target;
            if (!titleInput.matches('input[name*="[title]"]')) {
                return;
            }

            var row = titleInput.closest('[data-row]');
            if (!row) {
                return;
            }

            var iconSelect = row.querySelector('[data-icon-select]');
            if (!iconSelect) {
                return;
            }

            if (iconSelect.value === 'auto' || iconSelect.value === '' || !iconOptions[iconSelect.value]) {
                iconSelect.value = detectIcon(titleInput.value);
            }
        });
    })();
</script>
@endsection
