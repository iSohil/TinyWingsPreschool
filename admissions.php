<?php
require_once 'includes/config.php';
$pageTitle       = 'Admissions | ' . SITE_NAME;
$pageDescription = 'Apply for admission to Tiny Wings Preschool for session ' . CURRENT_SESSION . '. Online admission enquiry form for Playgroup, Nursery, Junior KG and Senior KG in Anand, Gujarat.';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Admissions</li>
        </ol></nav>
        <h1><i class="fas fa-graduation-cap me-2" style="color:var(--tw-yellow);"></i>Admissions <?= CURRENT_SESSION ?></h1>
        <p>Admission forms available from <strong><?= ADMISSION_START_DATE ?></strong> &bull; Office hours: 9:00 AM to 1:00 PM</p>
    </div>
</section>

<!-- ─── Admission Highlights ─────────────────────────────────── -->
<section class="section-pad-sm" style="background:linear-gradient(135deg,#FFF0F8,#F0F7FF);">
    <div class="container">
        <div class="row gy-3 text-center">
            <?php
            $admHigh = [
                ['📅','var(--tw-pink)','Admissions Open','Forms from ' . ADMISSION_START_DATE],
                ['⏰','var(--tw-blue)','Office Timings','9:00 AM to 1:00 PM, Mon–Sat'],
                ['📞','var(--tw-purple)','Call / WhatsApp',CONTACT_PHONE_DISPLAY],
                ['✉️','var(--tw-green)','Email Us',CONTACT_EMAIL],
            ];
            foreach ($admHigh as [$icon, $color, $t, $v]):
            ?>
            <div class="col-md-3 col-6" data-aos="zoom-in">
                <div style="padding:20px;background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);border-bottom:3px solid <?= $color ?>;">
                    <div style="font-size:1.8rem;margin-bottom:8px;"><?= $icon ?></div>
                    <div style="font-family:var(--font-heading);font-weight:700;font-size:0.88rem;color:<?= $color ?>;margin-bottom:4px;"><?= $t ?></div>
                    <div style="font-size:0.82rem;color:var(--tw-text-light);"><?= $v ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── Age Eligibility ───────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Age Criteria</div>
            <h2 class="section-title">Age <span>Eligibility</span> for <?= CURRENT_SESSION ?></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div style="background:#fff;border-radius:var(--radius-lg);box-shadow:var(--shadow);overflow:hidden;">
                    <div style="background:linear-gradient(135deg,var(--tw-dark),#2a0a4a);padding:16px 24px;display:flex;align-items:center;justify-content:space-between;">
                        <span style="color:#fff;font-family:var(--font-heading);font-weight:700;font-size:0.9rem;">CLASS</span>
                        <span style="color:var(--tw-yellow);font-family:var(--font-heading);font-weight:700;font-size:0.9rem;">APPLICANT'S DATE OF BIRTH</span>
                    </div>
                    <?php
                    $ageData = [
                        ['🧩','var(--tw-pink)','Playgroup','02/06/2023 to 01/06/2024'],
                        ['🐻','var(--tw-blue)','Nursery','02/06/2022 to 01/06/2023'],
                        ['🔤','var(--tw-purple)','Junior K.G','02/06/2021 to 01/06/2022'],
                        ['📚','var(--tw-green)','Senior K.G / Balvatika','02/06/2020 to 01/06/2021'],
                    ];
                    foreach ($ageData as [$icon, $color, $class, $dob]):
                    ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 24px;border-bottom:1px solid var(--tw-border);gap:12px;transition:var(--transition);" onmouseover="this.style.background='var(--tw-bg)'" onmouseout="this.style.background=''">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:1.5rem;"><?= $icon ?></span>
                            <span style="font-family:var(--font-heading);font-weight:700;color:<?= $color ?>;"><?= $class ?></span>
                        </div>
                        <span style="font-family:var(--font-heading);font-weight:600;color:var(--tw-blue);font-size:0.88rem;"><?= $dob ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Admission Process ─────────────────────────────────────── -->
