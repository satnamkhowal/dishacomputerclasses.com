<?php require_once __DIR__ . '/batch-calendar/embed.php'; ?>
<?php require_once __DIR__ . '/includes/business.php'; ?>
<?php
$dishaRoute = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
$dishaRoute = preg_replace('/[.](?:php|html)$/i', '', $dishaRoute);
if (!defined('DISHA_ENQUIRY_RENDERED') && http_response_code() !== 404 && !preg_match('~^(?:admin|api|install|xpanel|xall)(?:/|$)~i', $dishaRoute) && !in_array($dishaRoute, ['lead-submit','login','register','cart','checkout','privacy-policy','terms','error','install-expert'], true)):
?>
<section class="je-section" id="enquiry"><div class="container"><div class="row justify-content-center"><div class="col-lg-7"><div class="je-sidebar-card"><h2>Request Course &amp; Career Guidance</h2><p>Tell us your learning goals and our team will respond.</p><?php $dishaEnquiryContext = 'Website enquiry'; $dishaEnquiryCourse = ''; require __DIR__ . '/includes/student-enquiry.php'; ?></div></div></div></div></section>
<?php endif; ?>
<?php $rm27Path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
<?php if (preg_match('~(?:course|/courses/)~i', $rm27Path)): ?>
<section aria-label="2027 course roadmap" style="background:#fff8f3;padding:26px 14px;border-block:1px solid #f3e4d7"><div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap">
<div><strong style="font-size:20px">Follow your 2027 course roadmap</strong><p style="margin:4px 0">Foundations → applied skills → real project → interview readiness.</p></div>
<a href="career-roadmaps-2027" style="border-radius:8px;padding:11px 16px;background:#172b48;color:white;font-weight:700">Explore Roadmaps 2027</a>
</div></section>
<?php endif; ?>
<!-- =========================================================
     Disha Computer Classes Footer
