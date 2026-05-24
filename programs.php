<?php
require_once 'includes/config.php';
$pageTitle       = 'Programs | ' . SITE_NAME;
$pageDescription = 'Explore Tiny Wings Preschool programs — Playgroup, Nursery, Junior KG, Senior KG and Balvatika. NEP 2020 aligned pre-primary education in Anand, Gujarat.';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Programs</li>
        </ol></nav>
        <h1><i class="fas fa-graduation-cap me-2" style="color:var(--tw-yellow);"></i>Our Pre-Primary Programs</h1>
        <p>Play &bull; Learn &bull; Grow &bull; Shine — NEP 2020 Aligned Curriculum</p>
    </div>
</section>

<!-- ─── Age Eligibility Table ─────────────────────────────────── -->
<section class="section-pad-sm bg-light-tw">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <div class="section-badge">Admission 2026-27</div>
            <h2 class="section-title">Age <span>Eligibility</span> Chart</h2>
            <div class="section-divider"></div>
            <p style="color:var(--tw-text-light);">Admission forms available from <strong><?= ADMISSION_START_DATE ?></strong></p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <?php
                $ageRows = [
                    ['🧩','var(--tw-pink)','Playgroup','02/06/2023 to 01/06/2024'],
                    ['🐻','var(--tw-blue)','Nursery','02/06/2022 to 01/06/2023'],
                    ['🔤','var(--tw-purple)','Junior K.G','02/06/2021 to 01/06/2022'],
                    ['📚','var(--tw-green)','Senior K.G / Balvatika','02/06/2020 to 01/06/2021'],
                ];
                foreach ($ageRows as [$icon, $color, $class, $dob]):
                ?>
                <div class="age-row" style="border-color:<?= $color ?>;" data-aos="fade-right" data-aos-delay="50">
                    <span style="font-size:1.6rem;"><?= $icon ?></span>
                    <div style="flex:1;">
                        <div style="font-family:var(--font-heading);font-weight:700;font-size:0.95rem;color:<?= $color ?>;"><?= $class ?></div>
                        <div style="font-size:0.82rem;color:var(--tw-text-light);">Date of Birth Eligibility</div>
                    </div>
                    <div style="font-family:var(--font-heading);font-weight:600;font-size:0.88rem;color:var(--tw-blue);"><?= $dob ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ─── Programs Detail ───────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Program Details</div>
            <h2 class="section-title">Explore Each <span>Program</span></h2>
            <div class="section-divider"></div>
        </div>

        <?php
        $programs = [
            [
                'id'      => 'playgroup',
                'icon'    => '🧸',
                'color'   => 'var(--tw-pink)',
                'bg'      => 'var(--tw-pink-light)',
                'title'   => 'Playgroup',
                'age'     => '2 – 3 Years',
                'dob'     => 'From 02/06/2023 to 01/06/2024',
                'tagline' => 'A Joyful Start for Tiny Tots',
                'desc'    => 'Playgroup is a gentle, nurturing introduction to the world of learning for children aged 2-3 years. Through sensory play, music, movement and creative activities, children begin to develop their social skills, language and emotional confidence in a warm, safe environment.',
                'skills'  => ['Sensory exploration & play','Basic social interaction & sharing','Introductory language & communication','Music, movement & rhymes','Hands-on art & craft activities','Building independence & confidence'],
                'motto'   => 'Play • Learn • Grow',
            ],
            [
                'id'      => 'nursery',
                'icon'    => '📖',
                'color'   => 'var(--tw-blue)',
                'bg'      => 'var(--tw-blue-light)',
                'title'   => 'Nursery',
                'age'     => '3 – 4 Years',
                'dob'     => 'From 02/06/2022 to 01/06/2023',
                'tagline' => 'Building Curiosity Every Day',
                'fee'     => '₹16,000 per year',
                'desc'    => 'Nursery builds on a child\'s natural curiosity, introducing structured learning through phonics, storytelling, number concepts and creative expression. Children develop the foundational skills that will support their academic journey ahead.',
                'skills'  => ['Phonics & early reading readiness','Number concepts & pre-math skills','Storytelling & vocabulary building','Arts, crafts and creativity','Social skills & circle time','Fine & gross motor development'],
                'motto'   => 'Explore • Discover • Succeed',
            ],
            [
                'id'      => 'jrkg',
                'icon'    => '🎒',
                'color'   => 'var(--tw-purple)',
                'bg'      => 'var(--tw-purple-light)',
                'title'   => 'Junior KG',
                'age'     => '4 – 5 Years',
                'dob'     => 'From 02/06/2021 to 01/06/2022',
                'tagline' => 'Strong Foundation for a Bright Future',
                'fee'     => '₹17,000 per year',
                'desc'    => 'Junior KG deepens children\'s academic foundation with concept-based learning in language and mathematics, phonic skills, and project-based activities that encourage curiosity, creativity and independent thinking.',
                'skills'  => ['Advanced phonics & early reading','Writing readiness & pencil grip','Mathematical concepts & problem-solving','Science exploration & experiments','Creative writing & storytelling','Concept clarity through play & explore'],
                'motto'   => 'Learn • Think • Achieve',
            ],
            [
                'id'      => 'srkg',
                'icon'    => '🎓',
                'color'   => 'var(--tw-green)',
                'bg'      => '#E8F5E9',
                'title'   => 'Senior KG',
                'age'     => '5 – 6 Years',
                'dob'     => 'From 02/06/2020 to 01/06/2021',
                'tagline' => 'Preparing Today for Tomorrow',
                'fee'     => '₹18,000 per year',
                'desc'    => 'Senior KG prepares children for the transition to primary school with strong academic readiness, advanced literacy and numeracy, critical thinking, and the confidence and social skills to thrive in a school environment.',
                'skills'  => ['Strong reading & comprehension skills','Advanced writing & creative expression','Mathematics & logical reasoning','Science concepts & experiments','Life skills & leadership activities','Social & emotional intelligence'],
                'motto'   => 'Believe • Achieve • Inspire',
            ],
            [
                'id'      => 'balvatika',
                'icon'    => '🌟',
                'color'   => '#E65100',
                'bg'      => '#FBE9E7',
                'title'   => 'Balvatika (Sr. KG)',
                'age'     => '5 – 6 Years',
                'dob'     => 'From 02/06/2020 to 01/06/2021',
                'tagline' => 'NEP 2020 — Foundational Stage',
                'desc'    => 'Balvatika is the NEP 2020 designated foundational stage for 5-6 year olds, bridging early childhood education with formal schooling. It provides a joyful, activity-based learning environment that builds school readiness while preserving the joy of childhood.',
                'skills'  => ['NEP 2020 aligned foundational curriculum','Bilingual language development','Foundational numeracy skills','Cultural values & civic responsibility','Critical thinking & creativity','School transition readiness'],
                'motto'   => 'Shaping Today\'s Little Minds',
            ],
        ];
        foreach ($programs as $i => $prog):
        $isEven = $i % 2 === 0;
        ?>

        <!-- Program: <?= $prog['title'] ?> -->
        <div id="<?= $prog['id'] ?>" class="mb-5 scroll-mt" style="scroll-margin-top:80px;">
            <div class="row align-items-center gy-4 <?= $isEven ? '' : 'flex-row-reverse' ?>">
                <div class="col-lg-5" data-aos="<?= $isEven ? 'fade-right' : 'fade-left' ?>">
                    <div style="background:linear-gradient(135deg,<?= $prog['bg'] ?>,#fff);border-radius:20px;padding:2.5rem;text-align:center;box-shadow:var(--shadow);">
                        <div style="font-size:4.5rem;margin-bottom:12px;"><?= $prog['icon'] ?></div>
                        <h3 style="color:<?= $prog['color'] ?>;font-family:var(--font-heading);font-weight:800;"><?= $prog['title'] ?></h3>
                        <p style="font-family:var(--font-script);font-size:1.2rem;color:<?= $prog['color'] ?>;margin-bottom:16px;"><?= $prog['tagline'] ?></p>
                        <div style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-bottom:16px;">
                            <span class="meta-chip"><i class="fas fa-child"></i> <?= $prog['age'] ?></span>
                            <?php if (!empty($prog['fee'])): ?>
                            <span class="meta-chip" style="color:var(--tw-green);border-color:rgba(46,125,50,0.3);background:#E8F5E9;"><i class="fas fa-rupee-sign"></i> <?= $prog['fee'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div style="background:#fff;border-radius:10px;padding:12px;font-size:0.82rem;color:var(--tw-text-light);border:1px solid var(--tw-border);">
                            <i class="fas fa-calendar-alt me-1" style="color:<?= $prog['color'] ?>;"></i>
                            <strong>DOB Eligibility:</strong> <?= $prog['dob'] ?>
                        </div>
                        <div style="margin-top:16px;">
                            <a href="admissions.php" class="btn-primary-tw d-inline-flex" style="background:linear-gradient(135deg,<?= $prog['color'] ?>,#888);justify-content:center;">
                                <i class="fas fa-graduation-cap"></i> Enquire Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="<?= $isEven ? 'fade-left' : 'fade-right' ?>">
                    <div class="section-badge" style="background:<?= $prog['bg'] ?>;color:<?= $prog['color'] ?>;border-color:transparent;"><?= $prog['title'] ?> Program</div>
                    <h3 style="font-family:var(--font-heading);font-weight:800;color:<?= $prog['color'] ?>;margin-bottom:12px;"><?= $prog['tagline'] ?></h3>
                    <p style="color:var(--tw-text-light);margin-bottom:20px;"><?= $prog['desc'] ?></p>
                    <h6 style="font-family:var(--font-heading);font-weight:700;margin-bottom:12px;color:var(--tw-dark);">Key Learning Areas:</h6>
                    <div class="row gy-2">
                        <?php foreach ($prog['skills'] as $skill): ?>
                        <div class="col-md-6">
                            <div style="display:flex;align-items:center;gap:8px;font-size:0.88rem;color:var(--tw-text);">
                                <i class="fas fa-check-circle" style="color:<?= $prog['color'] ?>;flex-shrink:0;font-size:0.85rem;"></i><?= $skill ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top:20px;background:<?= $prog['bg'] ?>;border-radius:var(--radius);padding:14px 18px;display:inline-block;">
                        <span style="font-family:var(--font-heading);font-weight:700;color:<?= $prog['color'] ?>;"><?= $prog['motto'] ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php if ($i < count($programs) - 1): ?>
        <hr style="border-color:var(--tw-border);margin:20px 0 40px;">
        <?php endif; endforeach; ?>

    </div>
</section>

<!-- ─── Curriculum Highlights ────────────────────────────────── -->
<section class="section-pad bg-light-tw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Curriculum Features</div>
            <h2 class="section-title">What's <span>Included</span> in All Programs</h2>
            <div class="section-divider"></div>
        </div>
        <div class="row gy-4 justify-content-center">
            <?php
            $included = [
                ['📚','Books Included','All required textbooks and workbooks are included in the annual fee.','var(--tw-blue)','var(--tw-blue-light)'],
                ['👕','Uniform Included','One pair of school uniform T-shirt is included in the fee.','var(--tw-purple)','var(--tw-purple-light)'],
                ['🔤','Phonic Class','Dedicated phonics sessions for strong language and reading foundations.','var(--tw-pink)','var(--tw-pink-light)'],
                ['🛡️','Safe Environment','CCTV monitored, child-proofed and hygienic premises.','var(--tw-green)','#E8F5E9'],
                ['📱','Regular Updates','Parents receive regular updates about their child\'s activities and progress.','var(--tw-orange)','#FBE9E7'],
                ['🚌','Transport (Separate)','Transportation available at separate charges (if available in your area).','#607D8B','#ECEFF1'],
            ];
            foreach ($included as $i => [$icon, $title, $desc, $color, $bg]):
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $i * 70 ?>">
                <div class="why-card">
                    <div class="why-icon" style="background:<?= $bg ?>;">
                        <span style="font-size:1.8rem;"><?= $icon ?></span>
                    </div>
                    <h5 style="color:<?= $color ?>;"><?= $title ?></h5>
                    <p><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="fees.php" class="btn-primary-tw d-inline-flex me-3">
                <i class="fas fa-rupee-sign"></i> View Fee Structure
            </a>
            <a href="admissions.php" class="btn-secondary-tw d-inline-flex">
                <i class="fas fa-graduation-cap"></i> Apply for Admission
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
