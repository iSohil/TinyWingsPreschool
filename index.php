<?php
require_once 'includes/config.php';
$pageTitle       = 'Tiny Wings Preschool | A Home Away From Home – Anand, Gujarat';
$pageDescription = 'Tiny Wings Preschool in Anand offers Playgroup, Nursery, Junior KG and Senior KG programs aligned with NEP 2020. A safe, joyful home away from home for your child.';
require_once 'includes/header.php';
?>

<!-- ─── HERO ──────────────────────────────────────────────────── -->
<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center gy-5">

            <!-- Left Content -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="fas fa-star text-warning"></i>
                    Admissions Open for <?= CURRENT_SESSION ?> &bull; From <?= ADMISSION_START_DATE ?>
                </div>
                <h1 class="hero-title">
                    Where <span class="pink-text">Little Dreams</span><br>
                    Take <span class="blue-text">Flight</span> &amp; Shine!
                </h1>
                <p class="hero-tagline">
                    <i class="fas fa-heart text-pink me-2"></i><?= SITE_TAGLINE ?>
                </p>
                <p class="hero-desc">
                    A safe, nurturing and joyful pre-school in Anand, Gujarat where children learn, grow and develop through play, exploration and care. NEP 2020 aligned curriculum.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="admissions.php" class="btn-primary-tw">
                        <i class="fas fa-graduation-cap"></i> Apply for Admission
                    </a>
                    <a href="about.php" class="btn-secondary-tw">
                        <i class="fas fa-play-circle"></i> Learn More
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <div class="nep-badge">
                        <i class="fas fa-check-circle"></i> Aligned with NEP 2020
                    </div>
                    <div class="nep-badge" style="background:linear-gradient(135deg,#E3F2FD,#BBDEFB);border-color:rgba(21,101,192,0.3);color:var(--tw-blue);">
                        <i class="fas fa-book"></i> Books + Uniform Included
                    </div>
                    <div class="nep-badge" style="background:linear-gradient(135deg,#F3E5F5,#E1BEE7);border-color:rgba(123,31,162,0.3);color:var(--tw-purple);">
                        <i class="fas fa-music"></i> Phonic Class Included
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="150">
                <div class="hero-visual">
                    <div class="hero-visual-card">
                        <div class="hero-visual-icon">🎓</div>
                        <h3>Nurturing Little Hearts,<br>Building Bright Futures</h3>
                        <div class="hero-stat-grid">
                            <div class="hero-stat-item">
                                <div class="stat-num"><span data-count="14" data-suffix="+">14+</span></div>
                                <div class="stat-label">Years of Excellence</div>
                            </div>
                            <div class="hero-stat-item">
                                <div class="stat-num" style="color:var(--tw-blue)"><span data-count="500" data-suffix="+">500+</span></div>
                                <div class="stat-label">Happy Students</div>
                            </div>
                            <div class="hero-stat-item">
                                <div class="stat-num" style="color:var(--tw-purple)"><span data-count="4">4</span></div>
                                <div class="stat-label">Programs</div>
                            </div>
                            <div class="hero-stat-item">
                                <div class="stat-num" style="color:var(--tw-green)">100%</div>
                                <div class="stat-label">Safe Environment</div>
                            </div>
                        </div>
                        <div class="mt-3 text-center">
                            <a href="contact.php" class="btn btn-sm" style="background:var(--tw-bg);border:1.5px solid var(--tw-border);border-radius:20px;font-family:var(--font-heading);font-weight:600;font-size:0.83rem;color:var(--tw-text);">
                                <i class="fas fa-map-marker-alt text-pink me-1"></i>93, Sahil Park, Anand – 388001
                            </a>
                        </div>
                    </div>
                    <div class="hero-bubble top-left" style="color:var(--tw-pink);">
                        🎨 Creative Learning
                    </div>
                    <div class="hero-bubble top-right" style="color:var(--tw-blue);">
                        📚 NEP 2020
                    </div>
                    <div class="hero-bubble bottom-right" style="color:var(--tw-green);">
                        ✅ Safe &amp; Secure
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── STATS BAR ─────────────────────────────────────────────── -->
<section class="stats-bar">
    <div class="container">
        <div class="row text-center gy-4">
            <div class="col-6 col-md-3">
                <div class="stat-box" data-aos="zoom-in">
                    <div class="icon">🏆</div>
                    <div class="num"><span data-count="14" data-suffix="+">14+</span></div>
                    <div class="label">Years of Experience</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon">👶</div>
                    <div class="num"><span data-count="500" data-suffix="+">500+</span></div>
                    <div class="label">Happy Students</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box" data-aos="zoom-in" data-aos-delay="200">
                    <div class="icon">🎓</div>
                    <div class="num"><span data-count="4">4</span></div>
                    <div class="label">Pre-Primary Programs</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box" data-aos="zoom-in" data-aos-delay="300">
                    <div class="icon">❤️</div>
                    <div class="num"><span data-count="100" data-suffix="%">100%</span></div>
                    <div class="label">Safe &amp; Caring</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── ABOUT PREVIEW ─────────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center gy-5">

            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-img-wrap">
                    <!-- Decorative illustration card -->
                    <div style="background:linear-gradient(135deg,#FFF0F8,#E3F2FD);border-radius:20px;padding:3rem;text-align:center;box-shadow:0 8px 40px rgba(0,0,0,0.1);">
                        <div style="font-size:5rem;margin-bottom:1rem;">🦋</div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <div style="background:#fff;border-radius:12px;padding:14px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.07);">
                                <div style="font-size:1.8rem;">📚</div>
                                <div style="font-size:0.78rem;font-weight:600;color:#666;margin-top:4px;">Learn</div>
                            </div>
                            <div style="background:#fff;border-radius:12px;padding:14px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.07);">
                                <div style="font-size:1.8rem;">🎨</div>
                                <div style="font-size:0.78rem;font-weight:600;color:#666;margin-top:4px;">Create</div>
                            </div>
                            <div style="background:#fff;border-radius:12px;padding:14px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.07);">
                                <div style="font-size:1.8rem;">⚽</div>
                                <div style="font-size:0.78rem;font-weight:600;color:#666;margin-top:4px;">Play</div>
                            </div>
                            <div style="background:#fff;border-radius:12px;padding:14px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.07);">
                                <div style="font-size:1.8rem;">🌱</div>
                                <div style="font-size:0.78rem;font-weight:600;color:#666;margin-top:4px;">Grow</div>
                            </div>
                        </div>
                        <div style="margin-top:14px;background:linear-gradient(135deg,var(--tw-pink),var(--tw-purple));color:#fff;border-radius:12px;padding:14px;">
                            <div style="font-size:0.8rem;font-weight:700;font-family:'Poppins',sans-serif;">"Strong Foundations Today,<br>Successful Tomorrows Always"</div>
                        </div>
                    </div>
                    <div class="about-badge-float">
                        <div class="num">14+</div>
                        <div class="text">Years of<br>Excellence</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="section-badge">About Tiny Wings</div>
                <h2 class="section-title">
                    A Nurturing Home for Your<br><span>Little Learner</span>
                </h2>
                <div class="section-divider left"></div>
                <p class="mb-4" style="color:var(--tw-text-light);">
                    Under the visionary guidance of <strong><?= PRINCIPAL_NAME ?></strong>, Tiny Wings Preschool has been providing an exceptional early education experience for children in Anand, Gujarat. We believe that the best investment you can make is in your child's education, because it builds a brighter tomorrow.
                </p>

                <div class="feature-item" data-aos="fade-up" data-aos-delay="50">
                    <div class="feature-icon green"><i class="fas fa-shield-alt"></i></div>
                    <div>
                        <h6>Safe &amp; Nurturing Environment</h6>
                        <p>A home-like space where every child feels loved, valued and inspired every day.</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon blue"><i class="fas fa-puzzle-piece"></i></div>
                    <div>
                        <h6>Play-Based Learning</h6>
                        <p>Learning through play, exploration and discovery aligned with NEP 2020 guidelines.</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="fade-up" data-aos-delay="150">
                    <div class="feature-icon pink"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div>
                        <h6>Trained &amp; Caring Teachers</h6>
                        <p>Dedicated professionals who nurture every child's potential with patience and love.</p>
                    </div>
                </div>
                <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon purple"><i class="fas fa-users"></i></div>
                    <div>
                        <h6>Parent Involvement &amp; Regular Updates</h6>
                        <p>We keep parents closely connected to their child's beautiful journey of growth.</p>
                    </div>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-3">
                    <a href="about.php" class="btn-primary-tw">
                        <i class="fas fa-info-circle"></i> More About Us
                    </a>
                    <a href="tel:<?= CONTACT_PHONE ?>" class="btn-secondary-tw">
                        <i class="fas fa-phone-alt"></i> <?= CONTACT_PHONE_DISPLAY ?>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── PROGRAMS ──────────────────────────────────────────────── -->
