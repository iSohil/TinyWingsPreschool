<?php
require_once 'includes/config.php';
$pageTitle       = 'Gallery | ' . SITE_NAME;
$pageDescription = 'Photo gallery of Tiny Wings Preschool, Anand. See our classrooms, activities, events and happy children learning, playing and growing together.';
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Gallery</li>
        </ol></nav>
        <h1><i class="fas fa-images me-2" style="color:var(--tw-yellow);"></i>Photo Gallery</h1>
        <p>Joyful Moments, Special Memories &amp; Little Milestones</p>
    </div>
</section>

<!-- ─── Gallery Filter ────────────────────────────────────────── -->
<section class="section-pad-sm" style="background:var(--tw-bg);">
    <div class="container text-center" data-aos="fade-up">
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
            <?php
            $categories = ['All','Classrooms','Activities','Events','Art & Craft','Outdoor Play','Celebrations'];
            foreach ($categories as $i => $cat):
            ?>
            <button class="btn btn-sm gallery-filter-btn <?= $i === 0 ? 'active' : '' ?>" data-filter="<?= strtolower(str_replace([' ','&'],['_','and'],$cat)) ?>" style="border-radius:20px;font-family:var(--font-heading);font-weight:600;font-size:0.82rem;padding:7px 16px;<?= $i === 0 ? 'background:var(--tw-pink);color:#fff;border-color:var(--tw-pink);' : 'background:#fff;border:1.5px solid var(--tw-border);color:var(--tw-text);' ?>">
                <?= $cat ?>
            </button>
            <?php endforeach; ?>
        </div>
        <p style="color:var(--tw-text-light);font-size:0.85rem;margin:0;">Upload your school photos to the <code>assets/images/gallery/</code> folder and update this page.</p>
    </div>
</section>

<!-- ─── Gallery Grid ─────────────────────────────────────────── -->
<section class="section-pad">
    <div class="container">
        <div class="row gy-4" id="galleryGrid">
            <?php
            // Gallery placeholder items — replace with actual image paths once photos are uploaded
            $galleryItems = [
                ['🎨','Art & Craft','art_craft','#FCE4EC','A joyful art session with colors and creativity'],
                ['📚','Story Time','activities','#E3F2FD','Children listening to an exciting story'],
                ['⚽','Outdoor Play','outdoor_play','#E8F5E9','Fun and fitness in the open playground'],
                ['🎉','Annual Day','events','#FFF9C4','Celebrating our Annual Day with colors and joy'],
                ['🧩','Learning Corner','classrooms','#F3E5F5','Our bright and colorful classrooms'],
                ['🌟','Graduation','celebrations','#FBE9E7','Proud moments at our KG Graduation ceremony'],
                ['🎭','Drama & Role Play','activities','#E0F7FA','Building confidence through creative play'],
                ['🖌️','Painting Session','art_craft','#F8BBD0','Little Picassos at work!'],
                ['🏃','Sports Day','outdoor_play','#DCEDC8','Cheers and fun at our Sports Day'],
                ['🎊','Diwali Celebration','celebrations','#FFF8E1','Celebrating Diwali with lights and joy'],
                ['🧪','Science Exploration','activities','#B3E5FC','Curious minds exploring science'],
                ['🎤','Show & Tell','events','#E8EAF6','Building communication skills with Show & Tell'],
            ];
            foreach ($galleryItems as $i => [$icon, $caption, $filter, $bg, $desc]):
            ?>
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-filter="<?= $filter ?>" data-aos="zoom-in" data-aos-delay="<?= ($i % 4) * 60 ?>">
                <div class="gallery-item" style="background:<?= $bg ?>;" title="<?= htmlspecialchars($desc) ?>">
                    <div class="gallery-placeholder">
                        <div style="font-size:3rem;margin-bottom:8px;"><?= $icon ?></div>
                        <p style="font-family:var(--font-heading);font-weight:600;font-size:0.8rem;color:var(--tw-text);"><?= $caption ?></p>
                        <p style="font-size:0.72rem;color:var(--tw-text-light);margin:0;"><?= $desc ?></p>
                        <small style="font-size:0.68rem;color:var(--tw-text-light);margin-top:6px;display:block;">📷 Photo coming soon</small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Upload Instructions for Admin -->
        <div class="text-center mt-5" data-aos="fade-up">
            <div style="background:var(--tw-blue-light);border-radius:var(--radius);padding:20px 28px;display:inline-block;border:1.5px solid rgba(21,101,192,0.2);max-width:680px;">
                <h6 style="font-family:var(--font-heading);font-weight:700;color:var(--tw-blue);margin-bottom:8px;">
                    <i class="fas fa-upload me-2"></i>How to Add Photos
                </h6>
                <p style="font-size:0.86rem;color:var(--tw-text-light);margin:0;">
                    Upload your school photos to <code>assets/images/gallery/</code> folder.<br>
                    Then update the <code>gallery.php</code> file to reference the image paths using the <code>data-src</code> attribute on gallery items.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ─── Social Media CTA ──────────────────────────────────────── -->
<section class="section-pad-sm" style="background:linear-gradient(135deg,#1a1a2e,#2a0a4a);">
    <div class="container text-center">
        <div style="max-width:640px;margin:0 auto;">
            <h3 style="color:#fff;font-family:var(--font-heading);font-weight:800;margin-bottom:8px;" data-aos="fade-up">
                Stay Connected with Tiny Wings!
            </h3>
            <p style="color:rgba(255,255,255,0.7);font-size:0.92rem;margin-bottom:20px;" data-aos="fade-up" data-aos-delay="80">
                Follow us for joyful moments, special memories &amp; little milestones. Regular updates of your child's activities, learning, fun and special moments.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="120">
                <a href="<?= FACEBOOK_URL ?>" target="_blank" class="btn" style="background:#1877F2;color:#fff;border-radius:25px;padding:10px 22px;font-family:var(--font-heading);font-weight:700;">
                    <i class="fab fa-facebook-f me-2"></i>Like on Facebook
                </a>
                <a href="<?= INSTAGRAM_URL ?>" target="_blank" class="btn" style="background:linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);color:#fff;border-radius:25px;padding:10px 22px;font-family:var(--font-heading);font-weight:700;">
                    <i class="fab fa-instagram me-2"></i>Follow on Instagram
                </a>
                <a href="<?= YOUTUBE_URL ?>" target="_blank" class="btn" style="background:#FF0000;color:#fff;border-radius:25px;padding:10px 22px;font-family:var(--font-heading);font-weight:700;">
                    <i class="fab fa-youtube me-2"></i>Subscribe on YouTube
                </a>
            </div>
            <p style="color:rgba(255,255,255,0.5);font-size:0.8rem;margin-top:16px;">
                Facebook: Tiny Wings &bull; Instagram &amp; YouTube: tinywingsanand
            </p>
        </div>
    </div>
</section>

<script>
// Simple filter for gallery
document.querySelectorAll('.gallery-filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.gallery-filter-btn').forEach(b => {
            b.style.background = '#fff'; b.style.color = 'var(--tw-text)';
            b.style.borderColor = 'var(--tw-border)';
        });
        this.style.background = 'var(--tw-pink)';
        this.style.color = '#fff';
        this.style.borderColor = 'var(--tw-pink)';

        const filter = this.dataset.filter;
        document.querySelectorAll('.gallery-col').forEach(col => {
            if (filter === 'all' || col.dataset.filter === filter) {
                col.style.display = '';
            } else {
                col.style.display = 'none';
            }
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
