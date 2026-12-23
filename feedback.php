<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

// Default values
$name = '';
$email = '';
$ratingInput = '';
$rating = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get submitted values
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $ratingInput = trim((string) filter_input(INPUT_POST, 'rating'));

    // Validate CSRF token
    $token = (string) filter_input(INPUT_POST, 'token');

    if (!isValidToken($token)) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    // Validate name
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    // Validate email
    if (
        $email === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        $errors[] = 'Sila masukkan alamat email yang sah.';
    }

    // Validate rating (whole number from 1 to 5)
    $rating = filter_var(
        $ratingInput,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1,
                'max_range' => 5
            ]
        ]
    );

    if (!is_int($rating)) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    // Validate CAPTCHA
    $captchaAnswer = trim(
        (string) filter_input(INPUT_POST, 'captcha')
    );

    if (!isCorrectCaptcha($captchaAnswer)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    // Check whether there are errors
    $success = $errors === [];
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Maklum Balas</title>
</head>

<body>

    <h1>Maklum Balas Kursus</h1>

    <?php if ($success): ?>

        <p>
            Terima kasih, <?= escape($name) ?>.
            Penilaian anda: <?= escape((string) $rating) ?>.
        </p>

        <p>
            Email anda: <?= escape($email) ?>
        </p>

    <?php else: ?>

        <?php foreach ($errors as $error): ?>

            <p style="color: red">
                <?= escape($error) ?>
            </p>

        <?php endforeach; ?>

        <form method="post">

            <input
                type="hidden"
                name="token"
                value="<?= escape(csrfToken()) ?>"
            >

            <p>
                Nama:
                <input
                    type="text"
                    name="name"
                    value="<?= escape($name) ?>"
                >
            </p>

            <p>
                Email:
                <input
                    type="text"
                    name="email"
                    value="<?= escape($email) ?>"
                >
            </p>

            <p>
                Penilaian (1–5):
                <input
                    type="text"
                    name="rating"
                    value="<?= escape($ratingInput) ?>"
                >
            </p>

            <p>
                Berapakah <?= escape(newCaptcha()) ?>?

                <input
                    type="text"
                    name="captcha"
                >
            </p>

            <button type="submit">Hantar</button>

        </form>

    <?php endif; ?>

</body>

</html>