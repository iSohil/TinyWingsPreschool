<?php
require_once 'includes/config.php';
$pageTitle       = 'Fee Structure | ' . SITE_NAME;
$pageDescription = 'Tiny Wings Preschool fee structure for Academic Year 2025-26. Nursery ₹16,000, Junior KG ₹17,000, Senior KG ₹18,000. Payable in 4 installments. Books & uniform included.';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Fee Structure</li>
        </ol></nav>
        <h1><i class="fas fa-rupee-sign me-2" style="color:var(--tw-yellow);"></i>Fee Structure</h1>
        <p>Academic Year 2025-26 &bull; Transparent, Affordable &amp; Quality Education</p>
    </div>
</section>

<!-- ─── Fee Tagline ───────────────────────────────────────────── -->
<section class="section-pad-sm" style="background:linear-gradient(135deg,#FFF0F8,#F0F7FF);">
    <div class="container text-center" data-aos="fade-up">
        <div style="max-width:680px;margin:0 auto;padding:28px;background:#fff;border-radius:var(--radius-lg);box-shadow:var(--shadow);border:1px solid var(--tw-border);">
            <div style="font-size:2rem;margin-bottom:10px;">💬</div>
            <h4 style="color:var(--tw-pink);font-family:var(--font-script);font-size:1.6rem;margin-bottom:8px;">
                "Smart Start, Bright Future –<br>Quality Education at an Affordable Fee."
            </h4>
            <p style="color:var(--tw-text-light);margin:0;font-size:0.92rem;">
                All fees include books and one pair of school uniform. Payable in convenient installments.
            </p>
        </div>
    </div>
</section>

<!-- ─── Fee Table ─────────────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Academic Year 2025-26</div>
            <h2 class="section-title">Fee <span>Structure</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-11" data-aos="fade-up">
                <div class="fee-table-wrap">
                    <table class="table fee-table mb-0">
                        <thead>
                            <tr>
                                <th style="width:20%;">Class</th>
                                <th style="width:15%;">Annual Fees</th>
                                <th colspan="4" class="text-center">Pay in 4 Installments</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                                <th style="background:#1a2a4a;color:var(--tw-yellow);">1st Installment</th>
                                <th style="background:#1a2a4a;color:#A5D6A7;">2nd Installment</th>
                                <th style="background:#1a2a4a;color:#80DEEA;">3rd Installment</th>
                                <th style="background:#1a2a4a;color:#F48FB1;">4th Installment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $fees = [
                                ['🐻','var(--tw-pink)','Nursery','₹16,000/-','₹4,000/-','At the time of admission','₹4,000/-','On or before 30th Sep 2025','₹4,000/-','On or before 31st Dec 2025','₹4,000/-','On or before 28th Feb 2026'],
                                ['🦒','var(--tw-blue)','Jr. KG','₹17,000/-','₹4,250/-','At the time of admission','₹4,250/-','On or before 30th Sep 2025','₹4,250/-','On or before 31st Dec 2025','₹4,250/-','On or before 28th Feb 2026'],
                                ['🐘','var(--tw-green)','Sr. KG','₹18,000/-','₹4,500/-','At the time of admission','₹4,500/-','On or before 30th Sep 2025','₹4,500/-','On or before 31st Dec 2025','₹4,500/-','On or before 28th Feb 2026'],
                            ];
                            foreach ($fees as [$icon, $color, $class, $annual, $i1, $d1, $i2, $d2, $i3, $d3, $i4, $d4]):
                            ?>
                            <tr>
                                <td>
                                    <div class="fee-class-badge">
                                        <span style="font-size:1.5rem;"><?= $icon ?></span>
                                        <span style="font-family:var(--font-heading);font-weight:700;color:<?= $color ?>;"><?= $class ?></span>
                                    </div>
                                </td>
                                <td><span class="fee-amount"><?= $annual ?></span></td>
                                <td>
                                    <div style="font-family:var(--font-heading);font-weight:700;color:var(--tw-yellow);"><?= $i1 ?></div>
                                    <small style="color:var(--tw-text-light);"><?= $d1 ?></small>
                                </td>
                                <td>
                                    <div style="font-family:var(--font-heading);font-weight:700;color:var(--tw-green);"><?= $i2 ?></div>
                                    <small style="color:var(--tw-text-light);"><?= $d2 ?></small>
                                </td>
                                <td>
                                    <div style="font-family:var(--font-heading);font-weight:700;color:var(--tw-blue);"><?= $i3 ?></div>
                                    <small style="color:var(--tw-text-light);"><?= $d3 ?></small>
                                </td>
                                <td>
                                    <div style="font-family:var(--font-heading);font-weight:700;color:var(--tw-pink);"><?= $i4 ?></div>
                                    <small style="color:var(--tw-text-light);"><?= $d4 ?></small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- What's included note -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-11">
                <div style="background:linear-gradient(135deg,#E8F5E9,#DCEDC8);border-radius:var(--radius);padding:16px 24px;border-left:4px solid var(--tw-green);" data-aos="fade-up">
                    <strong style="color:var(--tw-green);font-family:var(--font-heading);">
                        <i class="fas fa-check-double me-2"></i>Fees Include Books and School Uniform.
                    </strong>
                    <span style="color:var(--tw-text-light);font-size:0.9rem;"> Fees can be paid in 4 installments (if applicable). Transportation charges are separate (if available).</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Cards per Class ───────────────────────────────────────── -->
