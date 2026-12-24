<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NomaEd: AI Study Planner for Students</title>
    <meta name="description" content="NomaEd is a free AI study planner for students. Generate study plans, take AI quizzes, track focus sessions, streaks and goals in one place.">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ url('/') }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="NomaEd: AI Study Planner for Students">
    <meta property="og:description" content="Plan smarter, quiz yourself with AI, and build study streaks.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">

    {{-- Paste your Google Search Console verification tag here --}}
    {{-- <meta name="google-site-verification" content="XXXX"> --}}

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebApplication",
      "name": "NomaEd",
      "applicationCategory": "EducationalApplication",
      "description": "AI-powered study planner, quiz generator and focus tracker for students.",
      "url": "{{ url('/') }}",
      "offers": { "@type": "Offer", "price": "0", "priceCurrency": "USD" }
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="guest-body">

    <header class="navbar">
        <img src="{{ asset('images/logo.png') }}" alt="NomaEd logo" class="logo-img" style="height:36px;">
        <div class="navbar-actions">
            <a href="{{ route('login') }}" class="navbar-link">Log in</a>
            <a href="{{ route('register') }}" class="btn" style="text-decoration:none; padding:10px 18px;">Get started free</a>
        </div>
    </header>

    <main class="guest-content" style="display:block;">
        <section style="text-align:center; padding:60px 0 40px;">
            <h1 style="font-size:42px; line-height:1.15; margin-bottom:16px;">
                The AI study planner<br>built for students
            </h1>
            <p style="color:var(--text-mid); font-size:17px; max-width:560px; margin:0 auto 28px;">
                Generate study plans for any goal, quiz yourself on any subject,
                and stay consistent with focus sessions, goals and streaks.
            </p>
            <a href="{{ route('register') }}" class="btn" style="text-decoration:none;">Start planning for free</a>
        </section>

        <section class="grid" style="grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:18px; margin-top:20px;">
            <article class="card">
                <h2 style="font-size:17px; margin-bottom:8px;">AI study plans</h2>
                <p style="color:var(--text-mid); font-size:14px;">Tell NomaEd your goal and time. Get a clear plan, from a 10-minute session to a multi-day schedule.</p>
            </article>
            <article class="card">
                <h2 style="font-size:17px; margin-bottom:8px;">AI quizzes</h2>
                <p style="color:var(--text-mid); font-size:14px;">Pick any subject and level. Get 10 questions and see the correct answers with short explanations.</p>
            </article>
            <article class="card">
                <h2 style="font-size:17px; margin-bottom:8px;">Focus timer</h2>
                <p style="color:var(--text-mid); font-size:14px;">Track study sessions with a distraction-free timer and see where your time goes.</p>
            </article>
            <article class="card">
                <h2 style="font-size:17px; margin-bottom:8px;">Goals and streaks</h2>
                <p style="color:var(--text-mid); font-size:14px;">Set daily and weekly targets, build streaks and unlock achievements as you improve.</p>
            </article>
        </section>
    </main>

    <footer class="site-footer">
        <span class="footer-copy">© {{ date('Y') }} NomaEd</span>
        <div class="footer-links">
            <a href="{{ route('login') }}">Log in</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </footer>

</body>
</html>