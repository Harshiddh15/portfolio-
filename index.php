<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($config['name']) ?> — Full Stack Developer Portfolio</title>
  <meta name="description" content="<?= htmlspecialchars($config['name']) ?> is a Full Stack Developer specializing in React.js, Node.js, Express.js and MySQL. BCA graduate open to Software Developer and internship opportunities." />
  <meta name="keywords" content="Full Stack Developer, React.js, Node.js, Express.js, MySQL, Bootstrap, BCA, Software Developer, Portfolio, <?= htmlspecialchars($config['name']) ?>, Harshiddh" />
  <meta name="author" content="<?= htmlspecialchars($config['name']) ?>" />
  <meta property="og:title" content="<?= htmlspecialchars($config['name']) ?> — Full Stack Developer" />
  <meta property="og:description" content="Full Stack Developer | React.js • Node.js • Express.js • MySQL" />
  <meta property="og:type" content="website" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js" defer></script>
</head>
<body>

<!-- ============================================================
     NAVBAR
============================================================ -->
<nav class="navbar" id="navbar" role="navigation" aria-label="Main navigation">
  <!-- Navbar logo uses short name -->
  <a href="#home" class="nav-logo" id="nav-logo">&lt;<?= htmlspecialchars($config['short_name']) ?>/&gt;</a>
  <ul class="nav-links" id="nav-links">
    <li><a href="#about"      id="nav-about">About</a></li>
    <li><a href="#skills"     id="nav-skills">Skills</a></li>
    <li><a href="#projects"   id="nav-projects">Projects</a></li>
    <li><a href="#experience" id="nav-experience">Experience</a></li>
    <li><a href="#education"  id="nav-education">Education</a></li>
    <li><a href="#contact"    id="nav-contact" class="nav-cta">Hire Me</a></li>
  </ul>
  <div class="hamburger" id="hamburger" role="button" aria-label="Toggle navigation menu" tabindex="0">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ============================================================
     HERO
============================================================ -->
<div id="main-portfolio-view" style="transition: opacity 0.4s ease; opacity: 1;">
<section id="home" class="hero">
  <div id="particles-js" style="position:absolute;inset:0;z-index:0;pointer-events:none;"></div>
  <div class="hero-grid" style="position:relative;z-index:1;">

    <!-- LEFT CONTENT -->
    <div class="hero-content">
      <div class="hero-badge">⚡ Available for Internship &amp; Entry-Level Roles</div>
      <h1 class="hero-title">
        Hi, I'm <span class="highlight"><?= htmlspecialchars($config['short_name']) ?></span><br>
        <?= htmlspecialchars($config['title']) ?>
      </h1>
      <p class="hero-tagline"><?= htmlspecialchars($config['tagline']) ?></p>

      <!-- Honest stats — no fake numbers -->
      <div class="hero-stats">
        <div class="stat-item">
          <div class="stat-number">Fresher</div>
          <div class="stat-label">Open to Work</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">BCA</div>
          <div class="stat-label">Degree Completed</div>
        </div>
        <div class="stat-item">
          <div class="stat-number"><?= count($projects) ?></div>
          <div class="stat-label">Real Project<?= count($projects) > 1 ? 's' : '' ?></div>
        </div>
      </div>

      <div class="hero-actions">
        <a href="#projects" class="btn-primary" id="hero-btn-work">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          View My Work
        </a>
        <a href="<?= htmlspecialchars($config['resume_link']) ?>" target="_blank" class="btn-outline" id="hero-btn-resume">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          View CV
        </a>
      </div>

      <div class="social-links">
        <a href="<?= htmlspecialchars($config['github']) ?>" class="social-link" id="social-github" target="_blank" rel="noopener noreferrer" title="GitHub">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
        </a>
        <a href="<?= htmlspecialchars($config['linkedin']) ?>" class="social-link" id="social-linkedin" target="_blank" rel="noopener noreferrer" title="LinkedIn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
        </a>
        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= htmlspecialchars($config['email']) ?>" target="_blank" class="social-link" id="social-email" title="Send Email" onclick="copyEmail(event, '<?= htmlspecialchars($config['email']) ?>')">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </a>
      </div>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="hero-image-wrap">
      <div class="hero-image-ring">
        <img src="<?= htmlspecialchars($config['profile_image']) ?>" alt="<?= htmlspecialchars($config['name']) ?> — Full Stack Developer" />
      </div>
      <div class="floating-badge badge-top">⚡ Open to Work</div>
      <div class="floating-badge badge-bottom">🚀 <?= count($projects) ?> Real Project<?= count($projects) > 1 ? 's' : '' ?></div>
    </div>
  </div>
