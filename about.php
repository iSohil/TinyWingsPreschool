<?php
require_once 'includes/config.php';
$pageTitle       = 'About Us | ' . SITE_NAME;
$pageDescription = 'Learn about Tiny Wings Preschool in Anand, Gujarat — our vision, mission, teaching philosophy, principal\'s message and our holistic approach to early childhood education.';
require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active">About Us</li>
            </ol>
        </nav>
        <h1><i class="fas fa-school me-2" style="color:var(--tw-yellow);"></i>About Tiny Wings Preschool</h1>
        <p>Nurturing Little Hearts, Building Bright Futures in Anand, Gujarat since <?= ESTABLISHED_YEAR ?></p>
    </div>
</section>

<!-- ─── INTRO ──────────────────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-badge">Our Story</div>
                <h2 class="section-title">A Dream to Nurture<br><span>Every Little Mind</span></h2>
                <div class="section-divider left"></div>
                <p>Tiny Wings Preschool was founded with a single, powerful vision — to create a place where every child feels safe, loved, and inspired to learn. Under the guidance of <strong><?= PRINCIPAL_NAME ?></strong>, we have built a school that truly feels like a second home for children.</p>
                <p>Located in the heart of Anand, Gujarat, we serve families who believe in the power of quality early education. Our school is aligned with the <strong>National Education Policy (NEP) 2020</strong>, ensuring that our curriculum prepares children not just academically, but holistically — for life.</p>
                <p class="mb-4">We believe that <em>"The best investment you can make is in your child's education, because it builds a brighter tomorrow."</em></p>
                <div class="d-flex flex-wrap gap-2">
                    <div class="nep-badge"><i class="fas fa-check-circle"></i> NEP 2020 Aligned</div>
                    <div class="nep-badge" style="background:linear-gradient(135deg,#E3F2FD,#BBDEFB);border-color:rgba(21,101,192,0.3);color:var(--tw-blue);"><i class="fas fa-star"></i> Est. <?= ESTABLISHED_YEAR ?></div>
                    <div class="nep-badge" style="background:linear-gradient(135deg,#F3E5F5,#E1BEE7);border-color:rgba(123,31,162,0.3);color:var(--tw-purple);"><i class="fas fa-heart"></i> Safe &amp; Caring</div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div style="background:linear-gradient(135deg,#FFF0F8,#E3F2FD);border-radius:20px;padding:2.5rem;">
                    <div class="row gy-3">
                        <?php
                        $highlights = [
                            ['🏠','Home-Like Atmosphere','Children feel comfortable and secure in our warm environment.'],
                            ['🎯','Goal-Oriented Learning','Structured curriculum with clear milestones for each age group.'],
                            ['🤝','Parent Partnership','We involve parents as key partners in their child\'s education.'],
                            ['🏆','Proven Track Record','14+ years of nurturing thousands of happy, confident learners.'],
                        ];
                        foreach ($highlights as [$icon, $title, $desc]):
                        ?>
                        <div class="col-6">
                            <div style="background:#fff;border-radius:12px;padding:18px;box-shadow:0 2px 12px rgba(0,0,0,0.07);height:100%;">
                                <div style="font-size:1.8rem;margin-bottom:8px;"><?= $icon ?></div>
                                <div style="font-family:var(--font-heading);font-size:0.88rem;font-weight:700;margin-bottom:4px;"><?= $title ?></div>
                                <div style="font-size:0.78rem;color:var(--tw-text-light);"><?= $desc ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── VISION & MISSION ──────────────────────────────────────── -->
