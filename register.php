<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function respondJson(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function postedString(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respondJson(405, ['message' => 'Use POST to submit a registration.']);
}

$registration = [
    'name' => postedString('name'),
    'email' => postedString('email'),
    'phone' => postedString('phone'),
    'dob' => postedString('dob'),
    'gender' => postedString('gender'),
    'course' => postedString('course'),
];
$errors = [];

if (preg_match('/\A.{2,100}\z/u', $registration['name']) !== 1) {
    $errors[] = 'Enter a name between 2 and 100 characters.';
}

if (strlen($registration['email']) > 254 || filter_var($registration['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = 'Enter a valid email address.';
}

if (preg_match('/\A[0-9]{10}\z/', $registration['phone']) !== 1) {
    $errors[] = 'Enter a valid 10-digit phone number.';
}

$birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $registration['dob']);
$dateErrors = DateTimeImmutable::getLastErrors();
if (
    $birthDate === false
    || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
    || $birthDate->format('Y-m-d') !== $registration['dob']
    || $birthDate > new DateTimeImmutable('today')
) {
    $errors[] = 'Enter a valid date of birth that is not in the future.';
}

if (!in_array($registration['gender'], ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Choose a valid gender option.';
}

if (!in_array($registration['course'], ['BCA', 'B.Tech', 'BBA', 'B.Sc'], true)) {
    $errors[] = 'Choose a valid course.';
}

if (($_POST['confirm'] ?? '') !== 'on') {
    $errors[] = 'Confirm that the registration information is correct.';
}

if ($errors !== []) {
    respondJson(422, [
        'message' => 'Please correct the following information:',
        'errors' => $errors,
    ]);
}

try {
    $database = getDatabaseConnection();
    $statement = $database->prepare(
        'INSERT INTO registrations (full_name, email, phone, date_of_birth, gender, course)
         VALUES (:full_name, :email, :phone, :date_of_birth, :gender, :course)'
    );
    $statement->execute([
        'full_name' => $registration['name'],
        'email' => $registration['email'],
        'phone' => $registration['phone'],
        'date_of_birth' => $registration['dob'],
        'gender' => $registration['gender'],
        'course' => $registration['course'],
    ]);
} catch (RuntimeException $exception) {
    error_log('Registration database error: ' . $exception->getMessage());
    respondJson(500, [
        'message' => 'The registration could not be saved. Check the database configuration and try again.',
    ]);
}

respondJson(201, ['message' => 'Registration saved successfully.']);