========================================================== -->
<footer id="rs-footer" class="rs-footer home9-style main-home home14-style je-rich-footer">

    <div class="je-footer-cta">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-8">
                    <span class="je-footer-kicker">Build Skills. Build Projects. Build Your Career.</span>
                    <h3>Looking for the right IT course in Jaipur?</h3>
                    <p>Explore practical training, internships, live projects and career-focused programs at Disha Computer Classes.</p>
                </div>
                <div class="col-lg-4 col-md-4 text-md-right mt-3 mt-md-0">
                    <a href="enquiry" class="je-footer-cta-btn">Enquire Now</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-top">
        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-md-6 col-sm-12 footer-widget md-mb-50">
                    <div class="footer-logo mb-25">
                        <a href="index" aria-label="Disha Computer Classes Home">
                            <img src="assets/images/logos/disha-computer-classes-logo.png" alt="Disha Computer Classes - IT Training Institute in Jaipur">
                        </a>
                    </div>
                    <div class="textwidget pr-20">
                        <p>
                            Disha Computer Classes is a Software Development Training Institute, IT Training Institute, Computer Training Institute and Software Training Institute in Jaipur. Explore Internship &amp; Industrial Training, plus separate College Admission Guidance and Education Counselling.
                        </p>
                    </div>
                    <div class="je-footer-badges">
                        <span>Established 1996</span>
                        <span>Mansarovar, Jaipur</span>
                    </div>
                    <ul class="footer_social">
                        <li><a href="https://www.facebook.com/DishaComputerClassesTrainings/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><span><i class="fa fa-facebook"></i></span></a></li>
                        <li><a href="https://x.com/Jaipur_Engineer" target="_blank" rel="noopener noreferrer" aria-label="X"><span><i class="fa fa-twitter"></i></span></a></li>
                        <li><a href="https://www.linkedin.com/company/dishacomputerclasses" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><span><i class="fa fa-linkedin"></i></span></a></li>
                        <li><a href="https://www.instagram.com/dishacomputerclassestrainings/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><span><i class="fa fa-instagram"></i></span></a></li>
                        <li><a href="https://www.youtube.com/@DishaComputerClasses" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><span><i class="fa fa-youtube-play"></i></span></a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 footer-widget md-mb-50">
                    <h3 class="widget-title">Contact Disha Computer Classes</h3>
                    <ul class="address-widget">
                        <li>
                            <i class="flaticon-location"></i>
                            <div class="desc"><a href="<?php echo je_business_text('maps'); ?>"><?php echo je_business_text('address'); ?></a></div>
                        </li>
                        <li>
                            <i class="flaticon-call"></i>
                            <div class="desc"><a href="mailto:<?php echo je_business_text('email'); ?>"><?php echo je_business_text('email'); ?></a></div>
                        </li>
                        <li>
                            <i class="flaticon-email"></i>
                            <div class="desc"><a href="mailto:<?php echo je_business_text('email'); ?>"><?php echo je_business_text('email'); ?></a></div>
                        </li>
                        <li>
                            <i class="fa fa-paper-plane"></i>
                            <div class="desc"><a href="enquiry">Send Course Enquiry</a></div>
                        </li>
                    </ul>
                    <a href="contact-us" class="je-footer-inline-link">View Contact Page <i class="fa fa-angle-right"></i></a>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 footer-widget sm-mb-50">
                    <h3 class="widget-title">Popular Courses</h3>
                    <ul class="site-map je-footer-links">
                        <li><a href="career-roadmaps-2027">Career Roadmaps 2027</a></li>
                        <li><a href="full-stack-development-course-jaipur">Full Stack Development</a></li>
                        <li><a href="java-full-stack-course-jaipur">Java Full Stack</a></li>
                        <li><a href="python-full-stack-course-jaipur">Python Full Stack</a></li>
                        <li><a href="data-science-course-jaipur">Data Science</a></li>
                        <li><a href="artificial-intelligence-course-jaipur">Artificial Intelligence</a></li>
                        <li><a href="cyber-security-course-jaipur">Cyber Security</a></li>
                        <li><a href="cloud-computing-course-jaipur">Cloud Computing</a></li>
                        <li><a href="digital-marketing-course-jaipur">Digital Marketing</a></li>
                    </ul>
                    <a href="courses" class="je-footer-inline-link">View All Courses <i class="fa fa-angle-right"></i></a>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 footer-widget">
                    <h3 class="widget-title">Quick Links</h3>
                    <div class="row">
                        <div class="col-6">
                            <ul class="site-map je-footer-links">
                                <li><a href="about-us">About Us</a></li>
                                <li><a href="college-admission-guidance-jaipur">College Admission Guidance</a></li>
                                <li><a href="our-trainers">Our Trainers</a></li>
                                <li><a href="internship-programs-jaipur">Internships</a></li>
                                <li><a href="placements">Placements</a></li>
                                <li><a href="placement-partners">Placement Partners</a></li>
                                <li><a href="testimonials">Testimonials</a></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="site-map je-footer-links">
                                <li><a href="blog">Blog</a></li>
                                <li><a href="career-guides">Career Guides</a></li>
                                <li><a href="industry-profiles/">Industry Profiles</a></li>
                                <li><a href="interview-questions">Interview Questions</a></li>
                                <li><a href="free-tutorials">Free Tutorials</a></li>
                                <li><a href="events">Events</a></li>
                                <li><a href="faqs">FAQs</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="je-footer-actions">
                        <a href="branches">Branches</a>
                        <a href="support">Support</a>
                    </div>
                </div>

            </div>

            <div class="je-footer-directory">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <h4>Development</h4>
                        <a href="programming-language-courses-jaipur">Programming Courses</a>
                        <a href="mern-stack-course-jaipur">MERN Stack</a>
                        <a href="react-js-course-jaipur">React.js</a>
                        <a href="node-js-course-jaipur">Node.js</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4>Data &amp; AI</h4>
                        <a href="data-analytics-course-jaipur">Data Analytics</a>
                        <a href="machine-learning-course-jaipur">Machine Learning</a>
                        <a href="generative-ai-course-jaipur">Generative AI</a>
                        <a href="power-bi-course-jaipur">Power BI</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4>Cloud &amp; Security</h4>
                        <a href="aws-course-jaipur">AWS</a>
                        <a href="devops-course-jaipur">DevOps</a>
                        <a href="ethical-hacking-course-jaipur">Ethical Hacking</a>
                        <a href="network-security-course-jaipur">Network Security</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4>Career Programs</h4>
                        <a href="diploma-programs-jaipur">Diploma Programs</a>
                        <a href="industrial-training-jaipur">Industrial Training</a>
                        <a href="live-project-training-jaipur">Live Projects</a>
                        <a href="placement-assistance">Placement Assistance</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="row y-middle">
                <div class="col-lg-6 md-mb-20">
                    <div class="copyright">
                        <p>&copy; <?php echo date('Y'); ?> Disha Computer Classes. All Rights Reserved.</p>
                    </div>
                </div>
                <div class="col-lg-6 text-right md-text-left">
                    <ul class="copy-right-menu">
                        <li><a href="about-us">About</a></li>
                        <li><a href="courses">Courses</a></li>
                        <li><a href="internship-programs-jaipur">Internships</a></li>
                        <li><a href="placements">Placements</a></li>
                        <li><a href="blog">Blog</a></li>
                        <li><a href="contact-us">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