<section class="section-pad bg-light-tw">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Our Foundation</div>
            <h2 class="section-title">Vision &amp; <span>Mission</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row gy-4 align-items-stretch">
            <div class="col-md-6" data-aos="fade-right">
                <div class="vision-card">
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
                        <div style="width:52px;height:52px;background:var(--tw-pink-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">👁️</div>
                        <h4 style="margin:0;color:var(--tw-pink-dark);">Our Vision</h4>
                    </div>
                    <p style="color:var(--tw-text-light);font-size:0.95rem;line-height:1.8;">To be the most trusted and cherished preschool in Anand — a place where every child discovers joy in learning, builds confidence, and grows into a capable, compassionate individual ready to shine in the world.</p>
                    <blockquote style="border-left:4px solid var(--tw-pink);padding-left:16px;margin-top:16px;color:var(--tw-pink-dark);font-style:italic;font-size:0.9rem;">
                        "Where little dreams take flight and bright futures begin!"
                    </blockquote>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <div class="mission-card">
                    <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;">
                        <div style="width:52px;height:52px;background:var(--tw-blue-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;">🎯</div>
                        <h4 style="margin:0;color:var(--tw-blue-dark);">Our Mission</h4>
                    </div>
                    <ul style="padding-left:0;list-style:none;margin:0;">
                        <?php $missions = [
                            'Provide a safe, loving and stimulating environment for holistic child development.',
                            'Implement NEP 2020 aligned curriculum focusing on play-based learning.',
                            'Build strong foundational literacy and numeracy in early years.',
                            'Nurture creativity, curiosity and critical thinking in every child.',
                            'Build strong partnerships with families for consistent support.',
                            'Develop values of respect, empathy and responsibility from an early age.',
                        ]; foreach ($missions as $m): ?>
                        <li style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;font-size:0.88rem;color:var(--tw-text-light);">
                            <i class="fas fa-check-circle text-blue mt-1" style="flex-shrink:0;"></i><?= $m ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── PRINCIPAL'S MESSAGE ───────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">Leadership</div>
            <h2 class="section-title">Principal's <span>Message</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="principal-card">
                    <div class="principal-header">
                        <div class="principal-avatar">👩‍🏫</div>
                        <div>
                            <h5 style="color:#fff;margin:0;font-size:1.1rem;"><?= PRINCIPAL_NAME ?></h5>
                            <small style="color:rgba(255,255,255,0.7);">Founder &amp; Principal, <?= SITE_NAME ?></small>
                        </div>
                    </div>
                    <div class="principal-body">
                        <p style="font-size:1rem;color:var(--tw-text-light);line-height:1.85;">Dear Parents and Guardians,</p>
                        <p style="font-size:0.95rem;color:var(--tw-text-light);line-height:1.85;">
                            Welcome to <strong>Tiny Wings Preschool</strong> — a place we have built with love, dedication and a deep belief in the potential of every child. Our school is more than just a place of learning; it is a home away from home where children feel safe, happy and inspired every single day.
                        </p>
                        <p style="font-size:0.95rem;color:var(--tw-text-light);line-height:1.85;">
                            At Tiny Wings, we understand that the early years of a child's life are the most formative. What children experience, learn and feel in these years shapes who they become. This is why we have built a curriculum that nurtures not just the mind, but the heart — focusing on social, emotional, cognitive, physical and creative development simultaneously.
                        </p>
                        <p style="font-size:0.95rem;color:var(--tw-text-light);line-height:1.85;">
                            Our teaching approach is guided by <strong>NEP 2020</strong>, emphasizing play-based learning, foundational literacy and life skills. We welcome you to visit our school and experience firsthand the warmth and care that defines Tiny Wings.
                        </p>
                        <blockquote style="border-left:4px solid var(--tw-pink);padding-left:16px;color:var(--tw-pink-dark);font-style:italic;font-weight:600;margin:18px 0;">
                            "Every child, every dream, every day — we are here to nurture them all."
                        </blockquote>
                        <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--tw-border);">
                            <p style="margin:0;font-family:var(--font-heading);font-weight:700;color:var(--tw-dark);"><?= PRINCIPAL_NAME ?></p>
                            <p style="margin:0;font-size:0.85rem;color:var(--tw-text-light);">Founder &amp; Principal</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─── CORE VALUES ───────────────────────────────────────────── -->
