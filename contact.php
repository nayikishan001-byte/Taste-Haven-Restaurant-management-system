<?php
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $success = 'Thank you for contacting us! We will get back to you soon.';
    }
}
?>

<h1 style="text-align: center; color: #2c3e50; margin-bottom: 3rem;">Contact Us</h1>

<div class="contact-form">
    <?php if ($success): ?>
    <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone">
        </div>
        
        <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" required></textarea>
        </div>
        
        <button type="submit" class="btn">Send Message</button>
    </form>
</div>

<div style="margin-top: 3rem; text-align: center;">
    <h2 style="color: #2c3e50; margin-bottom: 1.5rem;">Get in Touch</h2>
    <p><strong>Email:</strong> info@tastehaven.com</p>
    <p><strong>Phone:</strong> (555) 123-4567</p>
    <p><strong>Address:</strong> 123 Culinary Street, Foodville, FL 12345</p>
    <p><strong>Hours:</strong> Monday - Sunday, 11:00 AM - 10:00 PM</p>
</div>
