"""Isolated Apache route checks; fixtures do not execute application PHP.

HTTPS is simulated with a test header; the cPanel PHP handler is excluded.
The production files and running XAMPP service are never modified.
"""
import http.client
import socket
import subprocess
import tempfile
import time
from pathlib import Path
from urllib.parse import quote, unquote, urlsplit

root = Path(__file__).resolve().parents[1]
apache = Path('D:/xampp/apache')


def fixture_rules(path):
    return path.read_text(encoding='utf-8').replace(
        'RewriteCond %{HTTPS} off', 'RewriteCond %{HTTP:X-Test-HTTPS} !^on$'
    ).replace('AddHandler application/x-httpd-ea-php82 .php .php8 .phtml', '# fixture: PHP is not executed')


with tempfile.TemporaryDirectory(dir=root / 'tests') as folder:
    base = Path(folder)
    web = base / 'web'
    web.mkdir()
    (web / '.htaccess').write_text(fixture_rules(root / '.htaccess.live'), encoding='utf-8')
    names = ['index.php', 'about.php', 'corrugatedBox.php', 'pp-corugatedbox.php', 'blog-1.php',
             'admin/login.php', 'admin/index.php', 'assets/example.css', 'robots.txt', 'sitemap.xml', '.env', 'example.sql']
    for name in names:
        path = web / name
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_text('fixture')
    (web / 'admin/.htaccess').write_text(fixture_rules(root / 'admin/.htaccess'), encoding='utf-8')
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        port = sock.getsockname()[1]
    config = f'ServerRoot "{apache.as_posix()}"\n'
    for module in ['authz_core', 'access_compat', 'authz_host', 'mime', 'dir', 'alias', 'rewrite', 'headers']:
        config += f'LoadModule {module}_module modules/mod_{module}.so\n'
    config += f'''Listen 127.0.0.1:{port}
ServerName www.sknindustries.com
PidFile "{(base / 'httpd.pid').as_posix()}"
ErrorLog "{(base / 'error.log').as_posix()}"
TypesConfig "{apache.as_posix()}/conf/mime.types"
DocumentRoot "{web.as_posix()}"
<Directory />
AllowOverride None
</Directory>
<Directory "{web.as_posix()}">
AllowOverride All
Require all granted
AcceptPathInfo On
</Directory>
'''
    conf = base / 'httpd.conf'
    conf.write_text(config)
    process = subprocess.Popen([str(apache / 'bin/httpd.exe'), '-X', '-f', str(conf)],
                               stdout=subprocess.PIPE, stderr=subprocess.PIPE,
                               creationflags=subprocess.CREATE_NO_WINDOW)
    try:
        for attempt in range(60):
            try:
                with socket.create_connection(('127.0.0.1', port), timeout=.3):
                    break
            except OSError:
                if process.poll() is not None:
                    raise RuntimeError(process.communicate()[1].decode())
                time.sleep(.1)
        cases = [('/', 200), ('/about', 200), ('/about/test', 301),
                 ('/product-details-sample', 200), ('/categories-details-sample', 200),
                 ('/blog-detail-sample', 200), ('/blog-detail-sample/test', 301),
                 ('/admin/login', 200), ('/assets/example.css', 200), ('/robots.txt', 200),
                 ('/sitemap.xml', 200), ('/.env', 403), ('/example.sql', 403), ('/?b=test', 410),
                 ('/product-details-Corrugated-Boxes', 301),
                 ('/categories-details-Packaging-Consumables', 301),
                 ('/blog-detail-skn-industries-%E2%80%94-an-ace-when-it-comes-to-plywood-pallets-manufacturers', 301)]
        failures = []
        redirects = {}
        for line in (root / '.htaccess.live').read_text(encoding='utf-8').splitlines():
            if line.startswith('Redirect 301 '):
                _, _, source, destination = line.split(' ', 3)
                encoded = quote(source, safe='/&(),-')
                cases.append((encoded, 301))
                redirects[encoded] = destination
        for url, expected in cases:
            connection = http.client.HTTPConnection('127.0.0.1', port, timeout=5)
            connection.request('GET', url, headers={'Host': 'www.sknindustries.com', 'X-Test-HTTPS': 'on'})
            response = connection.getresponse()
            response.read()
            print(response.status, url, response.getheader('Location', ''))
            if response.status != expected:
                failures.append((url, expected, response.status))
            if url in redirects and unquote(urlsplit(response.getheader('Location', '')).path) != redirects[url]:
                failures.append((url, 'wrong redirect destination'))
            connection.close()
        for host, secure in [('sknindustries.com', 'off'), ('sknindustries.com', 'on'), ('www.sknindustries.com', 'off')]:
            connection = http.client.HTTPConnection('127.0.0.1', port, timeout=5)
            connection.request('GET', '/about?source=test', headers={'Host': host, 'X-Test-HTTPS': secure})
            response = connection.getresponse()
            response.read()
            if response.status != 301 or response.getheader('Location') != 'https://www.sknindustries.com/about?source=test':
                failures.append((host, secure, 'canonical redirect failed'))
            connection.close()
        if failures:
            print((base / 'error.log').read_text(errors='replace'))
            raise AssertionError(failures)
    finally:
        process.terminate()
        process.communicate(timeout=10)
