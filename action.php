<?php

require __DIR__.'/includes/init.php';
checkPost();
$action = field('action', 20);
$home = positive($_POST['home'] ?? '');
$id = positive($_POST['id'] ?? '');
function passwordInput($new = false, $key = 'password')
{
    $password = $_POST[$key] ?? null;
    if (!is_string($password) || strlen($password) > 72 || str_contains($password, "\0") || ($new && mb_strlen($password) < 12)) {
        problem('Use at least 12 characters and at most 72 bytes for your password.');
    }
    return $password;
}
function signIn($row)
{
    resetSession();
    $_SESSION['uid'] = $row['id'];
    $_SESSION['version'] = $row['version'];
}
function recoveryCode()
{
    $code = bin2hex(random_bytes(16));
    run('UPDATE users SET recovery_hash=? WHERE id=?', [hash('sha256', $code),$_SESSION['uid']]);
    $_SESSION['recovery'] = $code;
}
switch ($action) {
    case 'register':
        limitRate('signup', 10);
        $name = field('name', 100);
        $email = emailValue();
        $hash = password_hash(passwordInput(true), PASSWORD_DEFAULT);
        try {
            run('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)', [$name,$email,$hash]);
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }problem('Could not register. Try logging in or resetting your password.');
        }
        signIn(['id' => (int)$db->lastInsertId(),'version' => 0]);
        recoveryCode();
        if ($home) {
            redirect('property-details.php?id='.$home, 'Welcome! You can save the property now. Visit Account for your recovery code.');
        }
        redirect('dashboard.php', 'Your account is ready.');
    case 'login':
        limitRate('login', 30);
        $email = emailValue();
        $admin = ($_POST['admin'] ?? '') === '1';
        limitRate('login:'.$email, 8);
        $row = one('SELECT id,version,password_hash,role,active FROM users WHERE email=?', [$email]);
        $ok = password_verify(passwordInput(), $row['password_hash'] ?? '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
        if (!$ok || !$row || !$row['active'] || ($admin && $row['role'] !== 'admin')) {
            redirect('login.php?home='.$home.($admin ? '&admin=1' : ''), 'Unable to log in. Check your email and password.');
        }
        signIn($row);
        if ($admin || $row['role'] === 'admin') {
            redirect('admin/index.php');
        }
        redirect($home ? 'property-details.php?id='.$home : 'dashboard.php');
        // no break
    case 'forgot':
        limitRate('forgot', 6);
        $email = emailValue();
        if (!filter_var($sender, FILTER_VALIDATE_EMAIL) || !function_exists('mail')) {
            problem('Email delivery is unavailable. Please use a recovery code.');
        }
        $row = one('SELECT id FROM users WHERE email=? AND active=1', [$email]);
        if ($row) {
            $code = bin2hex(random_bytes(16));
            run('UPDATE users SET reset_hash=?,reset_until=DATE_ADD(NOW(),INTERVAL 30 MINUTE) WHERE id=?', [hash('sha256', $code),$row['id']]);
            if (!mail($email, 'Haven password reset', "Enter this code at $siteUrl/forgot.php within 30 minutes:\n$code\nIgnore this email if you did not request it.", ['From' => $sender])) {
                error_log('Haven password email not accepted by mail transport.');
            }
        }
        redirect('forgot.php', 'If the account is active, check your inbox for a reset code.');
        // no break
    case 'reset':
        limitRate('reset', 10);
        $code = hash('sha256', field('code', 64));
        $hash = password_hash(passwordInput(true), PASSWORD_DEFAULT);
        $change = run('UPDATE users SET password_hash=?,version=version+1,recovery_hash=NULL,reset_hash=NULL,reset_until=NULL WHERE active=1 AND (recovery_hash=? OR (reset_hash=? AND reset_until>NOW()))', [$hash,$code,$code]);
        if (!$change->rowCount()) {
            problem('Invalid or expired reset code.');
        }
        resetSession();
        redirect('login.php', 'Password updated. Log in and generate a new recovery code under Profile & settings.');
        // no break
    case 'contact':
        limitRate('contact', 10);
        run('INSERT INTO contact_messages(name,email,phone,subject,message) VALUES(?,?,?,?,?)', [field('name', 100),emailValue(),phoneValue(true),field('subject', 150),field('message', 3000)]);
        redirect('contact.php', 'Thank you. Your message has been received.');
}
requireUser();
$uid = $user['id'];
switch ($action) {
    case 'profile':
        run('UPDATE users SET name=?,phone=? WHERE id=? AND active=1', [field('name', 100),phoneValue(),$uid]);
        redirect('dashboard.php?tab=profile', 'Profile saved.');
        // no break
    case 'recovery':case 'password':
        limitRate('security:'.$uid, 8);
        $hash = one('SELECT password_hash FROM users WHERE id=? AND active=1', [$uid])['password_hash'];
        if (!password_verify(passwordInput(false, 'current'), $hash)) {
            problem('Your current password does not match.');
        }
        if ($action === 'password') {
            $updated = run('UPDATE users SET password_hash=?,version=version+1,reset_hash=NULL,reset_until=NULL WHERE id=? AND version=?', [password_hash(passwordInput(true), PASSWORD_DEFAULT),$uid,$user['version']]);
            if (!$updated->rowCount()) {
                problem('Please log in again.', 403);
            }
            signIn(['id' => $uid,'version' => $user['version'] + 1]);
        }
        recoveryCode();
        redirect('dashboard.php?tab=profile', 'Security settings updated.');
        // no break
    case 'favorite':
        $db->beginTransaction();
        $property = one('SELECT title FROM properties WHERE id=? AND deleted_at IS NULL FOR UPDATE', [$id]);
        if (!$property) {
            problem('This home is no longer listed.', 404);
        }
        $on = !run('DELETE FROM favourites WHERE property_id=? AND user_id=?', [$id,$uid])->rowCount();
        if ($on) {
            run('INSERT INTO favourites(user_id,property_id) VALUES(?,?)', [$uid,$id]);
        }
        $db->commit();
        if (($_SERVER['HTTP_ACCEPT'] ?? '') !== 'application/json') {
            redirect('dashboard.php?tab=saved');
        }
        header('Content-Type: application/json');
        echo json_encode(['saved' => $on,'title' => $property['title']]);
        exit;
}
if (!isset(REQUESTS[$action])) {
    problem('Unknown request.');
}
limitRate('request:'.$uid, 24);
$message = field('message', 3000);
$db->beginTransaction();
if (!one("SELECT id FROM properties WHERE id=? AND deleted_at IS NULL AND availability='Available' FOR UPDATE", [$id])) {
    problem('This home is not currently available.');
}
if ($action === 'inquiry') {
    run('INSERT INTO rental_inquiries(user_id,property_id,message) VALUES(?,?,?)', [$uid,$id,$message]);
} else {
    $date = field('date', 10);
    $when = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$when || $when->format('Y-m-d') !== $date || $when < new DateTimeImmutable('tomorrow') || $when > new DateTimeImmutable('+1 year')) {
        problem('Choose a date from tomorrow through next year.');
    }
    $table = REQUESTS[$action];
    if (one("SELECT id FROM $table WHERE user_id=? AND property_id=? AND status IN ('Pending','Confirmed')",[$uid,$id])) {
        problem('You already have an active request for this home.');
    }
    run("INSERT INTO $table(user_id,property_id,requested_date,message) VALUES(?,?,?,?)",[$uid,$id,$date,$message]);
}
$db->commit();
redirect('dashboard.php?tab='.$action,'Request submitted. Pending review.');
