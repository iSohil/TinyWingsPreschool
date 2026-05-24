<?php
require_once 'includes/config.php';
$pageTitle       = 'Contact Us | ' . SITE_NAME;
$pageDescription = 'Contact Tiny Wings Preschool in Anand, Gujarat. Phone: +91 95740 25139, Email: admin@tinywingspreschool.com. 93, Sahil Park, Near Salatiya Railway Crossing, Anand.';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Contact</li>
        </ol></nav>
        <h1><i class="fas fa-envelope me-2" style="color:var(--tw-yellow);"></i>Get In Touch</h1>
        <p>We'd love to hear from you! Reach us by phone, WhatsApp, email or visit us.</p>
    </div>
</section>

<!-- ─── Contact Info + Form ───────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="row gy-5 align-items-start">

            <!-- Left: Contact Info -->
            <div class="col-lg-4" data-aos="fade-right">
                <div class="contact-info-card">
                    <h4 style="color:#fff;margin-bottom:24px;font-size:1.2rem;">
                        <i class="fas fa-headset me-2" style="color:var(--tw-yellow);"></i>Contact Information
                    </h4>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h6>Our Address</h6>
                            <p><?= ADDRESS_LINE1 ?><br><?= ADDRESS_LINE2 ?><br><?= ADDRESS_CITY ?></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h6>Phone / WhatsApp</h6>
                            <a href="tel:<?= CONTACT_PHONE ?>"><?= CONTACT_PHONE_DISPLAY ?></a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h6>Email Address</h6>
                            <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <h6>Office Hours</h6>
                            <p><?= OFFICE_HOURS ?></p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fas fa-user-tie"></i></div>
                        <div>
                            <h6>Principal</h6>
                            <p><?= PRINCIPAL_NAME ?></p>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div style="margin-top:24px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.15);">
                        <p style="color:rgba(255,255,255,0.6);font-size:0.82rem;margin-bottom:12px;">Follow us on social media:</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="<?= FACEBOOK_URL ?>" target="_blank" class="btn btn-sm" style="background:rgba(255,255,255,0.1);color:#fff;border-radius:20px;font-size:0.8rem;">
                                <i class="fab fa-facebook-f me-1"></i>Facebook
                            </a>
                            <a href="<?= INSTAGRAM_URL ?>" target="_blank" class="btn btn-sm" style="background:rgba(255,255,255,0.1);color:#fff;border-radius:20px;font-size:0.8rem;">
                                <i class="fab fa-instagram me-1"></i>Instagram
                            </a>
                            <a href="<?= YOUTUBE_URL ?>" target="_blank" class="btn btn-sm" style="background:rgba(255,255,255,0.1);color:#fff;border-radius:20px;font-size:0.8rem;">
                                <i class="fab fa-youtube me-1"></i>YouTube
                            </a>
                        </div>
                    </div>

                    <!-- WhatsApp CTA -->
                    <div style="margin-top:20px;">
                        <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello%2C%20I%20would%20like%20to%20know%20more%20about%20Tiny%20Wings%20Preschool."
                           target="_blank" class="btn" style="width:100%;background:#25D366;color:#fff;border-radius:25px;font-family:var(--font-heading);font-weight:700;padding:12px;">
                            <i class="fab fa-whatsapp me-2" style="font-size:1.1rem;"></i>Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right: Contact Form -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="contact-form-card">
                    <h4 style="font-family:var(--font-heading);font-weight:700;margin-bottom:6px;">
                        <i class="fas fa-paper-plane text-pink me-2"></i>Send Us a Message
                    </h4>
                    <p style="color:var(--tw-text-light);font-size:0.88rem;margin-bottom:24px;">
                        Have a question about admissions, programs or fees? We'll get back to you within 24 hours.
                    </p>
                    <form id="contactForm" method="POST" action="process_contact.php" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Your Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Your full name" required minlength="2" maxlength="100">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX" required maxlength="15">
                                <div class="invalid-feedback">Please enter a contact number.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="you@example.com" required maxlength="150">
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Subject</label>
                                <select name="subject" class="form-select">
                                    <option value="General Enquiry">General Enquiry</option>
                                    <option value="Admission Enquiry">Admission Enquiry</option>
                                    <option value="Fee Enquiry">Fee Enquiry</option>
                                    <option value="Program Information">Program Information</option>
                                    <option value="Visit Appointment">Visit Appointment</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Your Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Write your message or question here..." required minlength="10" maxlength="1000"></textarea>
                                <div class="invalid-feedback">Please enter a message (minimum 10 characters).</div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="agree" id="agree" required>
                                    <label class="form-check-label" for="agree" style="font-size:0.85rem;">
                                        I consent to Tiny Wings Preschool contacting me via the provided details. <span class="text-danger">*</span>
                                    </label>
                                    <div class="invalid-feedback">You must agree to continue.</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary-tw d-inline-flex">
                                    <i class="fas fa-paper-plane"></i> Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── Map ───────────────────────────────────────────────────── -->
<section class="section-pad-sm bg-light-tw">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <div class="section-badge">Find Us</div>
            <h2 class="section-title">Our <span>Location</span></h2>
            <div class="section-divider"></div>
            <p style="color:var(--tw-text-light);"><?= ADDRESS_LINE1 ?> <?= ADDRESS_LINE2 ?> <?= ADDRESS_CITY ?></p>
        </div>
        <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg);" data-aos="fade-up">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3669.0549762637!2d72.9337449!3d22.5634567!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e4cb11e4f07ff%3A0x5fcca6aeefb02ca5!2sSahil+Park%2C+Anand%2C+Gujarat!5e0!3m2!1sen!2sin!4v1"
                width="100%" height="420" style="border:0;display:block;" allowfullscreen=""
                loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Tiny Wings Preschool Location">
            </iframe>
        </div>
        <div class="text-center mt-3">
            <a href="https://www.google.com/maps/search/93+Sahil+Park+Behind+Masjid-e-zuber+Near+Salatiya+Railway+Crossing+Anand+388001"
               target="_blank" class="btn-secondary-tw d-inline-flex">
                <i class="fas fa-directions"></i> Get Directions on Google Maps
            </a>
        </div>
    </div>
</section>

<!-- ─── Quick Actions ─────────────────────────────────────────── -->
<section class="admission-cta">
    <div class="container text-center">
        <h2 class="fw-800 mb-3">Ready to Give Your Child the Best Start?</h2>
        <p class="opacity-80 mb-4">Admissions are open for <?= CURRENT_SESSION ?>. Don't wait — give your child the gift of a strong foundation!</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="admissions.php" class="btn-white-tw"><i class="fas fa-graduation-cap"></i> Apply Now</a>
            <a href="tel:<?= CONTACT_PHONE ?>" class="btn-outline-white"><i class="fas fa-phone-alt"></i> Call Now</a>
            <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello%2C%20I%20would%20like%20to%20visit%20Tiny%20Wings%20Preschool." target="_blank" class="btn-outline-white"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