</section>

<!-- ============================================================
     ABOUT
============================================================ -->
<section id="about">
  <div class="section-inner">
    <div class="about-grid reveal">

      <!-- Cards — only real facts -->
      <div class="about-cards">
        <div class="about-card">
          <div class="about-card-icon">🎓</div>
          <div class="about-card-num">BCA</div>
          <div class="about-card-label">Degree Completed</div>
        </div>
        <div class="about-card">
          <div class="about-card-icon">📚</div>
          <div class="about-card-num">Hons</div>
          <div class="about-card-label">Currently Pursuing</div>
        </div>
        <div class="about-card">
          <div class="about-card-icon">🚀</div>
          <div class="about-card-num"><?= count($projects) ?></div>
          <div class="about-card-label">Project<?= count($projects) > 1 ? 's' : '' ?> Built</div>
        </div>
        <div class="about-card">
          <div class="about-card-icon">💡</div>
          <div class="about-card-num">Fresher</div>
          <div class="about-card-label">Open for Roles</div>
        </div>
      </div>

      <!-- Text -->
      <div class="about-text">
        <span class="section-label">// about me</span>
        <h2 class="section-title">Who I Am</h2>
        <p>I am a passionate Full Stack Web Developer who enjoys building modern, responsive, and user-friendly web applications. I have completed my Bachelor of Computer Applications (BCA) and am currently pursuing BCA (Honours) to further strengthen my technical knowledge.</p>
        <p>I continuously learn new technologies, build real-world projects, and improve my problem-solving skills. I am looking for opportunities as a Software Developer or Full Stack Web Developer where I can contribute, learn, and grow professionally.</p>

        <div class="tech-tags">
          <?php
          $techs = ['PHP', 'MySQL', 'JavaScript', 'Bootstrap', 'HTML5', 'CSS3', 'Git', 'XAMPP', 'REST API'];
          foreach ($techs as $t): ?>
            <span class="tech-tag"><?= htmlspecialchars($t) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     SKILLS
============================================================ -->
<section id="skills">
  <div class="section-inner">
    <div class="reveal">
      <span class="section-label">// my skills</span>
      <h2 class="section-title">What I Work With</h2>
      <p class="section-desc">Technologies and tools I use to build real-world web applications.</p>
    </div>

    <div class="skills-grid reveal">
      <?php
      $categoryIcons = [
        'Frontend'              => '🎨',
        'Backend'               => '⚙️',
        'Database'              => '🗄️',
        'Programming Languages' => '💻',
        'Tools & DevOps'        => '🔧',
        'Other Skills'          => '⭐',
      ];
      foreach ($skills as $category => $items):
        $icon = $categoryIcons[$category] ?? '💡';
      ?>
      <div class="skill-category">
        <div class="skill-category-title">
          <span><?= $icon ?></span> <?= htmlspecialchars($category) ?>
        </div>
        <?php foreach ($items as $skill): ?>
        <div class="skill-item">
          <div class="skill-header">
            <span class="skill-name"><?= htmlspecialchars($skill['name']) ?></span>
            <span class="skill-pct"><?= $skill['level'] ?>%</span>
          </div>
          <div class="skill-bar">
            <div class="skill-fill" data-width="<?= $skill['level'] ?>"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================================================
     PROJECTS
