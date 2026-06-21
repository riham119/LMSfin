<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Developer QCM - CodeLearn</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --dark-900: #0a0a12;
      --dark-800: #11111f;
      --dark-700: #1a1a2e;
      --dark-600: #2a2a3e;
      --purple-400: #a855f7;
      --purple-500: #9333ea;
      --purple-600: #7e22ce;
      --text-gray: #9ca3af;
      --text-muted: #6b7280;
    }
    body {
      background-color: var(--dark-900);
      color: #e2e8f0;
      font-family: 'Space Grotesk', sans-serif;
      -webkit-font-smoothing: antialiased;
    }
    ::selection {
      background-color: rgba(168, 85, 247, 0.3);
      color: #ffffff;
    }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--dark-900); }
    ::-webkit-scrollbar-thumb { background: rgba(168, 85, 247, 0.3); border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(168, 85, 247, 0.5); }
    html { scroll-behavior: smooth; }
    /* Navbar */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 50;
      background: rgba(17, 17, 31, 0.85);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(168, 85, 247, 0.1);
    }
    .navbar-inner {
      max-width: 1280px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 24px;
    }
    .navbar-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .navbar-logo {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: linear-gradient(135deg, #7e22ce, #a855f7, #c084fc);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 16px;
    }
    .navbar-brand span {
      font-size: 20px;
      font-weight: 700;
      color: white;
      letter-spacing: -0.02em;
    }
    .navbar-brand .accent { color: var(--purple-400); }
    .navbar-back {
      display: flex;
      align-items: center;
      gap: 6px;
      color: var(--text-gray);
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: color 0.2s;
    }
    .navbar-back:hover { color: var(--purple-400); }
    /* Header */
    .header {
      position: relative;
      padding: 64px 24px 40px;
      overflow: hidden;
    }
    .header-radial {
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(ellipse at 50% 0%, rgba(168,85,247,0.06) 0%, transparent 50%);
    }
    .header-inner {
      max-width: 800px;
      margin: 0 auto;
      position: relative;
      z-index: 10;
      text-align: center;
    }
    .header-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(168, 85, 247, 0.1);
      border: 1px solid rgba(168, 85, 247, 0.3);
      color: var(--purple-400);
      font-size: 12px;
      font-weight: 600;
      padding: 8px 20px;
      border-radius: 999px;
      margin-bottom: 24px;
    }
    .header h1 {
      font-size: 48px;
      font-weight: 700;
      color: white;
      margin-bottom: 16px;
      line-height: 1.15;
    }
    .header h1 .gradient {
      background: linear-gradient(135deg, #c084fc, #a855f7, #7e22ce);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .header p {
      color: var(--text-gray);
      font-size: 18px;
      max-width: 560px;
      margin: 0 auto 24px;
      line-height: 1.6;
    }
    .header-stats {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 24px;
    }
    .header-stats .stat {
      display: flex;
      align-items: center;
      gap: 6px;
      color: var(--text-muted);
      font-size: 13px;
    }
    .header-stats .stat i { color: var(--purple-400); }
    /* Cards Grid */
    .cards-section {
      padding: 0 24px 96px;
    }
    .cards-grid {
      max-width: 1280px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .quiz-card {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: var(--dark-800);
      border: 1px solid rgba(168, 85, 247, 0.1);
      transition: all 0.5s ease;
      cursor: pointer;
      text-decoration: none;
      display: flex;
      flex-direction: column;
      opacity: 0;
      transform: translateY(32px);
    }
    .quiz-card.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .quiz-card:hover {
      border-color: rgba(168, 85, 247, 0.3);
      box-shadow: 0 0 40px rgba(168, 85, 247, 0.12);
    }
    .quiz-card .card-bar {
      height: 6px;
      width: 100%;
    }
    .quiz-card .card-body {
      padding: 24px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .quiz-card .card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .quiz-card .card-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: rgba(168, 85, 247, 0.1);
      border: 1px solid rgba(168, 85, 247, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.3s;
    }
    .quiz-card:hover .card-icon { background: rgba(168, 85, 247, 0.2); }
    .quiz-card .card-icon i { color: var(--purple-400); font-size: 20px; }
    .quiz-card .difficulty {
      font-size: 12px;
      font-weight: 600;
      padding: 4px 12px;
      border-radius: 999px;
    }
    .difficulty-beginner { color: #34d399; background: rgba(52, 211, 153, 0.1); }
    .difficulty-intermediate { color: #fbbf24; background: rgba(251, 191, 36, 0.1); }
    .quiz-card h3 {
      font-size: 18px;
      font-weight: 700;
      color: white;
      margin-bottom: 4px;
      transition: color 0.2s;
    }
    .quiz-card:hover h3 { color: #d8b4fe; }
    .quiz-card .subtitle {
      font-size: 14px;
      font-weight: 500;
      color: rgba(168, 85, 247, 0.7);
      margin-bottom: 12px;
    }
    .quiz-card .desc {
      color: var(--text-muted);
      font-size: 14px;
      line-height: 1.6;
      margin-bottom: 24px;
      flex: 1;
    }
    .quiz-card .card-meta {
      display: flex;
      align-items: center;
      gap: 16px;
      padding-top: 16px;
      border-top: 1px solid rgba(168, 85, 247, 0.1);
    }
    .quiz-card .card-meta span {
      display: flex;
      align-items: center;
      gap: 5px;
      color: var(--text-muted);
      font-size: 12px;
    }
    .quiz-card .card-meta i { color: var(--purple-400); }
    .quiz-card .card-cta {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 4px;
      color: var(--purple-400);
      font-size: 12px;
      font-weight: 600;
      transition: gap 0.2s;
    }
    .quiz-card:hover .card-cta { gap: 8px; }
    /* Gradient Bar Colors */
    .bar-amber { background: linear-gradient(90deg, #f59e0b, #eab308); }
    .bar-cyan { background: linear-gradient(90deg, #06b6d4, #3b82f6); }
    .bar-sky { background: linear-gradient(90deg, #0ea5e9, #6366f1); }
    .bar-orange { background: linear-gradient(90deg, #f97316, #ef4444); }
    .bar-red { background: linear-gradient(90deg, #ea580c, #dc2626); }
    .bar-green { background: linear-gradient(90deg, #22c55e, #10b981); }
    .bar-teal { background: linear-gradient(90deg, #14b8a6, #06b6d4); }
    .bar-violet { background: linear-gradient(90deg, #8b5cf6, #a855f7); }
    .bar-blue { background: linear-gradient(90deg, #3b82f6, #6366f1); }
    /* Footer */
    .footer {
      border-top: 1px solid rgba(168, 85, 247, 0.1);
      padding: 32px 24px;
    }
    .footer-inner {
      max-width: 1280px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
    }
    .footer-brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .footer-logo {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background: linear-gradient(135deg, #7e22ce, #a855f7, #c084fc);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 13px;
    }
    .footer-brand span { color: white; font-size: 18px; font-weight: 700; }
    .footer-brand .accent { color: var(--purple-400); }
    .footer-copy { color: #4b5563; font-size: 12px; }
    @media (min-width: 640px) {
      .header { padding: 72px 32px 48px; }
      .cards-grid { grid-template-columns: repeat(2, 1fr); gap: 24px; }
    }
    @media (min-width: 768px) {
      .header h1 { font-size: 56px; }
      .navbar-inner { padding: 16px 48px; }
      .header { padding: 80px 48px 56px; }
      .cards-section { padding: 0 48px 96px; }
    }
    @media (min-width: 1024px) {
      .cards-grid { grid-template-columns: repeat(3, 1fr); gap: 24px; }
    }
    @media (min-width: 1280px) {
      .cards-grid { gap: 28px; }
    }
    @media (prefers-reduced-motion: reduce) {
      .quiz-card { opacity: 1; transform: none; transition: none; }
      html { scroll-behavior: auto; }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="navbar-inner">
      <a href="#" class="navbar-brand">
        <span>Code<span class="accent">Master</span></span>
      </a>
      <a href="{{ route('home')}}" class="navbar-back">
    <i class="ri-arrow-left-line"></i> Back to Home
</a>
    </div>
  </nav>
  <!-- Header -->
  <section class="header">
    <div class="header-radial"></div>
    <div class="header-inner">
      <div class="header-badge">
        <i class="ri-question-answer-line"></i> Knowledge Check
      </div>
      <h1>Developer <span class="gradient">QCM</span></h1>
      <p>Pick a topic and test your skills. Each quiz has multiple-choice questions with instant feedback.</p>
      <div class="header-stats">
        <div class="stat"><i class="ri-stack-line"></i> 9 Quizzes</div>
        <div class="stat"><i class="ri-question-line"></i> 47 Questions Total</div>
        <div class="stat"><i class="ri-bar-chart-line"></i> Beginner to Advanced</div>
      </div>
    </div>
  </section>
  <!-- Cards -->
  <section class="cards-section">
    <div class="cards-grid" id="cardsGrid">
      <!-- Card 1: JavaScript Basics -->
      <!-- Card 1 -->
<!-- Card 1 -->
<a href="/cloud" class="quiz-card" data-quiz="cloud">
  <div class="card-bar bar-amber"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-cloud-line"></i></div>
    </div>
    <h3>QcmCloud</h3>
    <p class="subtitle">Cloud Computing</p>
    <p class="desc">Test your knowledge of cloud computing concepts, services, deployment models, and AWS fundamentals.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 2 -->
<a href="/cybersecurity" class="quiz-card" data-quiz="cybersecurity">
  <div class="card-bar bar-cyan"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-shield-keyhole-line"></i></div>
    </div>
    <h3>QcmCybersecurity</h3>
    <p class="subtitle">Cyber Security</p>
    <p class="desc">Evaluate your understanding of security principles, threats, vulnerabilities, and protection mechanisms.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 3 -->
<a href="/datascience" class="quiz-card" data-quiz="datascience">
  <div class="card-bar bar-sky"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-bar-chart-box-line"></i></div>
    </div>
    <h3>QCMDatascience</h3>
    <p class="subtitle">Data Science</p>
    <p class="desc">Explore statistics, data analysis, machine learning concepts, and data-driven decision making.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 4 -->
<a href="/devops" class="quiz-card" data-quiz="devops">
  <div class="card-bar bar-orange"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-settings-3-line"></i></div>
    </div>
    <h3>QcmDevops</h3>
    <p class="subtitle">DevOps</p>
    <p class="desc">Test your skills in CI/CD, automation, containerization, infrastructure, and deployment practices.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 5 -->
<a href="/js" class="quiz-card" data-quiz="js">
  <div class="card-bar bar-red"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-javascript-line"></i></div>
    </div>
    <h3>Qcmjs</h3>
    <p class="subtitle">JavaScript</p>
    <p class="desc">Practice variables, functions, objects, DOM manipulation, and modern JavaScript concepts.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 6 -->
<a href="/laravel" class="quiz-card" data-quiz="laravel">
  <div class="card-bar bar-green"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-code-s-slash-line"></i></div>
    </div>
    <h3>QcmLaravel</h3>
    <p class="subtitle">Laravel Framework</p>
    <p class="desc">Assess your knowledge of routing, controllers, Blade, Eloquent ORM, and Laravel best practices.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 7 -->
<a href="/python" class="quiz-card" data-quiz="python">
  <div class="card-bar bar-teal"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-code-box-line"></i></div>
    </div>
    <h3>QcmPythonProgramming</h3>
    <p class="subtitle">Python Programming</p>
    <p class="desc">Challenge yourself with Python syntax, data structures, OOP, and problem-solving questions.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 8 -->
<a href="/react" class="quiz-card" data-quiz="react">
  <div class="card-bar bar-violet"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-reactjs-line"></i></div>
    </div>
    <h3>QcmReactCom</h3>
    <p class="subtitle">React Components</p>
    <p class="desc">Test your React knowledge including components, props, state, hooks, and application structure.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>

<!-- Card 9 -->
<a href="/uiux" class="quiz-card" data-quiz="uiux">
  <div class="card-bar bar-blue"></div>
  <div class="card-body">
    <div class="card-top">
      <div class="card-icon"><i class="ri-palette-line"></i></div>
    </div>
    <h3>QcmUiux</h3>
    <p class="subtitle">UI / UX Design</p>
    <p class="desc">Measure your understanding of user interface design, user experience principles, and design systems.</p>
    <div class="card-meta">
      <span><i class="ri-question-line"></i> 5 questions</span>
      <span class="card-cta">Start Quiz <i class="ri-arrow-right-line"></i></span>
    </div>
  </div>
</a>
    </div>
  </section>
  <!-- Footer -->
  
  <script>
  (function () {
    var cards = document.querySelectorAll('.quiz-card');
    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
      cards.forEach(function (card, index) {
        card.style.transitionDelay = (index * 80) + 'ms';
        observer.observe(card);
      });
    } else {
      cards.forEach(function (card) {
        card.classList.add('visible');
      });
    }
    // ✅ حذفنا click event - الـ href يكفي
  })();
</script>
</body>
</html>