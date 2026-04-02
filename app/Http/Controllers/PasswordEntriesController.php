<?php

namespace App\Http\Controllers;

use App\Models\PasswordEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;

class PasswordEntriesController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $entries = PasswordEntry::query()
            ->where('user_id', Auth::id())
            ->orderBy('name')
            ->get();

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $entries = $entries->filter(function (PasswordEntry $entry) use ($needle) {
                if (str_contains(mb_strtolower((string) $entry->name), $needle)) {
                    return true;
                }

                foreach (($entry->fields ?? []) as $login) {
                    $title = mb_strtolower((string) ($login['title'] ?? $login['key'] ?? ''));
                    $username = mb_strtolower((string) ($login['username'] ?? ''));

                    if (str_contains($title, $needle) || str_contains($username, $needle)) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        return view('passwords.index', compact('entries', 'search'));
    }

    public function create(): View
    {
        return view('passwords.create');
    }

    public function show(PasswordEntry $passwordEntry): View
    {
        $this->authorizeOwner($passwordEntry);

        return view('passwords.show', ['entry' => $passwordEntry]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'logins' => ['nullable', 'array'],
            'logins.*.title' => ['nullable', 'string', 'max:255'],
            'logins.*.username' => ['nullable', 'string', 'max:255'],
            'logins.*.password' => ['nullable', 'string', 'max:4000'],
            'logins.*.otp_secret' => ['nullable', 'string', 'max:4000'],
            'logins.*.icon' => ['nullable', 'string', 'max:50'],
        ]);

        PasswordEntry::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'fields' => $this->normalizeLogins($validated['logins'] ?? []),
        ]);

        return redirect()->route('passwords.index')->with('success', 'Password entry created.');
    }

    public function edit(Request $request, PasswordEntry $passwordEntry): View
    {
        $this->authorizeOwner($passwordEntry);

        $returnTo = $request->query('return_to', 'index');
        if (!in_array($returnTo, ['index', 'entry'], true)) {
            $returnTo = 'index';
        }

        return view('passwords.edit', ['entry' => $passwordEntry, 'returnTo' => $returnTo]);
    }

    public function update(Request $request, PasswordEntry $passwordEntry): RedirectResponse
    {
        $this->authorizeOwner($passwordEntry);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'return_to' => ['nullable', 'in:index,entry'],
            'logins' => ['nullable', 'array'],
            'logins.*.title' => ['nullable', 'string', 'max:255'],
            'logins.*.username' => ['nullable', 'string', 'max:255'],
            'logins.*.password' => ['nullable', 'string', 'max:4000'],
            'logins.*.otp_secret' => ['nullable', 'string', 'max:4000'],
            'logins.*.icon' => ['nullable', 'string', 'max:50'],
        ]);

        $passwordEntry->update([
            'name' => $validated['name'],
            'fields' => $this->normalizeLogins($validated['logins'] ?? []),
        ]);

        $returnTo = $validated['return_to'] ?? 'index';
        if ($returnTo === 'entry') {
            return redirect()->route('passwords.show', $passwordEntry)->with('success', 'Password entry updated.');
        }

        return redirect()->route('passwords.index')->with('success', 'Password entry updated.');
    }

    public function destroy(PasswordEntry $passwordEntry): RedirectResponse
    {
        $this->authorizeOwner($passwordEntry);

        $passwordEntry->delete();

        return redirect()->route('passwords.index')->with('success', 'Password entry deleted.');
    }

    /**
      * @param array<int, array{title?: string|null, username?: string|null, password?: string|null, otp_secret?: string|null, icon?: string|null}> $logins
      * @return array<int, array{title: string, username: string, password: string, otp_secret: string, icon: string}>
     */
    private function normalizeLogins(array $logins): array
    {
        $normalized = [];
          $allowedIcons = array_keys($this->iconClassMap());

        foreach ($logins as $login) {
            $title = trim((string) ($login['title'] ?? ''));
            $username = trim((string) ($login['username'] ?? ''));
            $password = trim((string) ($login['password'] ?? ''));
            $otpSecret = trim((string) ($login['otp_secret'] ?? ''));
            $selectedIcon = trim((string) ($login['icon'] ?? 'auto'));
            $resolvedIcon = $this->resolveIconKey($title, $selectedIcon, $allowedIcons);

            if ($title === '' && $username === '' && $password === '' && $otpSecret === '') {
                continue;
            }

            $normalized[] = [
                'title' => $title,
                'username' => $username,
                'password' => $password,
                'otp_secret' => $otpSecret,
                'icon' => $resolvedIcon,
            ];
        }

        return $normalized;
    }

    private function authorizeOwner(PasswordEntry $passwordEntry): void
    {
        if ((int) $passwordEntry->user_id !== (int) Auth::id()) {
            abort(403);
        }
    }

    /**
     * @param array<int, string> $allowedIcons
     */
    private function resolveIconKey(string $title, string $selectedIcon, array $allowedIcons): string
    {
        $normalized = strtolower($selectedIcon);
        if ($normalized !== '' && $normalized !== 'auto' && in_array($normalized, $allowedIcons, true)) {
            return $normalized;
        }

        return $this->detectIconKeyFromTitle($title);
    }

    private function detectIconKeyFromTitle(string $title): string
    {
        $value = strtolower(trim($title));
        $normalized = preg_replace('/\s+/', ' ', str_replace(['-', '_'], ' ', $value));
        $normalized = is_string($normalized) ? trim($normalized) : $value;
        $padded = ' '.$normalized.' ';

        if (str_contains($value, 'facebook')) {
            return 'facebook';
        }
        if (
            str_contains($normalized, 'twitter') ||
            str_contains($normalized, 'x.com') ||
            $normalized === 'x' ||
            str_contains($padded, ' x ') ||
            preg_match('/^x\s*\/\s*twitter$/', $normalized) === 1
        ) {
            return 'x-twitter';
        }
        if (str_contains($value, 'google') || str_contains($value, 'gmail')) {
            return 'google';
        }
        if (str_contains($value, 'github')) {
            return 'github';
        }
        if (str_contains($value, 'linkedin')) {
            return 'linkedin';
        }
        if (str_contains($value, 'microsoft') || str_contains($value, 'outlook')) {
            return 'microsoft';
        }
        if (str_contains($value, 'apple') || str_contains($value, 'icloud')) {
            return 'apple';
        }
        if (str_contains($value, 'amazon') || str_contains($value, 'aws')) {
            return 'amazon';
        }
        if (str_contains($value, 'slack')) {
            return 'slack';
        }
        if (str_contains($value, 'discord')) {
            return 'discord';
        }
        if (str_contains($value, 'dropbox')) {
            return 'dropbox';
        }
        if (str_contains($value, 'instagram')) {
            return 'instagram';
        }
        if (str_contains($value, 'chrome') || str_contains($value, 'google chrome')) {
            return 'chrome';
        }
        if (str_contains($value, 'firefox') || str_contains($value, 'mozilla')) {
            return 'firefox';
        }

        return 'key';
    }

    /**
     * @return array<string, string>
     */
    private function iconClassMap(): array
    {
        return [
            'key' => 'fas fa-key',
            'facebook' => 'fab fa-facebook-f',
            'x-twitter' => 'fab fa-x-twitter',
            'google' => 'fab fa-google',
            'github' => 'fab fa-github',
            'linkedin' => 'fab fa-linkedin-in',
            'microsoft' => 'fab fa-microsoft',
            'apple' => 'fab fa-apple',
            'amazon' => 'fab fa-amazon',
            'slack' => 'fab fa-slack',
            'discord' => 'fab fa-discord',
            'dropbox' => 'fab fa-dropbox',
            'instagram' => 'fab fa-instagram',
            'chrome' => 'fab fa-chrome',
            'firefox' => 'fab fa-firefox-browser',
        ];
    }
}
