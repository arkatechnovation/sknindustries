"""Run with Python 3. Uses isolated PHP, fake CAPTCHA/SMTP, no real mail or DB."""
import http.cookiejar
import json
import pathlib
import re
import shutil
import socket
import subprocess
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parents[1]
PHP = shutil.which('php') or str(ROOT.parent.parent / 'php/php.exe')
ENDPOINTS = ['mail-enquery.php', 'sendEnquiry-mail.php', 'sendRasieenquery.php']


def run():
    with tempfile.TemporaryDirectory(prefix='skn-form-test-') as directory:
        test_root = pathlib.Path(directory)
        (test_root / 'includes').mkdir()
        (test_root / 'PHPMailer/src').mkdir(parents=True)
        for endpoint in ENDPOINTS:
            shutil.copyfile(ROOT / endpoint, test_root / endpoint)
        shutil.copyfile(ROOT / 'includes/form-security.php', test_root / 'includes/form-security.php')
        (test_root / 'includes/env.php').write_text(
            '<?php function envValue($key,$default=null){return $default;}')
        (test_root / 'includes/recaptcha-verify.php').write_text(
            "<?php function verifyRecaptchaToken($token,$ip=null){"
            "return [$token==='test-pass','CAPTCHA verification failed.'];}")
        for file in ['Exception.php', 'SMTP.php']:
            (test_root / 'PHPMailer/src' / file).write_text('<?php')
        (test_root / 'PHPMailer/src/PHPMailer.php').write_text('''<?php
namespace PHPMailer\\PHPMailer;
#[\\AllowDynamicProperties]
class PHPMailer {
    function isSMTP() {} function setFrom(...$args) {} function addAddress(...$args) {}
    function isHTML(...$args) {}
    function send() {
        if (str_contains($this->Body, 'SMTP_FAIL')) {throw new \\RuntimeException('PRIVATE_SMTP_DETAIL');}
        file_put_contents(__DIR__.'/../../sent.json',json_encode(['body'=>$this->Body]));
        return true;
    }
}
''')
        (test_root / 'index.php').write_text(
            "<?php require __DIR__.'/includes/form-security.php'; skn_form_token_field();")
        with socket.socket() as sock:
            sock.bind(('127.0.0.1', 0))
            port = sock.getsockname()[1]
        command = [PHP, '-d', 'session.save_path=' + directory,
                   '-d', 'sys_temp_dir=' + directory,
                   '-d', 'upload_tmp_dir=' + directory,
                   '-S', f'127.0.0.1:{port}', '-t', directory]
        process = subprocess.Popen(command, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL,
                                   creationflags=getattr(subprocess, 'CREATE_NO_WINDOW', 0))
        try:
            base = f'http://127.0.0.1:{port}/'
            browser = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
            for attempt in range(50):
                try:
                    page = browser.open(base, timeout=2).read().decode()
                    break
                except OSError:
                    time.sleep(0.1)
            else:
                raise AssertionError('Test PHP server failed to start')
            token = re.search(r'name="form_token" value="([a-f0-9]{64})"', page)[1]
            valid = dict(name="O'Neil Kumar", phone='+91 (98765) 43210', email='test@example.com',
                         company='Packaging & Co.', state='Delhi', msg='Please quote for 3-ply boxes.',
                         product='3-Ply Boxes (White)', question='What sizes are available?',
                         form_token=token, hidden_input='', **{'g-recaptcha-response': 'test-pass'})

            def request(endpoint, fields=None, client=browser):
                body = None if fields is None else urllib.parse.urlencode(fields).encode()
                req = urllib.request.Request(base + endpoint, data=body)
                try:
                    response = client.open(req, timeout=10)
                except urllib.error.HTTPError as error:
                    response = error
                with response:
                    return response.status, response.read().decode(), response.headers

            def reset_limit():
                for path in test_root.glob('skn-public-forms-*.json'):
                    path.unlink()

            for endpoint in ENDPOINTS:
                reset_limit()
                assert request(endpoint)[0] == 405
                assert request(endpoint, {})[0] == 403
                other_browser = urllib.request.build_opener(
                    urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
                assert request(endpoint, valid, other_browser)[0] == 403
                for fields, status in [
                    ({'hidden_input': 'bot'}, 400),
                    ({'name[]': 'array', 'name': None}, 422),
                    ({'msg': 'x' * 5001, 'question': 'x' * 5001}, 422),
                    ({'email': 'test@example.com\r\nBcc:bad@example.com'}, 422),
                    ({'g-recaptcha-response': ''}, 422),
                ]:
                    data = valid | fields
                    data = {key: value for key, value in data.items() if value is not None}
                    assert request(endpoint, data)[0] == status, (endpoint, fields)
                reset_limit()
                status, body, _ = request(endpoint, valid)
                assert status == 200 and 'Form successfully submitted!' in body, (endpoint, body)
                payload = '<script>alert(1)</script><img src=x onerror=alert(1)>'
                assert request(endpoint, valid | {'msg': payload, 'question': payload})[0] == 200
                mail = json.loads((test_root / 'sent.json').read_text())['body']
                assert '<script>' not in mail and '&lt;script&gt;' in mail
                status, body, _ = request(endpoint, valid | {'msg': 'SMTP_FAIL', 'question': 'SMTP_FAIL'})
                assert status == 502 and 'PRIVATE_SMTP_DETAIL' not in body
                large_status, large_body, _ = request(endpoint, valid | {'msg': 'x' * 66000})
                assert large_status == 413, (large_status, large_body)
                print('PASS:', endpoint, 'method/CSRF/input/CAPTCHA/escaping/mail-failure checks')

            reset_limit()
            for attempt in range(10):
                status, _, _ = request(ENDPOINTS[attempt % 3], valid | {'form_token': 'invalid'})
                assert status == 403
            status, _, headers = request(ENDPOINTS[0], valid)
            assert status == 429 and int(headers['Retry-After']) > 0
            print('PASS: shared rate limit across all endpoints with Retry-After')
        finally:
            process.terminate()
            process.wait(timeout=10)


if __name__ == '__main__':
    run()