<section class="section-pad bg-light-tw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Our Programs</div>
            <h2 class="section-title">Pre-Primary Programs We Offer</h2>
            <div class="section-divider"></div>
            <p style="max-width:580px;margin:0 auto;color:var(--tw-text-light);">
                Each program is carefully designed to nurture age-appropriate skills while making learning a joyful adventure.
            </p>
        </div>
        <div class="row gy-4">

            <!-- Playgroup -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="program-card pink">
                    <div class="program-card-header">
                        <div class="program-icon">🧸</div>
                        <div>
                            <div class="program-title fw-700" style="font-family:var(--font-heading);font-size:1rem;">Playgroup</div>
                            <small style="color:var(--tw-text-light);">2 – 3 Years</small>
                        </div>
                    </div>
                    <div class="program-card-body">
                        <p>A joyful start for tiny tots through sensory play, music, and exploration activities.</p>
                        <div class="program-meta">
                            <span class="meta-chip"><i class="fas fa-child"></i> Ages 2+</span>
                            <span class="meta-chip"><i class="fas fa-play"></i> Play &bull; Learn &bull; Grow</span>
                        </div>
                        <a href="programs.php#playgroup" class="btn-learn btn">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Nursery -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="program-card blue">
                    <div class="program-card-header">
                        <div class="program-icon">📖</div>
                        <div>
                            <div class="program-title fw-700" style="font-family:var(--font-heading);font-size:1rem;">Nursery</div>
                            <small style="color:var(--tw-text-light);">3 – 4 Years</small>
                        </div>
                    </div>
                    <div class="program-card-body">
                        <p>Building curiosity every day through phonics, storytime and structured play learning.</p>
                        <div class="program-meta">
                            <span class="meta-chip"><i class="fas fa-child"></i> Ages 3+</span>
                            <span class="meta-chip"><i class="fas fa-rupee-sign"></i> ₹16,000/yr</span>
                        </div>
                        <a href="programs.php#nursery" class="btn-learn btn">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Jr. KG -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="program-card purple">
                    <div class="program-card-header">
                        <div class="program-icon">🎒</div>
                        <div>
                            <div class="program-title fw-700" style="font-family:var(--font-heading);font-size:1rem;">Junior KG</div>
                            <small style="color:var(--tw-text-light);">4 – 5 Years</small>
                        </div>
                    </div>
                    <div class="program-card-body">
                        <p>Strong foundation for a bright future through concept-based learning and exploration.</p>
                        <div class="program-meta">
                            <span class="meta-chip"><i class="fas fa-child"></i> Ages 4+</span>
                            <span class="meta-chip"><i class="fas fa-rupee-sign"></i> ₹17,000/yr</span>
                        </div>
                        <a href="programs.php#jrkg" class="btn-learn btn">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Sr. KG -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="program-card green">
                    <div class="program-card-header">
                        <div class="program-icon">🎓</div>
                        <div>
                            <div class="program-title fw-700" style="font-family:var(--font-heading);font-size:1rem;">Senior KG</div>
                            <small style="color:var(--tw-text-light);">5 – 6 Years</small>
                        </div>
                    </div>
                    <div class="program-card-body">
                        <p>Preparing today for tomorrow — strong academic readiness, life skills and leadership.</p>
                        <div class="program-meta">
                            <span class="meta-chip"><i class="fas fa-child"></i> Ages 5+</span>
                            <span class="meta-chip"><i class="fas fa-rupee-sign"></i> ₹18,000/yr</span>
                        </div>
                        <a href="programs.php#srkg" class="btn-learn btn">Learn More</a>
                    </div>
                </div>
            </div>

        </div>
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="programs.php" class="btn-primary-tw d-inline-flex">
                <i class="fas fa-th-large"></i> View All Programs
            </a>
        </div>
    </div>
