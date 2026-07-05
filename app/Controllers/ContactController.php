<?php

namespace App\Controllers;

use App\Core\Controller;

class ContactController extends Controller
{
    public function index()
    {
        $this->renderView('contact/index', []);
    }

    public function send()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                die("All fields are required!");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                die("Invalid email format!");
            }

            // Save to database
            $db = new \App\Core\Database();
            $conn = $db->connect();

            $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
            $stmt = $conn->prepare($sql);
            $result = $stmt->execute([
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => $message
            ]);

            if ($result) {
                // Also send an email (if mail server configured)
                $to = "admin@example.com";
                $headers = "From: " . $email . "\r\n";
                $headers .= "Reply-To: " . $email . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

                $emailBody = "<h3>Contact Form Message</h3>";
                $emailBody .= "<p><strong>Name:</strong> {$name}</p>";
                $emailBody .= "<p><strong>Email:</strong> {$email}</p>";
                $emailBody .= "<p><strong>Subject:</strong> {$subject}</p>";
                $emailBody .= "<p><strong>Message:</strong><br>" . nl2br($message) . "</p>";

                @mail($to, "Contact Form: " . $subject, $emailBody, $headers);

                $_SESSION['success_message'] = "Your message has been sent. We'll get back to you soon!";
                header('Location: ' . BASE_URL . '/contact/index');
                exit();
            } else {
                echo "Error sending message.";
            }
        } else {
            die("Method not allowed.");
        }
    }
}

