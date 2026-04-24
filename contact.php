<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        requireCsrfOrFail();
        $name = sanitize((string) ($_POST['name'] ?? ''));
        $email = sanitize((string) ($_POST['email'] ?? ''));
        $message = sanitize((string) ($_POST['message'] ?? ''));
        if ($name === '' || $email === '' || $message === '') {
            throw new RuntimeException('All fields are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Enter a valid email address.');
        }
        $db = getDB();
        $stmt = $db->prepare('INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)');
        $stmt->execute(['name' => $name, 'email' => $email, 'message' => $message]);
        setFlash('success', 'Message sent successfully.');
        redirect('/glowra-beauty/contact.php');
    } catch (Throwable $e) {
        setFlash('error', $e->getMessage());
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<section class="section container">
    <h1>Contact Us</h1>
    <form method="post" class="auth-wrap">
        <?php echo csrfInput(); ?>
        <div class="form-group"><label>Name</label><input type="text" name="name" required></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Message</label><textarea name="message" rows="5" required></textarea></div>
        <button class="btn" type="submit">Send Message</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
