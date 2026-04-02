<div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
    <label for="name" class="col-md-12 control-label" style="text-align:left;">Name</label>
    <div class="col-md-12 required">
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $entry->name ?? '') }}" required>
        {!! $errors->first('name', '<span class="alert-msg"><i class="fas fa-times"></i> :message</span>') !!}
    </div>
</div>

<div class="form-group">
    <label class="col-md-12 control-label" style="text-align:left;">Logins</label>
    <div class="col-md-12">
        <p class="help-block" style="margin-top:0;">Add one or more logins. Each login can include a title, username, password, and OTP secret. None of these fields are required.</p>
        @php
            $storedLogins = is_array($entry->fields ?? null) ? $entry->fields : [];
            $defaultLogins = [['title' => '', 'username' => '', 'password' => '', 'otp_secret' => '', 'icon' => 'auto']];
            $iconOptions = [
                'auto' => 'Auto Detect',
                'key' => 'Key',
                'computer' => 'Computer',
                'link' => 'Link',
                'globe' => 'Website',
                'envelope' => 'Email',
                'chart-line' => 'Analytics',
                'store' => 'Store',
                'cart-shopping' => 'Shopping Cart',
                'printer' => 'Printer',
                'database' => 'Database',
                'video' => 'Video',
                'qrcode' => 'QR Code',
                'shield' => 'Security',
                'truck' => 'Shipping',
                'facebook' => 'Facebook',
                'x-twitter' => 'X / Twitter',
                'google' => 'Google',
                'github' => 'GitHub',
                'buffer' => 'Buffer',
                'etsy' => 'Etsy',
                'linkedin' => 'LinkedIn',
                'magento' => 'Magento',
                'microsoft' => 'Microsoft',
                'apple' => 'Apple',
                'amazon' => 'Amazon',
                'pinterest' => 'Pinterest',
                'skype' => 'Skype',
                'slack' => 'Slack',
                'snapchat' => 'Snapchat',
                'squarespace' => 'Squarespace',
                'tumblr' => 'Tumblr',
                'vimeo' => 'Vimeo',
                'youtube' => 'YouTube',
                'discord' => 'Discord',
                'dropbox' => 'Dropbox',
                'instagram' => 'Instagram',
                'chrome' => 'Chrome',
                'firefox' => 'Firefox',
            ];

            $existingLogins = old('logins', count($storedLogins) > 0
                ? array_map(function ($login) {
                    $title = $login['title'] ?? ($login['key'] ?? '');
                    $savedIcon = $login['icon'] ?? 'auto';

                    $normalizedTitle = strtolower(trim(str_replace(['-', '_'], ' ', $title)));
                    $autoDetectedIcon = 'key';

                    if (str_contains($normalizedTitle, 'adobe') || str_contains($normalizedTitle, 'alexa')) {
                        $autoDetectedIcon = 'link';
                    } elseif (str_contains($normalizedTitle, 'facebook')) {
                        $autoDetectedIcon = 'facebook';
                    } elseif (str_contains($normalizedTitle, 'twitter') || $normalizedTitle === 'x' || str_contains($normalizedTitle, 'x.com') || preg_match('/^x\s*\/\s*twitter$/', $normalizedTitle) === 1) {
                        $autoDetectedIcon = 'x-twitter';
                    } elseif (str_contains($normalizedTitle, 'google') || str_contains($normalizedTitle, 'gmail')) {
                        $autoDetectedIcon = 'google';
                    } elseif (str_contains($normalizedTitle, 'github')) {
                        $autoDetectedIcon = 'github';
                    } elseif (str_contains($normalizedTitle, 'basecamp')) {
                        $autoDetectedIcon = 'link';
                    } elseif (str_contains($normalizedTitle, 'buffer')) {
                        $autoDetectedIcon = 'buffer';
                    } elseif (str_contains($normalizedTitle, 'etsy')) {
                        $autoDetectedIcon = 'etsy';
                    } elseif (str_contains($normalizedTitle, 'feedly')) {
                        $autoDetectedIcon = 'link';
                    } elseif (str_contains($normalizedTitle, 'ibm')) {
                        $autoDetectedIcon = 'computer';
                    } elseif (str_contains($normalizedTitle, 'linkedin')) {
                        $autoDetectedIcon = 'linkedin';
                    } elseif (str_contains($normalizedTitle, 'magento')) {
                        $autoDetectedIcon = 'magento';
                    } elseif (str_contains($normalizedTitle, 'microsoft') || str_contains($normalizedTitle, 'outlook')) {
                        $autoDetectedIcon = 'microsoft';
                    } elseif (str_contains($normalizedTitle, 'apple') || str_contains($normalizedTitle, 'icloud')) {
                        $autoDetectedIcon = 'apple';
                    } elseif (str_contains($normalizedTitle, 'amazon') || str_contains($normalizedTitle, 'aws')) {
                        $autoDetectedIcon = 'amazon';
                    } elseif (str_contains($normalizedTitle, 'oracle')) {
                        $autoDetectedIcon = 'database';
                    } elseif (str_contains($normalizedTitle, 'pinterest')) {
                        $autoDetectedIcon = 'pinterest';
                    } elseif (str_contains($normalizedTitle, 'skype')) {
                        $autoDetectedIcon = 'skype';
                    } elseif (str_contains($normalizedTitle, 'slack')) {
                        $autoDetectedIcon = 'slack';
                    } elseif (str_contains($normalizedTitle, 'snapchat')) {
                        $autoDetectedIcon = 'snapchat';
                    } elseif (str_contains($normalizedTitle, 'squarespace') || str_contains($normalizedTitle, 'squarspace')) {
                        $autoDetectedIcon = 'squarespace';
                    } elseif (str_contains($normalizedTitle, 'teamviewer')) {
                        $autoDetectedIcon = 'computer';
                    } elseif (str_contains($normalizedTitle, 'tumblr')) {
                        $autoDetectedIcon = 'tumblr';
                    } elseif (str_contains($normalizedTitle, 'vimeo')) {
                        $autoDetectedIcon = 'vimeo';
                    } elseif (str_contains($normalizedTitle, 'youtube')) {
                        $autoDetectedIcon = 'youtube';
                    } elseif (str_contains($normalizedTitle, 'zendesk')) {
                        $autoDetectedIcon = 'link';
                    } elseif (str_contains($normalizedTitle, 'discord')) {
                        $autoDetectedIcon = 'discord';
                    } elseif (str_contains($normalizedTitle, 'dropbox')) {
                        $autoDetectedIcon = 'dropbox';
                    } elseif (str_contains($normalizedTitle, 'instagram')) {
                        $autoDetectedIcon = 'instagram';
                    } elseif (str_contains($normalizedTitle, 'chrome')) {
                        $autoDetectedIcon = 'chrome';
                    } elseif (str_contains($normalizedTitle, 'firefox') || str_contains($normalizedTitle, 'mozilla')) {
                        $autoDetectedIcon = 'firefox';
                    } elseif (str_contains($normalizedTitle, 'analytics') || str_contains($normalizedTitle, 'survey')) {
                        $autoDetectedIcon = 'chart-line';
                    } elseif (str_contains($normalizedTitle, 'canon') || str_contains($normalizedTitle, 'fiery') || str_contains($normalizedTitle, 'fmaudit') || str_contains($normalizedTitle, 'printer')) {
                        $autoDetectedIcon = 'printer';
                    } elseif (str_contains($normalizedTitle, 'database') || str_contains($normalizedTitle, 'sql')) {
                        $autoDetectedIcon = 'database';
                    } elseif (str_contains($normalizedTitle, 'qr code')) {
                        $autoDetectedIcon = 'qrcode';
                    } elseif (str_contains($normalizedTitle, 'zoom') || str_contains($normalizedTitle, 'webex')) {
                        $autoDetectedIcon = 'video';
                    } elseif (str_contains($normalizedTitle, 'ups') || str_contains($normalizedTitle, 'quantum view')) {
                        $autoDetectedIcon = 'truck';
                    } elseif (str_contains($normalizedTitle, 'hosting') || str_contains($normalizedTitle, 'website') || str_contains($normalizedTitle, 'portal') || str_contains($normalizedTitle, 'domain')) {
                        $autoDetectedIcon = 'globe';
                    } elseif (str_contains($normalizedTitle, 'mail') || str_contains($normalizedTitle, 'email')) {
                        $autoDetectedIcon = 'envelope';
                    } elseif (str_contains($normalizedTitle, 'barracuda') || str_contains($normalizedTitle, 'broadcom') || str_contains($normalizedTitle, 'symantec') || str_contains($normalizedTitle, 'knowbe4')) {
                        $autoDetectedIcon = 'shield';
                    } elseif (str_contains($normalizedTitle, 'computer') || str_contains($normalizedTitle, 'vmware') || str_contains($normalizedTitle, 'vlsc') || str_contains($normalizedTitle, 'hp support') || str_contains($normalizedTitle, 'hpe support') || str_contains($normalizedTitle, 'lansweeper') || str_contains($normalizedTitle, 'live optics')) {
                        $autoDetectedIcon = 'computer';
                    }

                    return [
                        'title' => $title,
                        'username' => $login['username'] ?? '',
                        'password' => $login['password'] ?? ($login['value'] ?? ''),
                        'otp_secret' => $login['otp_secret'] ?? '',
                        'icon' => ($savedIcon === 'auto' || $savedIcon === $autoDetectedIcon) ? 'auto' : $savedIcon,
                    ];
                }, $storedLogins)
                : $defaultLogins
            );
        @endphp
        <div id="logins-wrapper">
            @foreach ($existingLogins as $index => $login)
                <div class="well well-sm" style="margin-bottom:12px;" data-row>
                    <div class="row" style="margin-bottom:8px;">
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="logins[{{ $index }}][title]" value="{{ $login['title'] ?? '' }}" placeholder="Login title">
                        </div>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" name="logins[{{ $index }}][username]" value="{{ $login['username'] ?? '' }}" placeholder="Username">
                        </div>
                        <div class="col-sm-4">
                            <div class="input-group">
                                <input type="password" class="form-control" name="logins[{{ $index }}][password]" value="{{ $login['password'] ?? '' }}" placeholder="Password" data-password-input>
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-default" data-toggle-password title="Show/Hide password" aria-label="Show or hide password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="logins[{{ $index }}][otp_secret]" value="{{ $login['otp_secret'] ?? '' }}" placeholder="OTP secret">
                        </div>
                        <div class="col-sm-5">
                            <select class="form-control" name="logins[{{ $index }}][icon]" data-icon-select>
                                @foreach ($iconOptions as $iconValue => $iconLabel)
                                    <option value="{{ $iconValue }}" {{ (($login['icon'] ?? 'auto') === $iconValue) ? 'selected' : '' }}>{{ $iconLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-2 text-right">
                            <button type="button" class="btn btn-danger btn-sm" data-remove-row aria-label="Remove login" title="Remove login">
                                <x-icon type="delete" />
                            </button>
                        </div>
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
            if (value.indexOf('adobe') !== -1 || value.indexOf('alexa') !== -1) return 'link';
            if (value.indexOf('facebook') !== -1) return 'facebook';
            if (normalized.indexOf('twitter') !== -1 || normalized === 'x' || normalized.indexOf('x.com') !== -1 || normalized.indexOf(' x ') !== -1 || /^x\s*\/\s*twitter$/.test(normalized)) return 'x-twitter';
            if (value.indexOf('google') !== -1 || value.indexOf('gmail') !== -1) return 'google';
            if (value.indexOf('github') !== -1) return 'github';
            if (value.indexOf('basecamp') !== -1) return 'link';
            if (value.indexOf('buffer') !== -1) return 'buffer';
            if (value.indexOf('etsy') !== -1) return 'etsy';
            if (value.indexOf('feedly') !== -1) return 'link';
            if (value.indexOf('ibm') !== -1) return 'computer';
            if (value.indexOf('linkedin') !== -1) return 'linkedin';
            if (value.indexOf('magento') !== -1) return 'magento';
            if (value.indexOf('microsoft') !== -1 || value.indexOf('outlook') !== -1) return 'microsoft';
            if (value.indexOf('apple') !== -1 || value.indexOf('icloud') !== -1) return 'apple';
            if (value.indexOf('amazon') !== -1 || value.indexOf('aws') !== -1) return 'amazon';
            if (value.indexOf('oracle') !== -1) return 'database';
            if (value.indexOf('pinterest') !== -1) return 'pinterest';
            if (value.indexOf('skype') !== -1) return 'skype';
            if (value.indexOf('slack') !== -1) return 'slack';
            if (value.indexOf('snapchat') !== -1) return 'snapchat';
            if (value.indexOf('squarespace') !== -1 || value.indexOf('squarspace') !== -1) return 'squarespace';
            if (value.indexOf('teamviewer') !== -1) return 'computer';
            if (value.indexOf('tumblr') !== -1) return 'tumblr';
            if (value.indexOf('vimeo') !== -1) return 'vimeo';
            if (value.indexOf('youtube') !== -1) return 'youtube';
            if (value.indexOf('zendesk') !== -1) return 'link';
            if (value.indexOf('discord') !== -1) return 'discord';
            if (value.indexOf('dropbox') !== -1) return 'dropbox';
            if (value.indexOf('instagram') !== -1) return 'instagram';
            if (value.indexOf('chrome') !== -1 || value.indexOf('google chrome') !== -1) return 'chrome';
            if (value.indexOf('firefox') !== -1 || value.indexOf('mozilla') !== -1) return 'firefox';
            if (value.indexOf('analytics') !== -1 || value.indexOf('survey') !== -1 || value.indexOf('smart survey') !== -1) return 'chart-line';
            if (value.indexOf('canon') !== -1 || value.indexOf('fiery') !== -1 || value.indexOf('fmaudit') !== -1 || value.indexOf('printer') !== -1) return 'printer';
            if (value.indexOf('database') !== -1 || value.indexOf('oracle') !== -1 || value.indexOf('sql') !== -1) return 'database';
            if (value.indexOf('qr code') !== -1 || value.indexOf('qr codes') !== -1) return 'qrcode';
            if (value.indexOf('zoom') !== -1 || value.indexOf('webex') !== -1) return 'video';
            if (value.indexOf('ups') !== -1 || value.indexOf('quantum view') !== -1) return 'truck';
            if (value.indexOf('hosting') !== -1 || value.indexOf('website') !== -1 || value.indexOf('portal') !== -1 || value.indexOf('domain') !== -1 || value.indexOf('network solutions') !== -1 || value.indexOf('earthlink') !== -1 || value.indexOf('windstream') !== -1 || value.indexOf('comcast') !== -1 || value.indexOf('gtt') !== -1) return 'globe';
            if (value.indexOf('mail') !== -1 || value.indexOf('email') !== -1) return 'envelope';
            if (value.indexOf('bestbuy') !== -1 || value.indexOf('best buy') !== -1 || value.indexOf('anthropologie') !== -1 || value.indexOf('crate & barrel') !== -1 || value.indexOf('crate and barrel') !== -1 || value.indexOf("lowe's") !== -1 || value.indexOf('staples') !== -1 || value.indexOf('williams-sonoma') !== -1 || value.indexOf('sur la table') !== -1) return 'store';
            if (value.indexOf('cdw') !== -1 || value.indexOf('pcconnection') !== -1 || value.indexOf('pcm') !== -1 || value.indexOf('shi') !== -1 || value.indexOf('insight') !== -1) return 'cart-shopping';
            if (value.indexOf('barracuda') !== -1 || value.indexOf('broadcom') !== -1 || value.indexOf('symantec') !== -1 || value.indexOf('knowbe4') !== -1 || value.indexOf('sorbs') !== -1 || value.indexOf('zerolag') !== -1) return 'shield';
            if (value.indexOf('computer') !== -1 || value.indexOf('vmware') !== -1 || value.indexOf('vlsc') !== -1 || value.indexOf('hp support') !== -1 || value.indexOf('hpe support') !== -1 || value.indexOf('hp passport') !== -1 || value.indexOf('lansweeper') !== -1 || value.indexOf('live optics') !== -1) return 'computer';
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
            row.className = 'well well-sm';
            row.style.marginBottom = '12px';
            row.setAttribute('data-row', '');
            row.innerHTML = [
                '<div class="row" style="margin-bottom:8px;">',
                '  <div class="col-sm-4">',
                '    <input type="text" class="form-control" name="logins[' + index + '][title]" placeholder="Login title">',
                '  </div>',
                '  <div class="col-sm-4">',
                '    <input type="text" class="form-control" name="logins[' + index + '][username]" placeholder="Username">',
                '  </div>',
                '  <div class="col-sm-4">',
                '    <div class="input-group">',
                '      <input type="password" class="form-control" name="logins[' + index + '][password]" placeholder="Password" data-password-input>',
                '      <span class="input-group-btn">',
                '        <button type="button" class="btn btn-default" data-toggle-password title="Show/Hide password" aria-label="Show or hide password"><i class="fas fa-eye"></i></button>',
                '      </span>',
                '    </div>',
                '  </div>',
                '</div>',
                '<div class="row">',
                '  <div class="col-sm-5">',
                '    <input type="text" class="form-control" name="logins[' + index + '][otp_secret]" placeholder="OTP secret">',
                '  </div>',
                '  <div class="col-sm-5">',
                buildIconSelectHtml(index),
                '  </div>',
                '  <div class="col-sm-2 text-right">',
                '    <button type="button" class="btn btn-danger btn-sm" data-remove-row aria-label="Remove login" title="Remove login"><i class="fas fa-trash"></i></button>',
                '  </div>',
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