============================================================ -->
<section id="projects">
  <div class="section-inner">
    <div class="reveal">
      <span class="section-label">// my projects</span>
      <h2 class="section-title">What I've Built</h2>
      <p class="section-desc">Real-world projects that demonstrate my skills in full stack web development.</p>
    </div>

    <div class="projects-grid">
      <?php foreach ($projects as $i => $project): ?>
      <div class="project-card reveal" style="--accent-color: <?= htmlspecialchars($project['color']) ?>; transition-delay: <?= $i * 0.1 ?>s;">
        <span class="project-icon"><?= $project['icon'] ?></span>
        <h3 class="project-title"><?= htmlspecialchars($project['title']) ?></h3>

        <?php if (!empty($project['status'])): ?>
        <div class="project-status" style="--status-color: <?= htmlspecialchars($project['status_color'] ?? '#ffa500') ?>;">
          <span class="status-dot"></span><?= htmlspecialchars($project['status']) ?>
        </div>
        <?php endif; ?>

        <p class="project-desc"><?= htmlspecialchars($project['description']) ?></p>
        <div class="project-tech">
          <?php foreach ($project['tech'] as $t): ?>
          <span class="tech-pill"><?= htmlspecialchars($t) ?></span>
          <?php endforeach; ?>
        </div>
        <div class="project-links">
          <a href="#project-details-view" onclick="showProjectDetails(event)" class="project-link gh" id="proj-details-<?= $i ?>">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            Project Details
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================================================
     EXPERIENCE