</section>

<!-- ─── WHY CHOOSE US ─────────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Why Choose Us</div>
            <h2 class="section-title">Why Parents <span>Love Us</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row gy-4">
            <?php
            $whys = [
                ['🛡️','#E8F5E9','Safe &amp; Secure Premises','Hygienic, child-proofed and CCTV-monitored environment for complete peace of mind.'],
                ['📚','#E3F2FD','Books &amp; Uniform Included','Annual fee includes books and one pair of school uniform — no hidden costs.'],
                ['🔤','#F3E5F5','Phonic Class Included','Dedicated phonics program to build strong language and reading foundations.'],
                ['🌱','#FFFDE7','Holistic Development','Physical, cognitive, social, emotional and creative development in one place.'],
                ['👩‍🏫','#FBE9E7','Trained Teachers','Qualified, caring and experienced teachers dedicated to each child\'s growth.'],
                ['📱','#E8F5E9','Regular Parent Updates','Stay connected through regular updates on activities, learning and milestones.'],
            ];
            foreach ($whys as $i => [$icon, $bg, $title, $desc]):
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <div class="why-card">
                    <div class="why-icon" style="background:<?= $bg ?>;">
                        <span style="font-size:1.8rem;"><?= $icon ?></span>
                    </div>
                    <h5><?= $title ?></h5>
                    <p><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── DEVELOPMENT AREAS ─────────────────────────────────────── -->