<section class="section-pad bg-light-tw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Simple Process</div>
            <h2 class="section-title">Admission <span>Process</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row gy-4">
                    <?php
                    $steps = [
                        ['01','var(--tw-pink)','var(--tw-pink-light)','Enquire','Contact us via phone, WhatsApp or by filling the enquiry form below. Our team will respond promptly.','fas fa-phone-alt'],
                        ['02','var(--tw-blue)','var(--tw-blue-light)','Visit School','Visit Tiny Wings Preschool at 93, Sahil Park, Anand between 9 AM–1 PM to collect the admission form.','fas fa-school'],
                        ['03','var(--tw-purple)','var(--tw-purple-light)','Submit Form','Fill the admission form completely and submit it with the required documents to the school office.','fas fa-file-alt'],
                        ['04','var(--tw-green)','#E8F5E9','Confirmation','Upon approval, pay the first installment of the fee and confirm your child\'s enrollment for ' . CURRENT_SESSION . '.','fas fa-check-circle'],
                    ];
                    foreach ($steps as $i => [$num, $color, $bg, $title, $desc, $fa]):
                    ?>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                        <div style="display:flex;align-items:flex-start;gap:14px;padding:22px;background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);border-left:4px solid <?= $color ?>;height:100%;">
                            <div style="width:48px;height:48px;background:<?= $bg ?>;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <span style="font-family:var(--font-heading);font-weight:800;color:<?= $color ?>;font-size:1rem;"><?= $num ?></span>
                            </div>
                            <div>
                                <h6 style="font-family:var(--font-heading);font-weight:700;color:<?= $color ?>;margin-bottom:6px;"><?= $title ?></h6>
                                <p style="font-size:0.86rem;color:var(--tw-text-light);margin:0;"><?= $desc ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Documents Checklist ───────────────────────────────────── -->
<section id="checklist" class="section-pad" style="scroll-margin-top:80px;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Documents Required</div>
            <h2 class="section-title">Documents <span>Checklist</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div style="background:#fff;border-radius:var(--radius-lg);padding:32px;box-shadow:var(--shadow);border:1px solid var(--tw-border);">
                    <ul class="doc-checklist">
                        <?php
                        $docs = [
                            'Birth Certificate of the Child',
                            'Aadhaar Card (Child)',
                            'Passport Size Photos of Child (2)',
                            'Parents\' ID Proof (Aadhaar / PAN)',
                            'Address Proof',
                            'Medical Records (if any)',
                            'Previous School Records (if any)',
                            'Transfer Certificate (if applicable)',
                            'Passport Size Photo of Father (4:5)',
                            'Passport Size Photo of Mother (4:5)',
                        ];
                        foreach ($docs as $doc):
                        ?>
                        <li>
                            <i class="fas fa-file-alt"></i>
                            <?= $doc ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <div style="margin-top:16px;padding:14px;background:var(--tw-blue-light);border-radius:var(--radius);border-left:4px solid var(--tw-blue);">
                        <small style="color:var(--tw-blue);font-weight:600;"><i class="fas fa-info-circle me-1"></i>Please bring originals along with self-attested photocopies of all documents.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Admission Enquiry Form ────────────────────────────────── -->
