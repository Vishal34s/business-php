<?php
require_once 'config/db.php';

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_msg = "Please fill in all the required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $success_msg = "Thank you! Your message has been sent successfully.";
        } else {
            $error_msg = "Oops! Something went wrong. Please try again later.";
        }
        $stmt->close();
    }
}
?>
<?php include 'includes/header.php'; ?>

<section style="padding-top: 160px; padding-bottom: 100px;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 20px; text-align: center;">Get in Touch</h1>
        <p style="color: var(--gray); max-width: 600px; margin: 0 auto 50px; text-align: center;">Have a question or want to discuss a project? Reach out to our team using the form below, and we'll get back to you shortly.</p>

        <div class="contact-wrapper">
            <div class="contact-info">
                <h3>Contact Information</h3>
                <p>We're here to help and answer any question you might have. We look forward to hearing from you.</p>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-map-location-dot"></i></div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Our Location</h4>
                        <span style="color: var(--gray);">123 Business Avenue, Suite 100<br>New York, NY 10001</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Phone Number</h4>
                        <span style="color: var(--gray);">+1 (555) 123-4567<br>Mon-Fri, 9am-6pm EST</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h4 style="margin-bottom: 5px;">Email Address</h4>
                        <span style="color: var(--gray);">hello@nexusbiz.com<br>support@nexusbiz.com</span>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?></div>
                <?php endif; ?>

                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="How can we help?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Type your message here..." required></textarea>
                    </div>

                    <button type="submit" class="btn" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
