<?php
/**
 * Simple SMTP Class - Works without PHPMailer
 * This class provides basic SMTP functionality for sending emails via Gmail
 */
class SimpleSMTP
{
    private $host;
    private $port;
    private $secure;
    private $username;
    private $password;
    private $socket = null;
    private $timeout = 30;

    public function __construct($host, $port, $secure, $username, $password)
    {
        $this->host = $host;
        $this->port = $port;
        $this->secure = $secure;
        $this->username = $username;
        $this->password = $password;
    }

    /**
     * Connect to SMTP server
     */
    private function connect()
    {
        $host = $this->host;
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);

        if ($this->secure === 'ssl') {
            $host = 'ssl://' . $host;
            $this->socket = @stream_socket_client($host . ':' . $this->port, $errno, $errstr, $this->timeout, STREAM_CLIENT_CONNECT, $context);
        } else {
            $this->socket = @stream_socket_client($host . ':' . $this->port, $errno, $errstr, $this->timeout, STREAM_CLIENT_CONNECT, $context);
        }

        if (!$this->socket) {
            throw new Exception("Failed to connect to SMTP server: $errstr ($errno)");
        }

        // Set timeout
        stream_set_timeout($this->socket, $this->timeout);

        // Read server greeting
        $this->getResponse();

        return true;
    }

    /**
     * Authenticate with SMTP server
     */
    private function authenticate()
    {
        $this->sendCommand('AUTH LOGIN');
        $this->sendCommand(base64_encode($this->username));
        $response = $this->sendCommand(base64_encode($this->password));

        if (strpos($response, '235') === false) {
            throw new Exception("SMTP authentication failed: $response");
        }

        return true;
    }

    /**
     * Send email
     */
    public function send($from_email, $from_name, $to_email, $to_name, $subject, $message)
    {
        try {
            $this->connect();

            // Send EHLO first (required before STARTTLS)
            $this->sendCommand('EHLO ' . $this->host);

            // Start TLS if needed (must be after EHLO)
            if ($this->secure === 'tls') {
                $response = $this->sendCommand('STARTTLS');
                if (strpos($response, '220') === false) {
                    throw new Exception("STARTTLS failed: $response");
                }
                if (!stream_socket_enable_crypto($this->socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new Exception("Failed to enable TLS encryption");
                }
                // Send EHLO again after TLS (required)
                $this->sendCommand('EHLO ' . $this->host);
            }

            $this->authenticate();

            // Set sender
            $this->sendCommand("MAIL FROM: <$from_email>");

            // Set recipient
            $this->sendCommand("RCPT TO: <$to_email>");

            // Send data
            $this->sendCommand('DATA');

            // Email headers and body
            $email_data = "From: $from_name <$from_email>\r\n";
            $email_data .= "To: $to_name <$to_email>\r\n";
            $email_data .= "Subject: $subject\r\n";
            $email_data .= "MIME-Version: 1.0\r\n";
            $email_data .= "Content-Type: text/html; charset=UTF-8\r\n";
            $email_data .= "\r\n";
            $email_data .= $message;
            $email_data .= "\r\n.\r\n";

            fwrite($this->socket, $email_data);
            $response = $this->getResponse();

            if (strpos($response, '250') === false) {
                throw new Exception("Failed to send email: $response");
            }

            $this->sendCommand('QUIT');
            $this->disconnect();

            return ['success' => true, 'message' => 'Email sent successfully'];
        } catch (Exception $e) {
            if ($this->socket) {
                $this->disconnect();
            }
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send command to SMTP server
     */
    private function sendCommand($command)
    {
        fwrite($this->socket, $command . "\r\n");
        return $this->getResponse();
    }

    /**
     * Get response from SMTP server
     */
    private function getResponse()
    {
        $response = '';
        while ($str = fgets($this->socket, 515)) {
            $response .= $str;
            if (substr($str, 3, 1) == ' ') {
                break;
            }
        }
        return $response;
    }

    /**
     * Disconnect from SMTP server
     */
    private function disconnect()
    {
        if ($this->socket) {
            fclose($this->socket);
            $this->socket = null;
        }
    }
}