============================================================ -->
<section id="experience">
  <div class="section-inner">
    <div class="reveal">
      <span class="section-label">// experience</span>
      <h2 class="section-title">Experience</h2>
      <p class="section-desc">My professional journey so far.</p>
    </div>

    <?php if (empty($experience)): ?>
    <!-- Honest: No fake work experience — show availability banner -->
    <div class="experience-open reveal">
      <div class="exp-open-icon">🚀</div>
      <div class="exp-open-content">
        <h3 class="exp-open-title"><?= htmlspecialchars($experience_note) ?></h3>
        <p class="exp-open-desc">
          While I don't have formal professional experience yet, I have built real-world projects, completed my BCA degree, and consistently developed my skills through hands-on practice.
          I am eager to join a team where I can contribute, learn, and grow as a Software Developer.
        </p>
        <div class="exp-open-tags">
          <span class="exp-tag">🎯 Software Developer</span>
          <span class="exp-tag">🌐 Full Stack Web Developer</span>
          <span class="exp-tag">🏢 Internship Ready</span>
          <span class="exp-tag">📍 On-site / Remote</span>
        </div>
        <a href="#contact" class="btn-primary" style="margin-top:1.5rem; display:inline-flex;">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          Let's Connect
        </a>
      </div>
    </div>
    <?php else: ?>
    <div class="timeline reveal">
      <?php foreach ($experience as $exp): ?>
      <div class="timeline-item">
        <div class="timeline-dot <?= $exp['current'] ? 'active' : '' ?>"></div>
        <div class="exp-header">
          <div class="exp-role">
            <?= htmlspecialchars($exp['role']) ?>
            <?php if ($exp['current']): ?>
              <span class="current-badge">● Current</span>
            <?php endif; ?>
          </div>
          <span class="exp-period"><?= htmlspecialchars($exp['period']) ?></span>
        </div>
        <div class="exp-company"><?= htmlspecialchars($exp['company']) ?></div>
        <p class="exp-desc"><?= htmlspecialchars($exp['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ============================================================
     EDUCATION
============================================================ -->
<section id="education">
  <div class="section-inner">
    <div class="reveal">
      <span class="section-label">// education</span>
      <h2 class="section-title">My Education</h2>
      <p class="section-desc">Academic background that built my foundation in Computer Science and Software Development.</p>
    </div>

    <div class="education-grid reveal">
      <?php foreach ($education as $edu): ?>
      <div class="edu-card">
        <div class="edu-icon"><?= $edu['icon'] ?></div>
        <div class="edu-body">
          <div class="edu-degree"><?= htmlspecialchars($edu['degree']) ?></div>
          <div class="edu-school"><?= htmlspecialchars($edu['school']) ?></div>
          <div class="edu-period"><?= htmlspecialchars($edu['period']) ?></div>
          <?php if (!empty($edu['badge'])): ?>
          <span class="edu-badge" style="background: <?= htmlspecialchars($edu['badge_color']) ?>22; color: <?= htmlspecialchars($edu['badge_color']) ?>; border-color: <?= htmlspecialchars($edu['badge_color']) ?>44;">
            <?= htmlspecialchars($edu['badge']) ?>
          </span>
          <?php endif; ?>
          <div class="edu-desc"><?= htmlspecialchars($edu['desc']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================================================
     CONTACT
============================================================ -->
<section id="contact">
  <div class="section-inner">
    <div class="reveal" style="text-align:center; margin-bottom:3.5rem;">
      <span class="section-label">// get in touch</span>
      <h2 class="section-title">Let's Work Together</h2>
      <p class="section-desc" style="margin:0 auto;">Looking for a Software Developer or Full Stack PHP Developer? I'd love to connect!</p>
    </div>

    <div class="contact-grid reveal">
      <!-- Info -->
      <div>
        <h3 class="contact-info-title">Say Hello 👋</h3>
        <p class="contact-info-desc">
          I'm actively looking for internship and entry-level Software Developer opportunities. My inbox is always open — I'll respond within 24 hours.
        </p>

        <div class="contact-items">
          <a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?= htmlspecialchars($config['email']) ?>" target="_blank" class="contact-item" id="contact-email-link" onclick="copyEmail(event, '<?= htmlspecialchars($config['email']) ?>')">
            <div class="contact-icon">📧</div>
            <div>
              <div class="contact-label">Email</div>
              <div class="contact-val" id="contact-email-val"><?= htmlspecialchars($config['email']) ?></div>
            </div>
          </a>
          <div class="contact-item" id="contact-location-item">
            <div class="contact-icon">📍</div>
            <div>
              <div class="contact-label">Location</div>
              <div class="contact-val"><?= htmlspecialchars($config['location']) ?></div>
            </div>
          </div>
          <a href="<?= htmlspecialchars($config['github']) ?>" class="contact-item" id="contact-github-link" target="_blank" rel="noopener noreferrer">
            <div class="contact-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
            </div>
            <div>
              <div class="contact-label">GitHub</div>
              <div class="contact-val">GitHub Profile</div>
            </div>
          </a>
          <a href="<?= htmlspecialchars($config['linkedin']) ?>" class="contact-item" id="contact-linkedin-link" target="_blank" rel="noopener noreferrer">
            <div class="contact-icon">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
            </div>
            <div>
              <div class="contact-label">LinkedIn</div>
              <div class="contact-val">Connect with Me</div>
            </div>
          </a>
        </div>
      </div>

      <!-- Form -->
      <div class="contact-form-wrap">
        <h3 class="form-title">✉️ Send a Message</h3>
        <form id="contact-form">
          <div class="form-row">
            <div class="form-group">
              <label for="name">Your Name *</label>
              <input type="text" id="name" name="name" placeholder="John Doe" required />
            </div>
            <div class="form-group">
              <label for="email-input">Email Address *</label>
              <input type="email" id="email-input" name="email" placeholder="john@example.com" required />
            </div>
          </div>
          <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="Internship Opportunity / Project Inquiry" />
          </div>
          <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" placeholder="Tell me about the opportunity or project..." required></textarea>
          </div>
          <button type="submit" class="submit-btn" id="submit-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            Send Message
          </button>
          <div class="form-msg" id="form-msg"></div>
        </form>
      </div>
    </div>
  </div>
</section>
</div> <!-- END main-portfolio-view -->

<!-- ============================================================
     PROJECT DETAILS VIEW (Hidden initially)
============================================================ -->
<div id="project-details-view" style="display:none; opacity:0; transition: opacity 0.4s ease; padding-top: 6rem; min-height: 100vh;">
  <div class="section-inner" style="max-width: 900px; margin: 0 auto; padding-bottom: 4rem;">
    
    <a href="#projects" onclick="showMainPortfolio(event)" class="btn-outline" style="display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
      Back to Portfolio
    </a>

    <div style="text-align: center; margin-bottom: 3rem;">
      <h1 style="font-size: 2.5rem; margin-bottom: 1rem; background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Food Package Ordering System</h1>
      <div class="project-status" style="--status-color: #ffa500; display: inline-flex; margin-top: 0.5rem;">
        <span class="status-dot"></span>Testing & Final Optimization Phase
      </div>
      <p style="color: var(--text-muted); margin-top: 1rem; font-size: 1.1rem;">Project Type: Team Project</p>
    </div>

    <!-- Source Code Note -->
    <div class="detail-section reveal" style="background: rgba(255, 107, 107, 0.1); border-left: 4px solid var(--accent-2); padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; display: flex; gap: 1rem;">
      <div style="font-size: 1.8rem;">🔒</div>
      <div style="color: #cbd5e1; font-size: 0.95rem; line-height: 1.6;">
        <strong style="color: white; font-size: 1.1rem;">Source Code</strong><br>
        This project was developed as a collaborative team project.<br>
        The source code repository is private and cannot be shared publicly.<br>
        Project documentation and my individual contributions are available in this portfolio.
      </div>
    </div>

    <!-- Project Overview -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">📝</span> Project Overview</h2>
      <p style="color: var(--text-muted); line-height: 1.7;">The Food Package Ordering System is a full-stack web application developed as a collaborative team project. The application allows users to browse food packages, register and log in, place orders, and manage their order information through an intuitive and responsive interface. The system focuses on providing a smooth user experience while maintaining efficient database management and secure application functionality. The system is built with React.js, Node.js, Express.js, MySQL, HTML5, CSS3, JavaScript (ES6+), and Bootstrap.</p>
    </div>

    <!-- My Role -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">👤</span> My Role</h2>
      <p style="color: white; margin-bottom: 1rem; font-weight: 500;">Role: Full Stack Developer (Team Project)</p>
      <p style="color: var(--text-muted); margin-bottom: 0.5rem;">My Contributions:</p>
      <ul style="color: var(--text-muted); line-height: 1.7; padding-left: 1.5rem;">
        <li style="margin-bottom: 0.5rem;">Developed multiple frontend pages using HTML, CSS, Bootstrap, and JavaScript.</li>
        <li style="margin-bottom: 0.5rem;">Implemented CRUD operations using PHP and MySQL.</li>
        <li style="margin-bottom: 0.5rem;">Integrated the frontend with the backend.</li>
        <li style="margin-bottom: 0.5rem;">Designed and managed database operations.</li>
        <li style="margin-bottom: 0.5rem;">Fixed application bugs and improved responsiveness.</li>
        <li style="margin-bottom: 0.5rem;">Participated in testing and final optimization.</li>
      </ul>
    </div>

    <!-- Technologies Used -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">🛠️</span> Technologies Used</h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div>
          <h4 style="color: white; margin-bottom: 0.5rem; font-size: 1.1rem;">Frontend</h4>
          <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <span class="tech-pill">HTML5</span><span class="tech-pill">CSS3</span><span class="tech-pill">JavaScript (ES6+)</span><span class="tech-pill">React.js</span><span class="tech-pill">Bootstrap</span>
          </div>
        </div>
        <div>
          <h4 style="color: white; margin-bottom: 0.5rem; font-size: 1.1rem;">Backend</h4>
          <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <span class="tech-pill">Node.js</span><span class="tech-pill">Express.js</span>
          </div>
        </div>
        <div>
          <h4 style="color: white; margin-bottom: 0.5rem; font-size: 1.1rem;">Database</h4>
          <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <span class="tech-pill">MySQL</span>
          </div>
        </div>
        <div>
          <h4 style="color: white; margin-bottom: 0.5rem; font-size: 1.1rem;">Development Tools</h4>
          <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <span class="tech-pill">VS Code</span><span class="tech-pill">GitLab</span><span class="tech-pill">Windsurf</span><span class="tech-pill">Anti Gravity</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Key Features -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">✨</span> Key Features</h2>
      <ul style="color: var(--text-muted); line-height: 1.7; padding-left: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.5rem;">
        <li>User Registration & Login</li>
        <li>Browse Food Packages</li>
        <li>Food Package Details</li>
        <li>Place Orders</li>
        <li>Order Management</li>
        <li>CRUD Operations</li>
        <li>Responsive Design</li>
        <li>Admin Management</li>
      </ul>
    </div>

    <!-- Challenges Faced -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">🚧</span> Challenges Faced</h2>
      <ul style="color: var(--text-muted); line-height: 1.7; padding-left: 1.5rem;">
        <li style="margin-bottom: 0.5rem;">Integrating frontend and backend smoothly.</li>
        <li style="margin-bottom: 0.5rem;">Designing a responsive interface for different screen sizes.</li>
        <li style="margin-bottom: 0.5rem;">Managing database relationships efficiently.</li>
        <li style="margin-bottom: 0.5rem;">Collaborating with team members during development.</li>
        <li style="margin-bottom: 0.5rem;">Testing and fixing application bugs.</li>
      </ul>
    </div>

    <!-- Project Status -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 2rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">📊</span> Project Status</h2>
      <p style="color: white; margin-bottom: 0.5rem;">Current Status: Testing & Final Optimization Phase.</p>
      <p style="color: var(--text-muted); line-height: 1.7;">The application is currently being tested and optimized before final deployment.</p>
    </div>

    <!-- Future Improvements -->
    <div class="detail-section reveal" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; margin-bottom: 3rem; transition: transform 0.3s ease, border-color 0.3s ease;">
      <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;"><span style="color:var(--accent-1)">🚀</span> Future Improvements</h2>
      <ul style="color: var(--text-muted); line-height: 1.7; padding-left: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.5rem;">
        <li>Online Payment Integration</li>
        <li>Email Notifications</li>
        <li>Order Tracking</li>
        <li>Admin Analytics Dashboard</li>
        <li>Performance Optimization</li>
        <li>UI/UX Enhancements</li>
      </ul>
    </div>

    <div style="text-align: center;">
      <a href="#projects" onclick="showMainPortfolio(event)" class="btn-primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 1.1rem; padding: 0.8rem 2rem;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Back to Portfolio
      </a>
    </div>

  </div>
</div>

<!-- ============================================================
     FOOTER
============================================================ -->
<footer>
  <div class="footer-inner">
    <!-- Footer logo uses short name -->
    <div class="footer-logo">&lt;<?= htmlspecialchars($config['short_name']) ?>/&gt;</div>
    <p class="footer-text">
      Made with <span>❤</span> by <?= htmlspecialchars($config['name']) ?> &copy; <?= date('Y') ?>
    </p>
    <p class="footer-text" style="margin-top:0.3rem;font-size:0.78rem;">Built with PHP &bull; Vanilla CSS &bull; MySQL &bull; No Frameworks</p>
  </div>
</footer>

<!-- ============================================================
     JAVASCRIPT
============================================================ -->
<script>
// ---- Navbar scroll effect ----
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 30);
});

