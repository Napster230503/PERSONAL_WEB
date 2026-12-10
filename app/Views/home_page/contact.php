<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Contact<?= $this->endSection() ?>
<?= $this->section('content') ?>

<header class="page-heading">
    <span class="feature-icon feature-blue"><i class="bi bi-envelope" aria-hidden="true"></i></span>
    <h1>Contact</h1>
    <p>Get in touch about web development, enterprise systems, or a project you have in mind.</p>
</header>

<div class="contact-grid">
    <section class="surface form-panel" aria-labelledby="message-title">
        <h2 id="message-title">Send a message</h2>
        <?= view('layout/notifications', ['errorMessage' => $formError ?? null, 'dismissible' => true]) ?>
        <form action="<?= esc(base_url('home/sendEmail'), 'attr') ?>" method="post" class="vstack gap-3" data-submit-feedback="Sending…">
            <?= csrf_field() ?>
            <div class="contact-fields">
                <div>
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control" autocomplete="name" maxlength="100" required>
                </div>
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" autocomplete="email" maxlength="254" required>
                </div>
            </div>
            <div>
                <label for="message" class="form-label">Message</label>
                <textarea name="message" id="message" class="form-control" rows="6" maxlength="5000"
                          placeholder="Tell me what you’d like to discuss." required></textarea>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send" aria-hidden="true"></i>
                    <span data-submit-label aria-live="polite">Send Message</span>
                    <span class="spinner-border spinner-border-sm" data-submit-spinner aria-hidden="true" hidden></span>
                </button>
            </div>
        </form>
    </section>

    <section class="contact-channels" aria-labelledby="channels-title">
        <h2 id="channels-title">Connect with me</h2>
        <a class="surface social-card" href="https://linkedin.com/in/fahmialamsyahn" target="_blank" rel="noopener noreferrer">
            <span class="feature-icon feature-blue"><i class="bi bi-linkedin" aria-hidden="true"></i></span>
            <span><strong>LinkedIn</strong><small>Fahmi Alamsyah Nugroho</small></span>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
        <a class="surface social-card" href="https://instagram.com/fahmialamsyah_" target="_blank" rel="noopener noreferrer">
            <span class="feature-icon feature-indigo"><i class="bi bi-instagram" aria-hidden="true"></i></span>
            <span><strong>Instagram</strong><small>@fahmialamsyah_</small></span>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
        <a class="surface social-card" href="mailto:alamsyahfahmi99@gmail.com">
            <span class="feature-icon feature-teal"><i class="bi bi-envelope" aria-hidden="true"></i></span>
            <span><strong>Email</strong><small>alamsyahfahmi99@gmail.com</small></span>
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </section>
</div>

<?= $this->endSection() ?>
