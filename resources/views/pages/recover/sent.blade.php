<h3>Hi {{ $mailData['name'] }},</h3>
<p>We received a request to reset the password for your <strong>Bid n' Buy</strong> account.</p>
<p>Click the link below to reset it:</p>
<a href="{{ $mailData['reset_link'] }}">Reset My Password</a>
<p>If you did not request this, please ignore this email.</p>
<br>
<h5>The Bid n' Buy Team</h5>