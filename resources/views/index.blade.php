<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;700&family=Source+Sans+3:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/notary.css') }}">
    <style>
        .wordmark {
            color: rgb(189, 151, 0);
            font-family: Archivo, "Source Sans 3", sans-serif;
            font-size: 39px;
            font-weight: 400;
            line-height: 58.5px;
            white-space: nowrap;
        }
        .book {
            font-weight: 400;
            font-size: 16px;
            line-height: 24px;
            padding: 12px 55px;
            border-radius: 1px;
            white-space: nowrap;
            height: 50px;
        }
        .hero { position: relative; height: 800px; overflow: hidden; }
        .hero-bg {
            position: absolute; inset: 0;
            background: url("{{ template_asset('img/content/notary-header3.jpg') }}") center/cover no-repeat;
        }
        .hero-overlay { position: absolute; inset: 0; background: rgba(0, 0, 0, 0.376); }
        .hero-chevron {
            position: absolute; left: 50%; bottom: 60px; transform: translateX(-50%);
            z-index: 1; color: rgb(244, 162, 97); line-height: 0;
        }
        .hero-chevron svg { width: 24px; height: 24px; display: block; }
        .firm h1 { font-size: 44px; font-weight: 400; line-height: 1.35; }
        .services h2 { font-size: 64px; font-weight: 400; line-height: 96px; }
        .site-footer { background: rgb(51, 51, 51); color: #fff; padding: 48px 75px 32px; }
        .site-footer p, .site-footer a, .site-footer li, .site-footer small { color: #fff; }
        .site-footer .foot-title { margin: 0 0 8px; font-size: 20px; }
        .site-footer p { margin: 0 0 8px; }
        .site-footer ul { display: flex; gap: 16px; list-style: none; margin: 16px 0; padding: 0; }
        .site-footer small { display: block; margin-top: 16px; }
        @media (max-width: 800px) {
            .wordmark { font-size: 39px; font-weight: 400; white-space: nowrap; }
            a.book { display: none; }
            .site-footer { padding: 36px 18px 24px; }
            .site-footer ul { flex-wrap: wrap; }
            .services h2 { line-height: 1.2; }
        }
    </style>
</head>
<body class="NotaryServices">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">Notary Services</a>
            <a class="book" href="#appointment">Book an apointment</a>
        </div>
    </header>

    <main id="top">
        <section class="hero" aria-label="Meeting room">
            <div class="hero-bg"></div>
            <div class="hero-overlay"></div>
            <a class="hero-chevron" href="#firm" aria-label="Down">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </section>

        <section class="firm" id="firm">
            <div class="wrap">
                <h1>Our Notary Public firm has been providing trusted Public Notary services for private and commercial clients in Sofia, Bulgaria part of the European Union with more than 10 years of experience.</h1>
                <p>Our work concerning legalisation involves, identifying potential requirements of the jurisdiction to which you are sending your documents and making you aware of this. We have experience in dealing with many different types of documents going to various countries and we are happy to guide you as to the usual norms for any specific territory.</p>
            </div>
        </section>

        <section class="services" id="services">
            <div class="wrap grid">
                <img class="portrait" src="{{ template_asset('img/content/yonarousby-1600jpg.jpg') }}" alt="Notary in a suit">
                <div>
                    <h2>Our services</h2>
                    <p class="fee">Our minimum fee for notarial work is £40.</p>
                    <p class="fee">More complex arrangements may be charged out at an hourly rate.</p>
                    <ul>
                        <li>Document confirmation and legalization</li>
                        <li>Providing notarial certificate attesting the authenticity of documents and signatures</li>
                        <li>The Apostille is a certificate attached to a document to verify the signature of a notary public or other public official.</li>
                        <li>Many states in the Middle East ask for Foreign and Commonwealth Office and consular legalisation and most operate a system in which document must be left for at least a day or more with the consulate before it can be returned.</li>
                        <li>Legalisation at Foreign and Commonwealth Office and at foreign consulates and embassies</li>
                        <li>Verify education certificates/professional qualifications for emigration or working overseas</li>
                        <li>Many states in the Middle East ask for Foreign and Commonwealth Office and consular legalisation and most operate a system in which document must be left for at least a day or more with the consulate before it can be returned.</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="appointment" id="appointment">
            <div class="wrap">
                <h2>Book an appointment</h2>
                <p class="intro">Priority is given to visitors who have arranged an appointment.<br>Fill the form, and our secretary will contact you to confirm.</p>
                <div class="facts">
                    <article>
                        <h3>Our Address</h3>
                        <p>A108 Adam Street, New York, NY 535022</p>
                    </article>
                    <article>
                        <h3>Email Us</h3>
                        <p>{{ 'contact@example.com' }}</p>
                    </article>
                    <article>
                        <h3>Call Us</h3>
                        <p>+1 5589 55488 55</p>
                    </article>
                    <article>
                        <h3>Opening Hours</h3>
                        <p>Mon-Sat: 11AM - 23PM;<br>Sunday: Closed</p>
                    </article>
                </div>
                <iframe class="map" title="Map" src="https://maps.google.com/maps?q=1+Infinite+Loop+in+Cupertino%2C+California%2C+United+States.&amp;z=17&amp;t=roadmap&amp;output=embed"></iframe>
                <form action="#" method="post" onsubmit="return false">
                    <input class="wide" type="text" name="name" placeholder="Full Name">
                    <input class="wide" type="email" name="email" placeholder="Email">
                    <input type="text" name="nights" placeholder="How many nights?">
                    <input type="text" name="guests" placeholder="How many guests?">
                    <input type="date" name="from" placeholder="From" aria-label="From">
                    <input type="date" name="to" placeholder="To" aria-label="To">
                    <textarea class="wide" name="comment" rows="4" placeholder="Comment"></textarea>
                    <button type="submit">Send Message</button>
                </form>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <p class="foot-title">Website Builder and CMS</p>
        <p>Microweber is a website builder and content management system of new generation.</p>
        <ul>
            <li><a href="#top">Home</a></li>
            <li><a href="#services">Blog</a></li>
            <li><a href="#services">Shop</a></li>
            <li><a href="#appointment">Contact us</a></li>
        </ul>
        <p>Phone 123-456-7890</p>
        <p>Email mail@yourcompany.com</p>
        <p>California 21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
        <p>New York 74 Howell Islands Suite 834 Rochester, NY</p>
        <small>© All Rights Reserved.</small>
    </footer>
</body>
</html>