// ---- Hamburger menu ----
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('nav-links');
hamburger.addEventListener('click', () => { navLinks.classList.toggle('open'); });
hamburger.addEventListener('keydown', (e) => {
  if (e.key === 'Enter' || e.key === ' ') navLinks.classList.toggle('open');
});
document.querySelectorAll('.nav-links a').forEach(link =>
  link.addEventListener('click', () => navLinks.classList.remove('open'))
);

// ---- Scroll Reveal ----
const revealObs = new IntersectionObserver((entries) => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

// ---- Skill Bars Animation ----
const skillObs = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.querySelectorAll('.skill-fill').forEach(bar => {
        bar.style.width = bar.dataset.width + '%';
      });
      skillObs.unobserve(e.target);
    }
  });
}, { threshold: 0.2 });
document.querySelectorAll('.skill-category').forEach(el => skillObs.observe(el));

// ---- Particles.js ----
window.addEventListener('load', () => {
  if (typeof particlesJS !== 'undefined') {
    particlesJS('particles-js', {
      particles: {
        number: { value: 45, density: { enable: true, value_area: 900 } },
        color: { value: ['#6c63ff', '#00d4aa', '#ff6b6b'] },
        shape: { type: 'circle' },
        opacity: { value: 0.25, random: true },
        size: { value: 2.5, random: true },
        line_linked: { enable: true, distance: 110, color: '#6c63ff', opacity: 0.08, width: 1 },
        move: { enable: true, speed: 0.7, out_mode: 'out' }
      },
      interactivity: {
        detect_on: 'canvas',
        events: { onhover: { enable: true, mode: 'repulse' }, onclick: { enable: true, mode: 'push' } },
        modes: { repulse: { distance: 90 }, push: { particles_nb: 2 } }
      },
      retina_detect: true
    });
  }
});