<section class="section-pad bg-light-tw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Benefits per Program</div>
            <h2 class="section-title">What You Get with <span>Each Program</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row gy-4 justify-content-center">

            <?php
            $classCards = [
                ['🐻','var(--tw-pink)','var(--tw-pink-light)','Nursery (3+ Years)','₹16,000',['Joyful Learning with Strong Foundations','Phonic Class Included','All Round Growth & Development','Books & One Pair of Uniform']],
                ['🦒','var(--tw-blue)','var(--tw-blue-light)','Junior KG (4+ Years)','₹17,000',['Concept Clarity Through Play & Explore','Phonic Class Included','Confidence, Creativity & Curiosity','Books & One Pair of Uniform']],
                ['🐘','var(--tw-green)','#E8F5E9','Senior KG (5+ Years)','₹18,000',['Strong Academic Readiness','Phonic Class Included','Life Skills & Leadership Building','Books & One Pair of Uniform']],
            ];
            foreach ($classCards as $i => [$icon, $color, $bg, $class, $fee, $benefits]):
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div style="background:#fff;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow);height:100%;">
                    <div style="background:<?= $bg ?>;padding:24px;text-align:center;border-bottom:3px solid <?= $color ?>;">
                        <div style="font-size:3rem;margin-bottom:8px;"><?= $icon ?></div>
                        <h5 style="font-family:var(--font-heading);font-weight:800;color:<?= $color ?>;margin-bottom:4px;"><?= $class ?></h5>
                        <div style="font-family:var(--font-heading);font-size:1.8rem;font-weight:800;color:var(--tw-dark);"><?= $fee ?></div>
                        <small style="color:var(--tw-text-light);">Per Academic Year</small>
                    </div>
                    <div style="padding:20px;">
                        <p style="font-family:var(--font-heading);font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:var(--tw-text-light);margin-bottom:12px;">YOUR CHILD'S ADVANTAGE</p>
                        <?php foreach ($benefits as $b): ?>
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;font-size:0.88rem;">
                            <i class="fas fa-check-circle" style="color:<?= $color ?>;flex-shrink:0;"></i>
                            <span><?= $b ?></span>
                        </div>
                        <?php endforeach; ?>
                        <div style="margin-top:18px;">
                            <a href="admissions.php" class="btn" style="width:100%;background:<?= $color ?>;color:#fff;border-radius:25px;font-family:var(--font-heading);font-weight:700;padding:10px;">
                                <i class="fas fa-graduation-cap me-2"></i>Enquire Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- ─── Fee Notes ─────────────────────────────────────────────── -->
<section class="section-pad-sm">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div style="background:#fff;border-radius:var(--radius-lg);padding:32px;box-shadow:var(--shadow);border:1px solid var(--tw-border);">
                    <h5 style="font-family:var(--font-heading);font-weight:700;color:var(--tw-dark);margin-bottom:20px;">
                        <i class="fas fa-info-circle text-blue me-2"></i>Important Fee Notes
                    </h5>
                    <div class="row gy-3">
                        <?php
                        $notes = [
                            ['📚','Fees include books and school uniform (one pair of T-shirts).'],
                            ['💳','Fees can be paid in 4 convenient installments as per the schedule above.'],
                            ['🚌','Transportation charges are separate and applicable based on availability.'],
                            ['📅','Installment due dates must be adhered to as per the fee schedule.'],
                            ['📞','For any queries about fees, contact us at ' . CONTACT_PHONE_DISPLAY . '.'],
                            ['✉️','You may also email us at ' . CONTACT_EMAIL . ' for fee-related inquiries.'],
                        ];
                        foreach ($notes as [$icon, $note]):
                        ?>
                        <div class="col-md-6">
                            <div style="display:flex;align-items:flex-start;gap:10px;font-size:0.88rem;color:var(--tw-text);">
                                <span style="font-size:1.2rem;flex-shrink:0;"><?= $icon ?></span>
                                <span><?= $note ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--tw-border);text-align:center;">
                        <p style="color:var(--tw-text-light);font-size:0.88rem;margin-bottom:16px;">For admissions and enquiries, contact:</p>
                        <div class="d-flex flex-wrap justify-content-center gap-3">
                            <a href="tel:<?= CONTACT_PHONE ?>" class="btn-primary-tw d-inline-flex">
                                <i class="fas fa-phone-alt"></i> <?= CONTACT_PHONE_DISPLAY ?>
                            </a>
                            <a href="admissions.php" class="btn-secondary-tw d-inline-flex">
                                <i class="fas fa-graduation-cap"></i> Apply for Admission
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