<section class="section-pad bg-light-blue">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-badge">What Drives Us</div>
            <h2 class="section-title">Our <span>Core Values</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row gy-4 justify-content-center">
            <?php
            $values = [
                ['❤️','var(--tw-pink)','var(--tw-pink-light)','Nurturing Love','Every child deserves unconditional love and support in their learning journey.'],
                ['📚','var(--tw-blue)','var(--tw-blue-light)','Joyful Learning','Learning should be fun, engaging and something children look forward to each day.'],
                ['🌱','var(--tw-green)','#E8F5E9','Holistic Growth','We develop every dimension of a child — mind, body, emotions and social skills.'],
                ['🛡️','var(--tw-orange)','#FBE9E7','Safe Environment','Physical safety and emotional security are non-negotiable priorities at our school.'],
                ['🏆','var(--tw-purple)','var(--tw-purple-light)','Excellence','We hold ourselves to the highest standards in teaching and care.'],
            ];
            foreach ($values as $i => [$icon, $color, $bg, $title, $desc]):
            ?>
            <div class="col-lg col-md-4 col-6" data-aos="zoom-in" data-aos-delay="<?= $i * 80 ?>">
                <div style="text-align:center;padding:24px 16px;background:#fff;border-radius:var(--radius);box-shadow:var(--shadow-sm);border-bottom:3px solid <?= $color ?>;transition:var(--transition);" onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='var(--shadow)'" onmouseout="this.style.transform='';this.style.boxShadow='var(--shadow-sm)'">
                    <div style="width:60px;height:60px;background:<?= $bg ?>;border-radius:50%;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;font-size:1.6rem;"><?= $icon ?></div>
                    <h6 style="font-family:var(--font-heading);font-weight:700;color:<?= $color ?>;font-size:0.9rem;margin-bottom:6px;"><?= $title ?></h6>
                    <p style="font-size:0.78rem;color:var(--tw-text-light);margin:0;line-height:1.6;"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ─── NEP 2020 SECTION ──────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="section-badge" style="background:linear-gradient(135deg,#E8F5E9,#DCEDC8);border-color:rgba(46,125,50,0.3);color:var(--tw-green);">
                    <i class="fas fa-check-circle"></i> NEP 2020 Aligned
                </div>
                <h2 class="section-title">Aligned with the<br><span>National Education Policy 2020</span></h2>
                <div class="section-divider left" style="background:linear-gradient(90deg,var(--tw-green),var(--tw-blue));"></div>
                <p style="color:var(--tw-text-light);">Our curriculum is thoughtfully designed to align with India's transformative National Education Policy 2020, ensuring your child receives the best possible foundation for lifelong learning.</p>
                <div class="row gy-3 mt-2">
                    <?php $neps = [
                        ['🧠','Holistic Development','Physical, cognitive, emotional, social &amp; ethical growth.'],
                        ['🎮','Play-Based Learning','Learning through play, exploration and discovery.'],
                        ['📖','Foundational Literacy','Strong foundation in language and numeracy.'],
                        ['💡','Critical Thinking','Encouraging curiosity, creativity and problem-solving.'],
                        ['🤲','Values &amp; Well-being','Building respect, empathy and a positive mindset.'],
                    ]; foreach ($neps as [$icon, $t, $d]): ?>
                    <div class="col-12">
                        <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--tw-bg);border-radius:var(--radius);border-left:4px solid var(--tw-green);">
                            <span style="font-size:1.4rem;"><?= $icon ?></span>
                            <div>
                                <div style="font-family:var(--font-heading);font-weight:700;font-size:0.9rem;color:var(--tw-green);"><?= $t ?></div>
                                <div style="font-size:0.8rem;color:var(--tw-text-light);"><?= $d ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div style="background:linear-gradient(135deg,#E8F5E9,#E3F2FD);border-radius:20px;padding:2.5rem;text-align:center;">
                    <div style="font-size:4rem;margin-bottom:1rem;">🎓</div>
                    <h4 style="color:var(--tw-dark);font-family:var(--font-heading);">Smart Start, Bright Future</h4>
                    <p style="color:var(--tw-text-light);font-size:0.9rem;margin-bottom:1.5rem;">Quality Education at an Affordable Fee</p>
                    <div style="background:#fff;border-radius:var(--radius);padding:20px;box-shadow:var(--shadow-sm);">
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                            <?php $features = ['📚 Books Included','👕 Uniform Included','🔤 Phonic Class','🛡️ Safe Premises','👩‍👧 Parent Updates','🚌 Transport (sep.)']; foreach ($features as $f): ?>
                            <div style="background:var(--tw-bg);border-radius:8px;padding:10px;font-size:0.8rem;font-weight:600;display:flex;align-items:center;gap:6px;"><?= $f ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="admissions.php" class="btn-primary-tw d-inline-flex">
                            <i class="fas fa-graduation-cap"></i> Apply for Admission
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
