<?php
// lib.php
require_once 'config.php';

// create user + account
function create_user($name, $email, $password) {
    global $pdo;
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt->execute([$name, $email, $hash]);
    $user_id = $pdo->lastInsertId();
    $stmt2 = $pdo->prepare("INSERT INTO accounts (user_id, balance) VALUES (?, 0.00)");
    $stmt2->execute([$user_id]);
    $pdo->commit();
    return $user_id;
}

function get_user_by_email($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function get_account_by_user_id($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM accounts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function get_account_by_id($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM accounts WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function record_transaction($from_acc, $to_acc, $amount, $type, $desc = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO transactions (from_account, to_account, amount, type, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$from_acc, $to_acc, $amount, $type, $desc]);
}

// deposit
function deposit($account_id, $amount, $description = null) {
    global $pdo;
    if ($amount <= 0) throw new Exception("Invalid amount");
    $pdo->beginTransaction();
    // lock row
    $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE id = ? FOR UPDATE");
    $stmt->execute([$account_id]);
    $row = $stmt->fetch();
    if (!$row) { $pdo->rollBack(); throw new Exception("Account not found"); }
    $new = bcadd($row['balance'], $amount, 2);
    $stmt2 = $pdo->prepare("UPDATE accounts SET balance = ? WHERE id = ?");
    $stmt2->execute([$new, $account_id]);
    record_transaction(null, $account_id, $amount, 'deposit', $description);
    $pdo->commit();
}

// withdraw
function withdraw($account_id, $amount, $description = null) {
    global $pdo;
    if ($amount <= 0) throw new Exception("Invalid amount");
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE id = ? FOR UPDATE");
    $stmt->execute([$account_id]);
    $row = $stmt->fetch();
    if (!$row) { $pdo->rollBack(); throw new Exception("Account not found"); }
    if (bccomp($row['balance'], $amount, 2) < 0) { $pdo->rollBack(); throw new Exception("Insufficient funds"); }
    $new = bcsub($row['balance'], $amount, 2);
    $stmt2 = $pdo->prepare("UPDATE accounts SET balance = ? WHERE id = ?");
    $stmt2->execute([$new, $account_id]);
    record_transaction($account_id, null, $amount, 'withdraw', $description);
    $pdo->commit();
}

// transfer
function transfer($from_acc, $to_acc, $amount, $description = null) {
    global $pdo;
    if ($amount <= 0) throw new Exception("Invalid amount");
    $pdo->beginTransaction();
    // lock both accounts consistently by id order to avoid deadlocks
    $first = min($from_acc, $to_acc);
    $second = max($from_acc, $to_acc);
    $stmt = $pdo->prepare("SELECT id, balance FROM accounts WHERE id IN (?,?) FOR UPDATE");
    $stmt->execute([$first, $second]);
    $rows = $stmt->fetchAll();
    if (count($rows) < 2) { $pdo->rollBack(); throw new Exception("Account(s) not found"); }
    // map rows
    $map = [];
    foreach ($rows as $r) $map[$r['id']] = $r['balance'];
    if (bccomp($map[$from_acc], $amount, 2) < 0) { $pdo->rollBack(); throw new Exception("Insufficient funds"); }
    $new_from = bcsub($map[$from_acc], $amount, 2);
    $new_to = bcadd($map[$to_acc], $amount, 2);
    $stmt1 = $pdo->prepare("UPDATE accounts SET balance = ? WHERE id = ?");
    $stmt1->execute([$new_from, $from_acc]);
    $stmt1->execute([$new_to, $to_acc]);
    record_transaction($from_acc, $to_acc, $amount, 'transfer', $description);
    $pdo->commit();
}