<section class="section-pad bg-light-blue">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Holistic Growth</div>
            <h2 class="section-title">We Nurture Every <span>Little Step</span></h2>
            <div class="section-divider"></div>
            <p style="max-width:560px;margin:0 auto;color:var(--tw-text-light);">
                Our curriculum nurtures 6 key areas of child development for complete, well-rounded growth.
            </p>
        </div>
        <div class="row gy-4">
            <?php
            $devAreas = [
                ['#E91E8C','1','Social Development','We help children build positive relationships, share, take turns and learn to work together.','Group activities, sharing toys, circle time and teamwork games.'],
                ['#1565C0','2','Emotional Development','We support children in understanding their feelings, managing emotions and building self-confidence.','Feelings chart, story discussions, role play and appreciation.'],
                ['#7B1FA2','3','Language &amp; Communication','We encourage children to express themselves clearly and confidently through listening and speaking.','Storytelling, show &amp; tell, rhymes, phonics class and daily conversations.'],
                ['#E65100','4','Cognitive Development','We help children think, explore, solve problems and make sense of the world around them.','Puzzles, sorting activities, counting, shapes, matching and simple experiments.'],
                ['#2E7D32','5','Physical Development','We promote healthy growth by improving gross and fine motor skills through fun activities.','Outdoor play, running, jumping, drawing, cutting and craft activities.'],
                ['#F9A825','6','Creative &amp; Imagination','We inspire creativity, curiosity and imagination through art, music and imaginative play.','Drawing, painting, music, dance, pretend play and craft projects.'],
            ];
            foreach ($devAreas as $i => [$color, $num, $title, $desc, $example]):
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <div class="dev-card" style="border-color:<?= $color ?>;">
                    <div class="dev-num" style="color:<?= $color ?>;"><?= $num ?></div>
                    <h5 style="color:<?= $color ?>;"><?= $title ?></h5>
                    <p><?= $desc ?></p>
                    <div class="dev-example"><strong>Example:</strong> <?= $example ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── ADMISSION CTA ─────────────────────────────────────────── -->
