<?php
if (defined('DISHA_ENQUIRY_RENDERED')) return;
define('DISHA_ENQUIRY_RENDERED', true);
$dishaContext = (string)($dishaEnquiryContext ?? 'Website enquiry');
$dishaPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
$dishaEscape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
?>
<form action="/lead-submit" method="post" class="disha-enquiry-form">
    <input type="hidden" name="source" value="<?= $dishaEscape($dishaContext) ?>">
    <input type="hidden" name="course" value="<?= $dishaEscape($dishaEnquiryCourse ?? '') ?>">
    <input type="hidden" name="page_url" value="<?= $dishaEscape($dishaPath) ?>">
    <div><label for="disha-enquiry-name">Name *</label><input id="disha-enquiry-name" class="je-form-control" type="text" name="name" autocomplete="name" maxlength="150" required></div>
    <div><label for="disha-enquiry-email">Email</label><input id="disha-enquiry-email" class="je-form-control" type="email" name="email" autocomplete="email" maxlength="180"></div>
    <div><label for="disha-enquiry-phone">Phone Number *</label><input id="disha-enquiry-phone" class="je-form-control" type="tel" name="phone" autocomplete="tel" inputmode="tel" maxlength="40" required></div>
    <div><label for="disha-enquiry-message">Message</label><textarea id="disha-enquiry-message" class="je-form-control" name="message" rows="4" maxlength="1000" placeholder="Tell us what you want to learn"></textarea></div>
    <div aria-hidden="true" style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden"><label for="disha-enquiry-website">Website</label><input id="disha-enquiry-website" name="website" tabindex="-1" autocomplete="off"></div>
    <button class="je-submit-btn" type="submit">Send Enquiry</button>
    <p style="font-size:13px;margin:10px 0;color:#475569">We use your details to respond to your enquiry.</p>
</form>
<style>
.disha-enquiry-form label{display:block;font-size:15px;font-weight:600;color:#172b48;margin:8px 0 4px}.disha-enquiry-form input:not([type=hidden]),.disha-enquiry-form textarea{width:100%;box-sizing:border-box;min-height:46px;border:1px solid #9ca3af;background:#fff;color:#172b48;padding:10px;font-size:16px}.disha-enquiry-form textarea{min-height:100px;resize:vertical}.disha-enquiry-form input:focus,.disha-enquiry-form textarea:focus{outline:2px solid #236ba2;outline-offset:2px}.disha-enquiry-form button{width:100%;min-height:46px;margin-top:12px}
</style>
