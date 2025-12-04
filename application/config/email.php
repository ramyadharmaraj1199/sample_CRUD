<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Simple email config - edit with your SMTP provider settings
$config['protocol'] = 'mail'; // or 'smtp'
$config['smtp_host'] = 'smtp.mailgun.org';
$config['smtp_user'] = 'esakki@sandbox8e3121fce33b41118e744e69f9ab020e.mailgun.org';
$config['smtp_pass'] = '';
$config['smtp_port'] = 587;
$config['mailtype'] = 'text';
$config['charset'] = 'utf-8';
$config['newline'] = "\r\n";