// ---- Contact Form (AJAX) ----
const contactForm = document.getElementById('contact-form');
const submitBtn   = document.getElementById('submit-btn');
const formMsg     = document.getElementById('form-msg');

contactForm.addEventListener('submit', async function(e) {
  e.preventDefault();
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Sending...';

  try {
    const res  = await fetch('contact/send.php', { method: 'POST', body: new FormData(this) });
    const data = await res.json();
    formMsg.textContent   = data.message;
    formMsg.className     = 'form-msg ' + (data.success ? 'success' : 'error');
    formMsg.style.display = 'block';
    if (data.success) contactForm.reset();
  } catch {
    formMsg.textContent   = 'Something went wrong. Please try again.';
    formMsg.className     = 'form-msg error';
    formMsg.style.display = 'block';
  }

  submitBtn.disabled = false;
  submitBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Send Message';
  setTimeout(() => { formMsg.style.display = 'none'; }, 6000);
});

// Spin keyframe injection
const s = document.createElement('style');
s.textContent = '@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }';
document.head.appendChild(s);

// ---- Active nav link highlight on scroll ----
const sections = document.querySelectorAll('section[id]');
window.addEventListener('scroll', () => {
  const scrollY = window.scrollY + 100;
  sections.forEach(sec => {
    const link = document.querySelector(`.nav-links a[href="#${sec.id}"]`);
    if (!link) return;
    if (sec.offsetTop <= scrollY && sec.offsetTop + sec.offsetHeight > scrollY) {
      document.querySelectorAll('.nav-links a').forEach(a => a.removeAttribute('style'));
      link.style.color = '#f0f0ff';
    }
  });
});

