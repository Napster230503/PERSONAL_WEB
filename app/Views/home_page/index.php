<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Overview<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section class="profile-hero" aria-labelledby="intro-title">
    <div class="hero-copy">
        <p class="hero-welcome"><span aria-hidden="true"></span> Welcome to my portfolio</p>
        <h1 id="intro-title">Hello, I’m <span>Fahmi Alamsyah.</span></h1>
        <p class="hero-role">Software Engineer &amp; Oracle ERP Specialist.</p>
        <p class="hero-description">Building efficient enterprise systems and modern web applications.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="<?= esc(base_url('projects'), 'attr') ?>">
                View Projects <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
            <?php if ($resume !== null) : ?>
                <a class="btn btn-surface" href="<?= esc(base_url($resume), 'attr') ?>" download>
                    <i class="bi bi-download" aria-hidden="true"></i> Download Resume
                </a>
            <?php else : ?>
                <button type="button" class="btn btn-surface resume-unavailable" disabled aria-describedby="resume-status">
                    <i class="bi bi-download" aria-hidden="true"></i> Download Resume
                </button>
            <?php endif ?>
        </div>
        <?php if ($resume === null) : ?>
            <p class="resume-status" id="resume-status">Resume download coming soon.</p>
        <?php endif ?>
    </div>
    <div class="hero-portrait">
        <img src="<?= esc(base_url('dist/assets/img/FahmiAlamsyahN.jpeg'), 'attr') ?>"
             width="960" height="1208" fetchpriority="high" alt="Fahmi Alamsyah Nugroho">
    </div>
</section>

<section class="home-section" id="skills" aria-labelledby="skills-title">
    <header class="section-heading">
        <div>
            <h2 id="skills-title">Technical Expertise</h2>
            <p>Tools and technologies I work with.</p>
        </div>
    </header>
    <div class="expertise-grid">
        <article class="surface expertise-card">
            <span class="feature-icon feature-blue"><i class="bi bi-code-slash" aria-hidden="true"></i></span>
            <h3>Web Development</h3>
            <p>Building and maintaining web applications.</p>
            <ul class="tag-list" aria-label="Web development technologies">
                <li>PHP</li><li>JavaScript</li><li>CodeIgniter</li>
            </ul>
        </article>
        <article class="surface expertise-card">
            <span class="feature-icon feature-indigo"><i class="bi bi-database" aria-hidden="true"></i></span>
            <h3>Oracle ERP &amp; Databases</h3>
            <p>Optimizing queries and building business reports.</p>
            <ul class="tag-list" aria-label="ERP and database technologies">
                <li>Oracle ERP</li><li>SQL</li><li>OM / AR</li>
            </ul>
        </article>
        <article class="surface expertise-card">
            <span class="feature-icon feature-teal"><i class="bi bi-terminal" aria-hidden="true"></i></span>
            <h3>Software Engineering</h3>
            <p>Developing software around user requirements.</p>
            <ul class="tag-list" aria-label="Programming languages">
                <li>Java</li><li>C#</li>
            </ul>
        </article>
    </div>
</section>

<section class="home-section" id="projects" aria-labelledby="projects-title">
    <header class="section-heading">
        <div>
            <h2 id="projects-title">Featured Projects</h2>
            <p>Selected work from my portfolio.</p>
        </div>
        <a class="text-link" href="<?= esc(base_url('projects'), 'attr') ?>">All projects <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </header>
    <?= view('home_page/project_cards', ['projects' => $projects, 'featured' => true]) ?>
</section>

<section class="home-section" id="experience" aria-labelledby="experience-title">
    <header class="section-heading">
        <div><h2 id="experience-title">Work Experience</h2></div>
        <a class="text-link" href="<?= esc(base_url('experience'), 'attr') ?>">Full experience <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </header>
    <?= view('home_page/timeline', ['experiences' => $experiences, 'preview' => true]) ?>
</section>

<div class="profile-details home-section">
    <section class="surface info-panel" id="about" aria-labelledby="about-title">
        <span class="feature-icon feature-blue"><i class="bi bi-person" aria-hidden="true"></i></span>
        <h2 id="about-title">About Me</h2>
        <p>I work in web development, software engineering and Oracle ERP. My experience includes developing and maintaining websites, maintaining Order Management (OM) and Accounts Receivable (AR), and optimizing SQL queries for business reporting.</p>
    </section>
    <section class="surface info-panel" id="certificates" aria-labelledby="certificates-title">
        <span class="feature-icon feature-indigo"><i class="bi bi-award" aria-hidden="true"></i></span>
        <h2 id="certificates-title">Certificates</h2>
        <p><span class="status-pill">Coming Soon</span></p>
    </section>
</div>

<section class="contact-banner home-section" aria-labelledby="contact-title">
    <div>
        <h2 id="contact-title">Contact</h2>
        <p>Have a project in mind or want to talk about Oracle ERP?</p>
    </div>
    <a class="btn btn-primary" href="<?= esc(base_url('contact'), 'attr') ?>">
        Get in touch <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </a>
</section>

<?= $this->endSection() ?>
