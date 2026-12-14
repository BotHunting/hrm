<?php
declare(strict_types=1);
/**
 * Library bersama untuk test suite SIM HRM.
 * Dipakai oleh tests/run.php — bukan untuk dijalankan langsung.
 */

$GLOBALS['hrm_pass'] = 0;
$GLOBALS['hrm_fail'] = 0;
$GLOBALS['hrm_skip'] = 0;

function hrm_check(string $name, bool $cond, string $detail = ''): void
{
    global $hrm_pass, $hrm_fail;
    if ($cond) {
        $hrm_pass++;
        echo "  PASS  $name\n";
    } else {
        $hrm_fail++;
        echo "  FAIL  $name" . ($detail !== '' ? "  — $detail" : '') . "\n";
    }
}

function hrm_skip(string $name, string $reason): void
{
    global $hrm_skip;
    $hrm_skip++;
    echo "  SKIP  $name  — $reason\n";
}

/** Iterator rekursif file .php pada direktori. */
function hrm_php_files(string $dir): array
{
    $out = [];
    if (!is_dir($dir)) {
        return $out;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $f) {
        if ($f->isFile() && strtolower($f->getExtension()) === 'php') {
            $out[] = $f->getPathname();
        }
    }
    sort($out);
    return $out;
}

/** Deteksi error PHP yang tercetak di body HTML.
 *  Wajib ada konteks "on line N" / "in /path" agar tidak false-positive
 *  pada teks JS/CSS biasa (mis. `warning: 'btn-warning'`). */
function hrm_has_php_error(string $body): ?string
{
    // Format CLI/plain: "Deprecated: msg in /file on line 123"
    if (preg_match('/(?:Deprecated|Warning|Notice|Fatal error|Parse error):[^\n]{0,400}?\bon\s+line\s+\d+/i', $body, $m)) {
        return trim($m[0]);
    }
    // Format html_errors: "<b>Warning</b>: msg<br />"
    if (preg_match('/<b>(?:Deprecated|Warning|Notice|Fatal error|Parse error)<\/b>/i', $body, $m)) {
        return $m[0];
    }
    // Exception tak tertangani
    if (preg_match('/Uncaught\s+[\\\\\w]+(?:Error|Exception)/', $body, $m)) {
        return $m[0];
    }
    return null;
}

/**
 * Ekstrak tag pembuka <form ...> dari HTML.
 * Regex naif `[^>]*` gagal karena atribut bisa berisi `<?= ... ?>` (ada `>`).
 * Scanner ini melewati section quoted dan pasangan `?>` di dalam tag.
 *
 * @return array<int, array{tag:string, pos:int, end:int}>
 */
function hrm_form_tags(string $html): array
{
    $tags = [];
    $offset = 0;
    $len = strlen($html);
    while (($pos = stripos($html, '<form', $offset)) !== false) {
        // Pastikan '<form' diikuti batas kata (bukan '<format' dsb.)
        $next = $html[$pos + 5] ?? '';
        if ($next !== '' && !ctype_space($next) && $next !== '>') {
            $offset = $pos + 5;
            continue;
        }
        $i = $pos + 5;
        $tag = '<form';
        $quote = null;
        while ($i < $len) {
            $c = $html[$i];
            if ($quote !== null) {
                if ($c === $quote) {
                    $quote = null;
                }
            } elseif ($c === '"' || $c === "'") {
                $quote = $c;
            } elseif (substr($html, $i, 2) === '?>') {
                $tag .= '?>';
                $i += 2;
                continue;
            } elseif ($c === '>') {
                break;
            }
            $tag .= $c;
            $i++;
        }
        $tags[] = ['tag' => $tag, 'pos' => $pos, 'end' => $i];
        $offset = $i + 1;
    }
    return $tags;
}

/**
 * HTTP client minimal (cURL bila ada, fallback stream_context).
 * Cookie jar per-instance — satu instance = satu sesi login.
 */
class HrmClient
{
    private string $base;
    private string $jar;
    private array $cookies = [];
    private bool $useCurl;

    public function __construct(string $baseUrl)
    {
        $this->base = rtrim($baseUrl, '/');
        $this->useCurl = function_exists('curl_init');
        $this->jar = tempnam(sys_get_temp_dir(), 'hrm_ck_');
    }

    public function __destruct()
    {
        @unlink($this->jar);
    }

    /** @return array{status:int, body:string, headers:array<string,string>} */
    public function request(string $method, string $path, ?array $post = null, bool $follow = true): array
    {
        $url = str_starts_with($path, 'http') ? $path : $this->base . $path;
        if ($this->useCurl) {
            return $this->curl($method, $url, $post, $follow);
        }
        return $this->streams($method, $url, $post, $follow);
    }

