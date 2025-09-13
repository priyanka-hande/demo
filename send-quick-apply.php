<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = "hr@cybromatechtechnology.com";
    $subject = "Quick Apply Application - " . $_POST['jobTitle'];

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $jobTitle = htmlspecialchars($_POST['jobTitle']);

    $message = "New Quick Apply submission:\n\n";
    $message .= "Name: $name\n";
    $message .= "Email: $email\n";
    $message .= "Phone: $phone\n";
    $message .= "Job Title: $jobTitle\n";

    if (!empty($_FILES['resume']['name'])) {
        $file_tmp = $_FILES['resume']['tmp_name'];
        $file_name = $_FILES['resume']['name'];
        $file_type = $_FILES['resume']['type'];
        $content = chunk_split(base64_encode(file_get_contents($file_tmp)));

        $separator = md5(time());
        $eol = "\r\n";

        $headers = "From: $email" . $eol;
        $headers .= "MIME-Version: 1.0" . $eol;
        $headers .= "Content-Type: multipart/mixed; boundary=\"" . $separator . "\"" . $eol;

        $body = "--" . $separator . $eol;
        $body .= "Content-Type: text/plain; charset=\"UTF-8\"" . $eol;
        $body .= "Content-Transfer-Encoding: 7bit" . $eol . $eol;
        $body .= $message . $eol;

        $body .= "--" . $separator . $eol;
        $body .= "Content-Type: $file_type; name=\"" . $file_name . "\"" . $eol;
        $body .= "Content-Transfer-Encoding: base64" . $eol;
        $body .= "Content-Disposition: attachment; filename=\"" . $file_name . "\"" . $eol . $eol;
        $body .= $content . $eol;
        $body .= "--" . $separator . "--";

        echo mail($to, $subject, $body, $headers) ? "Application sent successfully!" : "Failed to send application.";
    } else {
        $headers = "From: $email" . "\r\n";
        echo mail($to, $subject, $message, $headers) ? "Application sent successfully!" : "Failed to send application.";
    }
} else {
    echo "Invalid request.";
}
?>
