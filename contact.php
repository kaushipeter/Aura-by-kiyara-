<?php
include 'includes/db.php';
include 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($email && $message) {
        // Save to database
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (email, message) VALUES (?, ?)");
            $stmt->execute([$email, $message]);
            
            // Send email
            $to = 'thesheenapeter2006@gmail.com';
            $subject = 'New Contact Message from Aura by Kiyara';
            $emailBody = "You have received a new message from the contact form.\n\n";
            $emailBody .= "From: $email\n\n";
            $emailBody .= "Message:\n$message\n";
            $headers = "From: $email\r\n";
            $headers .= "Reply-To: $email\r\n";
            
            // Note: mail() function may not work on all servers
            // For production, consider using PHPMailer or a service like SendGrid
            @mail($to, $subject, $emailBody, $headers);
            
            $success = 'Thank you for your message! We will get back to you soon.';
        } catch (PDOException $e) {
            $error = 'Failed to send message. Please try again.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>

<style>
    .contact-container {
        max-width: 1000px;
        margin: 50px auto;
        padding: 40px;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-top: 30px;
    }
    .contact-info {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    }
    .contact-info h2 {
        color: #8B7355;
        margin-bottom: 20px;
    }
    .contact-item {
        margin-bottom: 25px;
        display: flex;
        align-items: start;
    }
    .contact-item i {
        color: #8B7355;
        font-size: 24px;
        margin-right: 15px;
        margin-top: 5px;
    }
    .contact-item-content h3 {
        margin: 0 0 5px 0;
        color: #333;
        font-size: 16px;
    }
    .contact-item-content p {
        margin: 0;
        color: #666;
        line-height: 1.6;
    }
    .contact-form {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    }
    .contact-form h2 {
        color: #8B7355;
        margin-bottom: 20px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #555;
        font-weight: 500;
    }
    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #8B7355;
    }
    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #8B7355;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-submit:hover {
        background: #6d5a44;
    }
    .success {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .error {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .page-title {
        text-align: center;
        color: #8B7355;
        margin-bottom: 10px;
    }
    .page-subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
        .contact-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="contact-container">
    <h1 class="page-title">Contact Us</h1>
    <p class="page-subtitle">We'd love to hear from you! Get in touch with us.</p>
    
    <div class="contact-grid">
        <div class="contact-info">
            <h2>Get In Touch</h2>
            
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <div class="contact-item-content">
                    <h3>Phone</h3>
                    <p>+94701528305</p>
                </div>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <div class="contact-item-content">
                    <h3>Email</h3>
                    <p>thesheenapeter2006@gmail.com</p>
                </div>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div class="contact-item-content">
                    <h3>Address</h3>
                    <p>abcd, 5th lane,<br>
                    jinasena mawatha,<br>
                    kadawatha,<br>
                    Sri Lanka</p>
                </div>
            </div>
            
            <div class="contact-item">
                <i class="fas fa-clock"></i>
                <div class="contact-item-content">
                    <h3>Business Hours</h3>
                    <p>Monday - Saturday: 9:00 AM - 6:00 PM<br>
                    Sunday: Closed</p>
                </div>
            </div>
        </div>
        
        <div class="contact-form">
            <h2>Send Us a Message</h2>
            
            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="email">Your Email *</label>
                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                </div>
                
                <div class="form-group">
                    <label for="message">Your Message *</label>
                    <textarea id="message" name="message" rows="6" required placeholder="Write your message here..."></textarea>
                </div>
                
                <button type="submit" class="btn-submit">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
