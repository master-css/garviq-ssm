<?php
declare(strict_types=1);
namespace App\Http\Controllers\Auth;
use App\Actions\User\CreateUser;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
class GarvIQSsoController extends Controller
{
    public function consume(Request $request): RedirectResponse
    {
        $token = (string) $request->input('token', '');
        $secret = (string) config('services.garviq_sso.secret', '');
        abort_if(strlen($secret) < 32, 503, 'GarvIQ SSO is not configured.');
        abort_if($token === '' || strlen($token) > 4096, 401, 'Invalid SSO token.');
        $parts = explode('.', $token);
        abort_unless(count($parts) === 2, 401, 'Invalid SSO token.');
        [$encodedPayload, $providedSignature] = $parts;
        $expectedSignature = rtrim(strtr(base64_encode(hash_hmac('sha256', $encodedPayload, $secret, true)), '+/', '-_'), '=');
        abort_unless(hash_equals($expectedSignature, $providedSignature), 401, 'Invalid SSO signature.');
        $decoded = base64_decode(strtr($encodedPayload, '-_', '+/') . str_repeat('=', (4 - strlen($encodedPayload) % 4) % 4), true);
        abort_if($decoded === false, 401, 'Invalid SSO payload.');
        $payload = json_decode($decoded, true);
        abort_unless(is_array($payload), 401, 'Invalid SSO payload.');
        abort_unless(($payload['iss'] ?? null) === 'garviq-panel' && ($payload['aud'] ?? null) === 'garviq-smm', 401, 'Invalid SSO audience.');
        abort_unless(is_numeric($payload['exp'] ?? null) && (int) $payload['exp'] >= time() && (int) $payload['exp'] <= time() + 90, 401, 'SSO token expired.');
        abort_unless(is_numeric($payload['iat'] ?? null) && (int) $payload['iat'] <= time() + 5, 401, 'Invalid SSO issue time.');
        abort_unless(in_array($payload['role'] ?? null, ['host', 'co-host'], true), 403, 'This GarvIQ role cannot access SMM.');
        $nonce = (string) ($payload['nonce'] ?? '');
        $email = mb_strtolower(trim((string) ($payload['email'] ?? '')));
        $name = trim((string) ($payload['name'] ?? ''));
        abort_unless(preg_match('/^[a-f0-9]{32}$/', $nonce) === 1, 401, 'Invalid SSO nonce.');
        abort_unless(filter_var($email, FILTER_VALIDATE_EMAIL) !== false, 401, 'Invalid SSO email.');
        abort_if($name === '', 401, 'Invalid SSO name.');
        abort_unless(Cache::add('garviq-sso:' . $nonce, true, now()->addMinutes(2)), 401, 'SSO token has already been used.');
        abort_unless(is_numeric($payload['host_id'] ?? null) && (int) $payload['host_id'] > 0, 401, 'Invalid GarvIQ host identity.');
        if (($payload['role'] ?? null) === 'co-host') {
            abort_unless(is_numeric($payload['sub_host_id'] ?? null) && (int) $payload['sub_host_id'] > 0, 401, 'Invalid GarvIQ co-host identity.');
        }

        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        // Never let an SSO assertion for a host/co-host take over a privileged SMM admin account.
        if ($user && $user->canAccessAdmin()) {
            abort(403, 'SMM administrator accounts cannot sign in through GarvIQ SSO.');
        }
        if ($user && $user->isBlocked()) {
            abort(403, 'This SMM account is blocked.');
        }
        if (! $user) {
            $user = CreateUser::execute([
                'name' => $name, 'email' => $email, 'password' => Str::random(64),
                'email_verified_at' => now(), 'is_invite' => false, 'registration_ip' => $request->ip(),
            ]);
        } elseif (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }
        Auth::login($user, remember: true);
        $request->session()->regenerate();
        $request->session()->put('garviq_sso_role', (string) $payload['role']);
        $request->session()->put('garviq_sso_host_id', (int) ($payload['host_id'] ?? 0));
        $request->session()->put('garviq_sso_sub_host_id', isset($payload['sub_host_id']) ? (int) $payload['sub_host_id'] : null);
        return redirect()->intended(route('app.calendar'));
    }
}