<nav aria-label="Student portal" style="padding:18px;text-align:center;background:#101831"><a style="color:white" href="/student-profiles/">Student profiles</a> &nbsp; <a style="color:white" href="/student-profiles/login/">Student login ↗</a></nav></footer>

<!-- Floating contact shortcuts -->
<style>
.je-floating-contact{position:fixed;left:16px;bottom:calc(20px + env(safe-area-inset-bottom, 0px));z-index:990;display:flex;flex-direction:column;gap:12px}
.je-floating-contact a{display:flex;align-items:center;justify-content:center;width:52px;height:52px;border-radius:50%;color:#fff;text-decoration:none;font-size:25px;box-shadow:0 4px 14px rgba(0,0,0,.22);transition:transform .2s ease,box-shadow .2s ease}
.je-floating-contact .je-contact-call{background:#172b48}
.je-floating-contact .je-contact-whatsapp{background:#12834b}
.je-floating-contact a:hover,.je-floating-contact a:focus{color:#fff;transform:translateY(-3px);box-shadow:0 6px 18px rgba(0,0,0,.28)}
.je-floating-contact a:focus-visible{outline:3px solid #f59e0b;outline-offset:3px}
@media(max-width:767px){.je-floating-contact{left:10px;bottom:calc(16px + env(safe-area-inset-bottom, 0px));gap:10px}.je-floating-contact a{width:46px;height:46px;font-size:23px}}
@media(prefers-reduced-motion:reduce){.je-floating-contact a{transition:none}.je-floating-contact a:hover,.je-floating-contact a:focus{transform:none}}
</style>
<nav class="je-floating-contact" aria-label="Quick contact">
</nav>

<div id="scrollUp" class="orange-color"><i class="fa fa-angle-up"></i></div>

<div aria-hidden="true" class="modal fade search-modal" role="dialog" tabindex="-1">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="flaticon-cross"></span></button>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="search-block clearfix">
                <form action="courses" method="get" role="search">
                    <div class="form-group">
                        <input class="form-control" name="q" placeholder="Search courses..." type="search" aria-label="Search Disha Computer Classes courses">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/modernizr-2.8.3.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/rsmenu-main.js"></script>
<script src="assets/js/jquery.nav.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/isotope.pkgd.min.js"></script>
<script src="assets/js/imagesloaded.pkgd.min.js"></script>
<script src="assets/js/wow.min.js"></script>
<script src="assets/js/skill.bars.jquery.js"></script>
<script src="assets/js/jquery.counterup.min.js"></script>
<script src="assets/js/waypoints.min.js"></script>
<script src="assets/js/jquery.mb.YTPlayer.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/tilt.jquery.min.js"></script>
<script src="assets/js/plugins.js"></script>
<script src="assets/js/contact.form.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/site-navigation-accessibility.js"></script>
