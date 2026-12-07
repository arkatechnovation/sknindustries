<?php
// Lock the server-side counter throughout verification so concurrent requests
// cannot bypass the limit. New browser cookies do not reset this counter.
function skn_admin_login_attempt($identity, callable $verify, $now = null)
{
    $now = $now ?? time();
    $key = hash('sha256', __DIR__ . '|' . $identity);
    $handle = @fopen(sys_get_temp_dir() . '/skn-login-' . $key . '.json', 'c+');
    if (!$handle) {
        return 'unavailable';
    }
    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return 'unavailable';
    }
    try {
        $state = json_decode(stream_get_contents($handle), true);
        if (!is_array($state)) {
            $state = ['failures' => 0, 'blocked_until' => 0];
        }
        if (($state['blocked_until'] ?? 0) > $now) {
            return 'blocked';
        }
        if (!empty($state['blocked_until'])) {
            $state = ['failures' => 0, 'blocked_until' => 0];
        }
        $valid = $verify();
        if ($valid) {
            $state = ['failures' => 0, 'blocked_until' => 0];
        } else {
            $state['failures']++;
            if ($state['failures'] >= 5) {
                $state['blocked_until'] = $now + 900;
            }
        }
        rewind($handle);
        if (!ftruncate($handle, 0) || fwrite($handle, json_encode($state)) === false || !fflush($handle)) {
            return 'unavailable';
        }
        return $valid ? 'success' : ($state['blocked_until'] > $now ? 'blocked' : 'invalid');
    } catch (Throwable $error) {
        error_log('Admin login verification failed.');
        return 'unavailable';
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}