<section class="section-pad bg-light-tw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Online Enquiry</div>
            <h2 class="section-title">Submit <span>Admission Enquiry</span></h2>
            <div class="section-divider"></div>
            <p style="color:var(--tw-text-light);max-width:560px;margin:0 auto;">
                Fill the form below and our admissions team will contact you within 24 hours.
            </p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="admission-form-card">
                    <div class="admission-form-header">
                        <h4><i class="fas fa-graduation-cap me-2"></i>Admission Enquiry Form — <?= CURRENT_SESSION ?></h4>
                        <p class="mb-0 mt-1" style="opacity:0.8;font-size:0.85rem;">
                            <i class="fas fa-info-circle me-1"></i>Fields marked with <span style="color:#FFD700;">*</span> are required.
                        </p>
                    </div>
                    <div class="admission-form-body">
                        <form id="admissionEnquiryForm" method="POST" action="process_admission.php" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                            <!-- Child's Details -->
                            <div class="form-section-title">1. Child's Details</div>
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="form-label">Child's Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="child_name" class="form-control" placeholder="Enter child's full name" required minlength="2" maxlength="100">
                                    <div class="invalid-feedback">Please enter the child's name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="child_dob" class="form-control" required>
                                    <div class="invalid-feedback">Please select the date of birth.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">-- Select --</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                    <div class="invalid-feedback">Please select gender.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Blood Group</label>
                                    <select name="blood_group" class="form-select">
                                        <option value="">-- Select --</option>
                                        <?php foreach (['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
                                        <option value="<?= $bg ?>"><?= $bg ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Class Applying For <span class="text-danger">*</span></label>
                                    <select name="class_applying" class="form-select" required>
                                        <option value="">-- Select --</option>
                                        <option value="Playgroup">Playgroup</option>
                                        <option value="Nursery">Nursery</option>
                                        <option value="Junior KG">Junior KG</option>
                                        <option value="Senior KG">Senior KG</option>
                                        <option value="Balvatika">Balvatika</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a class.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Any Medical Condition / Allergy</label>
                                    <input type="text" name="medical_condition" class="form-control" placeholder="E.g. Asthma, peanut allergy (Leave blank if none)" maxlength="300">
                                </div>
                            </div>

                            <!-- Parent's Details -->
                            <div class="form-section-title mt-4">2. Parent / Guardian Details</div>
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="form-label">Father's Name <span class="text-danger">*</span></label>
                                    <input type="text" name="father_name" class="form-control" placeholder="Father's full name" required maxlength="100">
                                    <div class="invalid-feedback">Please enter father's name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mother's Name</label>
                                    <input type="text" name="mother_name" class="form-control" placeholder="Mother's full name" maxlength="100">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="contact_phone" class="form-control" placeholder="+91 XXXXX XXXXX" required maxlength="15">
                                    <div class="invalid-feedback">Please enter a valid contact number.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="contact_email" class="form-control" placeholder="parent@example.com" required maxlength="150">
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">WhatsApp Number</label>
                                    <input type="tel" name="whatsapp" class="form-control" placeholder="(if different from above)" maxlength="15">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Occupation (Father)</label>
                                    <input type="text" name="father_occupation" class="form-control" placeholder="Occupation" maxlength="100">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Home Address <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="Full residential address" required maxlength="400"></textarea>
                                    <div class="invalid-feedback">Please enter your address.</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" value="Anand" maxlength="80">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Pincode</label>
                                    <input type="text" name="pincode" class="form-control" placeholder="388001" maxlength="10">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Aadhar Card No. (Child)</label>
                                    <input type="text" name="aadhar" class="form-control" placeholder="XXXX XXXX XXXX" maxlength="20">
                                </div>
                            </div>

                            <!-- Additional Info -->
                            <div class="form-section-title mt-4">3. Additional Information</div>
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="form-label">Previous School (if any)</label>
                                    <input type="text" name="prev_school" class="form-control" placeholder="Previous school name" maxlength="200">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">How did you hear about us?</label>
                                    <select name="source" class="form-select">
                                        <option value="">-- Select --</option>
                                        <option value="Facebook">Facebook</option>
                                        <option value="Instagram">Instagram</option>
                                        <option value="Friends/Family">Friends / Family</option>
                                        <option value="Pamphlet">Pamphlet / Poster</option>
                                        <option value="Walk-in">Walk-in / Visit</option>
                                        <option value="Google">Google Search</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message / Questions (Optional)</label>
                                    <textarea name="message" class="form-control" rows="3" placeholder="Any questions or additional information you'd like to share..." maxlength="600"></textarea>
                                </div>
                            </div>

                            <!-- Declaration -->
                            <div class="form-section-title mt-4">4. Declaration</div>
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="declaration" id="declaration" required>
                                    <label class="form-check-label" for="declaration" style="font-size:0.88rem;">
                                        I/We hereby declare that the above information provided is true and correct to the best of my/our knowledge. I/We understand that the school authorities reserve the right to accept or reject the application without assigning any reason. <span class="text-danger">*</span>
                                    </label>
                                    <div class="invalid-feedback">You must agree before submitting.</div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn-primary-tw d-inline-flex" style="font-size:1.05rem;padding:14px 40px;">
                                    <i class="fas fa-paper-plane"></i> Submit Admission Enquiry
                                </button>
                                <p style="margin-top:12px;font-size:0.82rem;color:var(--tw-text-light);">
                                    <i class="fas fa-lock me-1"></i>Your information is secure and will not be shared with third parties.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