// ---- Copy Email to Clipboard ----
function copyEmail(e, email) {
  // We still let the mailto link fire, but we ALSO copy to clipboard just in case.
  navigator.clipboard.writeText(email).then(() => {
    // Show a small temporary tooltip or alert
    const target = e.currentTarget;
    const originalTitle = target.title || 'Email Copied!';
    
    // Change label temporarily if it's the contact section
    const valEl = target.querySelector('.contact-val');
    if (valEl) {
      const originalText = valEl.innerText;
      valEl.innerText = 'Copied to clipboard!';
      valEl.style.color = 'var(--accent-2)';
      setTimeout(() => {
        valEl.innerText = originalText;
        valEl.style.color = '';
      }, 2000);
    } else {
      // For the hero icon
      target.title = 'Copied to clipboard!';
      setTimeout(() => { target.title = originalTitle; }, 2000);
    }
  }).catch(err => {
    console.error('Failed to copy: ', err);
  });
}
</script>

<script>
// ---- Single Page Project Details Transition ----
function showProjectDetails(e) {
  e.preventDefault();
  const mainView = document.getElementById('main-portfolio-view');
  const detailsView = document.getElementById('project-details-view');
  
  // Fade out main
  mainView.style.opacity = '0';
  setTimeout(() => {
    mainView.style.display = 'none';
    detailsView.style.display = 'block';
    window.scrollTo(0, 0);
    // Trigger reflow
    void detailsView.offsetWidth;
    detailsView.style.opacity = '1';
  }, 400); // match transition duration
}

function showMainPortfolio(e) {
  e.preventDefault();
  const mainView = document.getElementById('main-portfolio-view');
  const detailsView = document.getElementById('project-details-view');
  
  // Fade out details
  detailsView.style.opacity = '0';
  setTimeout(() => {
    detailsView.style.display = 'none';
    mainView.style.display = 'block';
    // Trigger reflow
    void mainView.offsetWidth;
    mainView.style.opacity = '1';
    
    // Scroll back to projects
    const projectsSection = document.getElementById('projects');
    if (projectsSection) {
      window.scrollTo({ top: projectsSection.offsetTop - 80, behavior: 'auto' });
    }
  }, 400);
}
</script>
</body>
</html>
