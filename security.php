<?php
/**
 * Shared security helpers: configuration, sessions, database access,
 * output escaping, CSRF protection and cart ownership.
 */

if (!defined('ELBA_SECURITY')) {
    define('ELBA_SECURITY', true);

    /* ---------- Configuration ---------- */

    // Real environment variables win; a local .env file (never committed) is the fallback.
    function config($key, $default = '')
    {
        static $file = null;
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return $value;
        }
        if ($file === null) {
            $file = array();
            $path = __DIR__ . '/.env';
            if (is_readable($path)) {
                foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                    $line = trim($line);
                    if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                        continue;
                    }
                    list($name, $val) = explode('=', $line, 2);
                    $file[trim($name)] = trim(trim($val), "\"'");
                }
            }
        }
        return isset($file[$key]) && $file[$key] !== '' ? $file[$key] : $default;
    }

    /* ---------- Sessions ---------- */

    function start_secure_session()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        // Lax, not Strict: the payment provider redirects customers back to this site.
        session_set_cookie_params(array(
            'lifetime' => 0,
            'path' => '/',
            'secure' => $https,
            'httponly' => true,
            'samesite' => 'Lax',
        ));
        session_start();
    }

    /* ---------- Database ---------- */

    function db_connect()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        // Heroku's ClearDB add-on provides a single URL.
        $port = (int) config('DB_PORT', '3306');
        $url = config('DATABASE_URL', config('CLEARDB_DATABASE_URL'));
        if ($url !== '') {
            $parts = parse_url($url);
            $host = isset($parts['host']) ? $parts['host'] : 'localhost';
            $user = isset($parts['user']) ? rawurldecode($parts['user']) : '';
            $pass = isset($parts['pass']) ? rawurldecode($parts['pass']) : '';
            $port = isset($parts['port']) ? $parts['port'] : 3306;
            $name = isset($parts['path']) ? ltrim($parts['path'], '/') : '';
        } else {
            $host = config('DB_HOST', 'localhost');
            $user = config('DB_USER', 'root');
            $pass = config('DB_PASSWORD', '');
            $name = config('DB_NAME', 'elbamarket');
        }
        $conn = @mysqli_connect($host, $user, $pass, $name, $port);
        if (!$conn) {
            error_log('Database connection failed: ' . mysqli_connect_error());
            http_response_code(503);
            die('Service temporarily unavailable. Please try again later.');
        }
        return $conn;
    }

    // Runs a prepared statement. Returns a result set for reads, true for writes, false on error.
    function db_query($conn, $sql, $params = array())
    {
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            error_log('Database prepare failed: ' . mysqli_error($conn));
            return false;
        }
        if ($params) {
            $values = array();
            foreach ($params as $param) {
                $values[] = $param === null || is_array($param) ? '' : (string) $param;
            }
            mysqli_stmt_bind_param($stmt, str_repeat('s', count($values)), ...$values);
        }
        if (!mysqli_stmt_execute($stmt)) {
            error_log('Database query failed: ' . mysqli_stmt_error($stmt));
            return false;
        }
        if (mysqli_stmt_field_count($stmt) > 0) {
            return mysqli_stmt_get_result($stmt);
        }
        return true;
    }

    /* ---------- Output ---------- */

    // Escapes for HTML. Existing rows may already hold entities, so they are not encoded twice.
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
    }

    /* ---------- CSRF ---------- */

    function csrf_token()
    {
        start_secure_session();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    function csrf_field()
    {
        return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
    }

    function require_csrf()
    {
        $sent = isset($_POST['csrf']) ? $_POST['csrf'] : (isset($_GET['csrf']) ? $_GET['csrf'] : '');
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
            http_response_code(403);
            die('Your session has expired. Please go back, refresh the page and try again.');
        }
    }

    /* ---------- Cart ---------- */

    // Identifies whose cart this is. Guests get a random server-side key; client-supplied
    // headers such as X-Forwarded-For are never used, because anyone can forge them.
    function cart_owner()
    {
        start_secure_session();
        if (isset($_SESSION['user_id'])) {
            return $_SESSION['user_id'];
        }
        if (empty($_SESSION['guest_cart'])) {
            $_SESSION['guest_cart'] = 'g' . bin2hex(random_bytes(6));
        }
        return $_SESSION['guest_cart'];
    }

    // After login, moves the guest cart to the customer's account.
    function claim_guest_cart($conn)
    {
        if (isset($_SESSION['user_id']) && !empty($_SESSION['guest_cart'])) {
            if (db_query($conn, 'UPDATE addcart SET address = ? WHERE address = ?',
                array($_SESSION['user_id'], $_SESSION['guest_cart'])) === true) {
                unset($_SESSION['guest_cart']);
            }
        }
    }

    function clean_quantity($value)
    {
        return max(1, min(100000, (int) (is_scalar($value) ? $value : 1)));
    }

    // Changes the quantity of one cart line the visitor owns. The price always comes
    // from the product table, never from the browser.
    function update_cart_line($conn, $id, $quantity)
    {
        $quantity = clean_quantity($quantity);
        return db_query($conn, 'UPDATE addcart c JOIN farmproduce f ON f.product_id = c.p_id
            SET c.quantity = ?, c.price = f.price * ? WHERE c.id = ? AND c.address = ?',
            array($quantity, $quantity, $id, cart_owner()));
    }

    /* ---------- Email verification ---------- */

    function send_otp($email)
    {
        $_SESSION['otp'] = (string) random_int(100000, 999999);
        $_SESSION['otp_attempts'] = 0;
        $_SESSION['otp_expires'] = time() + 900;
        $sent = mail(
            $email,
            'ElbaMarket OTP verification email',
            'This is your One Time Password, OTP: ' . $_SESSION['otp'],
            'From: info@elbamarket.com'
        );
        if (!$sent) {
            error_log('Could not send the OTP email');
        }
        return $sent;
    }

    function verify_otp($code)
    {
        if (empty($_SESSION['otp']) || time() > $_SESSION['otp_expires'] || $_SESSION['otp_attempts'] >= 5) {
            return false;
        }
        $_SESSION['otp_attempts']++;
        if (!is_string($code) || !hash_equals($_SESSION['otp'], trim($code))) {
            return false;
        }
        unset($_SESSION['otp'], $_SESSION['otp_attempts'], $_SESSION['otp_expires']);
        return true;
    }
}