    public function get(string $path, bool $follow = true): array
    {
        return $this->request('GET', $path, null, $follow);
    }

    private function curl(string $method, string $url, ?array $post, bool $follow): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => $follow,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_COOKIEJAR => $this->jar,
            CURLOPT_COOKIEFILE => $this->jar,
            CURLOPT_USERAGENT => 'HRM-TestSuite/1.0',
        ]);
        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post ?? []));
        }
        $raw = (string) curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        // curl_close() deprecated sejak PHP 8.5 dan no-op sejak PHP 8.0 — jangan panggil.
        return $this->split($status, substr($raw, 0, $headerSize), substr($raw, $headerSize));
    }

    private function streams(string $method, string $url, ?array $post, bool $follow): array
    {
        $redirects = 0;
        do {
            $headers = [
                'User-Agent: HRM-TestSuite/1.0',
                'Connection: close',
            ];
            foreach ($this->cookies as $name => $value) {
                $headers[] = 'Cookie: ' . $name . '=' . $value;
            }
            $opts = [
                'http' => [
                    'method' => strtoupper($method),
                    'header' => implode("\r\n", $headers),
                    'timeout' => 15,
                    'ignore_errors' => true,
                ],
            ];
            if ($post !== null) {
                $opts['http']['content'] = http_build_query($post);
                $opts['http']['header'] .= "\r\nContent-Type: application/x-www-form-urlencoded";
            }
            $ctx = stream_context_create($opts);
            $body = @file_get_contents($url, false, $ctx);
            if ($body === false) {
                return ['status' => 0, 'body' => '', 'headers' => []];
            }
            $respHeaders = $http_response_header ?? [];
            $status = 0;
            $location = null;
            foreach ($respHeaders as $h) {
                if (preg_match('#^HTTP/\S+\s+(\d+)#', $h, $m)) {
                    $status = (int) $m[1];
                }
                if (stripos($h, 'set-cookie:') === 0) {
                    $this->storeCookie($h);
                }
                if (stripos($h, 'location:') === 0) {
                    $location = trim(substr($h, 9));
                }
            }
            $method = 'GET'; // redirect selalu GET untuk kebutuhan test ini
            $post = null;
            if (!$follow || $status < 300 || $status >= 400 || $location === null || ++$redirects > 5) {
                return ['status' => $status, 'body' => $body, 'headers' => $this->headersMap($respHeaders)];
            }
            $url = str_starts_with($location, 'http') ? $location : $this->base . $location;
        } while (true);
    }

    private function storeCookie(string $headerLine): void
    {
        // "Set-Cookie: name=value; Path=/; ..."
        $parts = explode(';', substr($headerLine, 11));
        $pair = trim($parts[0]);
        $eq = strpos($pair, '=');
        if ($eq === false) {
            return;
        }
        $this->cookies[trim(substr($pair, 0, $eq))] = trim(substr($pair, $eq + 1));
    }

    private function split(int $status, string $headerBlock, string $body): array
    {
        $headers = [];
        foreach (preg_split('/\r?\n/', trim($headerBlock)) as $line) {
            if (strpos($line, ':') !== false) {
                [$k, $v] = explode(':', $line, 2);
                $headers[strtolower(trim($k))] = trim($v);
            }
        }
        return ['status' => $status, 'body' => $body, 'headers' => $headers];
    }

    private function headersMap(array $lines): array
    {
        $map = [];
        foreach ($lines as $h) {
            if (strpos($h, ':') !== false && !str_starts_with($h, 'HTTP/')) {
                [$k, $v] = explode(':', $h, 2);
                $map[strtolower(trim($k))] = trim($v);
            }
        }
        return $map;
    }

    /** Ambil token CSRF dari halaman form (default /login). */
    public function csrfToken(string $from = '/login'): ?string
    {
        $res = $this->get($from);
        if (preg_match('/name="_csrf"\s+value="([^"]+)"/', $res['body'], $m)
            || preg_match('/name="_csrf"[^>]*value="([^"]+)"/', $res['body'], $m)) {
            return html_entity_decode($m[1], ENT_QUOTES);
        }
        return null;
    }

    /** Login via POST /login; return true bila berhasil (bukan kembali ke /login). */
    public function login(string $username, string $password): bool
    {
        $token = $this->csrfToken('/login');
        if ($token === null) {
            return false;
        }
        $res = $this->request('POST', '/login', [
            '_csrf' => $token,
            'username' => $username,
            'password' => $password,
        ]);
        // Verifikasi sesi: /dashboard hanya render layout internal (hrm-sidebar)
        // bila login berhasil; gagal → redirect ke /login (layout publik).
        $check = $this->get('/dashboard');
        return $check['status'] === 200 && str_contains($check['body'], 'hrm-sidebar');
    }
}