<section class="admission-cta">
    <div class="container position-relative">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7 text-center text-lg-start" data-aos="fade-right">
                <p style="color:rgba(255,255,255,0.7);font-family:'Dancing Script',cursive;font-size:1.2rem;margin-bottom:8px;">
                    — With the Blessings of Almighty —
                </p>
                <h2 class="fw-800 mb-3" style="font-size:clamp(1.6rem,3.5vw,2.5rem);">
                    🎓 Admissions Open for <?= CURRENT_SESSION ?>!
                </h2>
                <p class="mb-1" style="font-size:1.05rem;">
                    Admission forms available from <strong><?= ADMISSION_START_DATE ?></strong>
                </p>
                <p class="opacity-80 mb-0">Office timings: 9:00 AM to 1:00 PM &bull; Forms available at school office</p>
            </div>
            <div class="col-lg-5 text-center text-lg-end" data-aos="fade-left">
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-end gap-3">
                    <a href="admissions.php" class="btn-white-tw">
                        <i class="fas fa-graduation-cap"></i> Apply Now
                    </a>
                    <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>?text=Hello%2C%20I%20would%20like%20to%20enquire%20about%20admissions%20for%20<?= CURRENT_SESSION ?>" target="_blank" class="btn-outline-white">
                        <i class="fab fa-whatsapp"></i> WhatsApp Enquiry
                    </a>
                </div>
                <p class="mt-3 mb-0" style="color:rgba(255,255,255,0.7);font-size:0.88rem;">
                    📞 Call: <a href="tel:<?= CONTACT_PHONE ?>" style="color:#FFD700;font-weight:700;"><?= CONTACT_PHONE_DISPLAY ?></a>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ─── QUICK CONTACT ─────────────────────────────────────────── -->
<section class="section-pad-sm">
    <div class="container">
        <div class="row gy-3 text-center">
            <div class="col-md-4" data-aos="fade-up">
                <div style="padding:24px;border-radius:var(--radius);border:1.5px solid var(--tw-border);transition:var(--transition);" onmouseover="this.style.borderColor='var(--tw-pink)'" onmouseout="this.style.borderColor='var(--tw-border)'">
                    <div style="font-size:2rem;margin-bottom:10px;">📍</div>
                    <h6 style="font-family:var(--font-heading);font-weight:700;">Our Address</h6>
                    <p style="font-size:0.86rem;color:var(--tw-text-light);margin:0;"><?= ADDRESS_LINE1 ?><br><?= ADDRESS_LINE2 ?><br><?= ADDRESS_CITY ?></p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div style="padding:24px;border-radius:var(--radius);border:1.5px solid var(--tw-border);transition:var(--transition);" onmouseover="this.style.borderColor='var(--tw-blue)'" onmouseout="this.style.borderColor='var(--tw-border)'">
                    <div style="font-size:2rem;margin-bottom:10px;">📞</div>
                    <h6 style="font-family:var(--font-heading);font-weight:700;">Call / WhatsApp</h6>
                    <p style="font-size:0.86rem;color:var(--tw-text-light);margin:0;">
                        <a href="tel:<?= CONTACT_PHONE ?>" style="color:var(--tw-blue);font-weight:700;"><?= CONTACT_PHONE_DISPLAY ?></a><br>
                        <a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank" style="color:#25D366;font-weight:600;font-size:0.82rem;"><i class="fab fa-whatsapp me-1"></i>Chat on WhatsApp</a>
                    </p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div style="padding:24px;border-radius:var(--radius);border:1.5px solid var(--tw-border);transition:var(--transition);" onmouseover="this.style.borderColor='var(--tw-purple)'" onmouseout="this.style.borderColor='var(--tw-border)'">
                    <div style="font-size:2rem;margin-bottom:10px;">⏰</div>
                    <h6 style="font-family:var(--font-heading);font-weight:700;">Office Hours</h6>
                    <p style="font-size:0.86rem;color:var(--tw-text-light);margin:0;"><?= OFFICE_HOURS ?><br>
                    <a href="mailto:<?= CONTACT_EMAIL ?>" style="color:var(--tw-purple);"><?= CONTACT_EMAIL ?></a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
