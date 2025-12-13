<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public $fromEmail  = 'no-reply@mangroovedemo.store';
    public $fromName   = 'Mangroove Booking System';

    public $protocol   = 'smtp';
    public $SMTPHost   = 'smtp-relay.brevo.com';
    public $SMTPPort   = 587;
    public $SMTPCrypto = 'tls';
    public $SMTPUser   = '98e84d001@smtp-brevo.com'; // Your Brevo SMTP user
    public $SMTPPass   = 'wmZJASKD2C8sHaXI';         // Your Brevo SMTP key
    public $mailType   = 'html';
    public $charset    = 'utf-8';
    public $newline    = "\r\n";
    public $crlf       = "\r\n";
    public $wordWrap   = true;
}
