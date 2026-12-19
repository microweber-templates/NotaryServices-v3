<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;700&family=Source+Sans+3:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/notary.css') }}">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
    <style>
        .wordmark {
            color: rgb(189, 151, 0);
            font-family: Archivo, "Source Sans 3", sans-serif;
            font-size: 39px;
            font-weight: 400;
            line-height: 42px;
            white-space: nowrap;
        }
        .site-header { height: 105px; box-sizing: border-box; }
        .site-header .wrap {
            width: 100%;
            max-width: none;
            margin: 0;
            height: 100%;
            min-height: 0;
            padding: 0 104px 0 80px;
            box-sizing: border-box;
        }
        .book {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 254px;
            width: 254px;
            font-weight: 400;
            font-size: 16px;
            line-height: 24px;
            padding: 0;
            border-radius: 1px;
            white-space: nowrap;
            height: 50px;
            box-sizing: border-box;
        }
        .hero { position: relative; height: 800px; overflow: hidden; }
        .hero-bg {
            position: absolute; inset: 0;
            background: url("{{ template_asset('img/content/notary-header3.jpg') }}") center/cover no-repeat;
        }
        .hero-overlay { position: absolute; inset: 0; background: rgba(0, 0, 0, 0.376); }
        .hero-chevron {
            position: absolute; left: 50%; bottom: 48px; transform: translateX(-50%);
            z-index: 1; color: rgb(244, 162, 97); line-height: 0;
            width: 56px; height: 49px; box-sizing: border-box;
            border: 1px solid rgb(244, 162, 97);
            display: flex; align-items: center; justify-content: center;
            background: transparent;
        }
        .hero-chevron svg { width: 24px; height: 24px; display: block; }
        .firm { text-align: left; }
        .firm .wrap { width: 100%; max-width: none; margin: 0; padding-left: 261px; box-sizing: border-box; }
        .firm h1 {
            width: 719px;
            max-width: 100%;
            margin: 0 0 18px;
            font-family: Archivo, "Source Sans 3", sans-serif;
            font-size: 44px;
            font-weight: 400;
            line-height: 66px;
            text-align: left;
            color: rgb(0, 0, 0);
        }
        .firm h1 b {
            font-family: Archivo, "Source Sans 3", sans-serif;
            font-size: 44px;
            font-weight: 600;
            line-height: 66px;
            color: rgb(0, 0, 0);
        }
        .firm p { margin: 0; max-width: 714px; text-align: left; }
        .services { background: rgb(235, 235, 235); }
        .services h2 { font-family: Archivo, "Source Sans 3", sans-serif; font-size: 64px; font-weight: 400; line-height: 96px; }
        .appointment h2 { font-family: Archivo, "Source Sans 3", sans-serif; font-size: 52px; font-weight: 400; line-height: 78px; }
        .facts { grid-template-columns: 1fr 1fr; }
        .facts article { display: flex; align-items: center; gap: 15px; background: rgb(244, 244, 244); border-radius: 0; padding: 30px; }
        .facts h3 { margin: 0 0 5px; font-size: 32px; font-weight: 400; line-height: 48px; font-family: Archivo, "Source Sans 3", sans-serif; }
        .ico {
            width: 56px; height: 56px; flex: 0 0 56px; border-radius: 50%;
            background: rgb(244, 162, 97); color: #fff;
            display: flex; align-items: center; justify-content: center;
        }
        .ico svg { width: 24px; height: 24px; display: block; }
        .ico .mw-micon-Map2,
        .ico .mw-micon-Network,
        .ico .mw-micon-Map2:before,
        .ico .mw-micon-Network:before {
            font-family: icomoon;
            font-style: normal;
            font-weight: normal;
            font-size: 24px;
            line-height: 1;
            color: #fff;
        }
        .map { height: 400px; border-radius: 0; margin: 0 0 8px; }
        form label { display: block; font-size: 16px; font-weight: 400; margin: 16px 0; }
        form .pair { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        form button { font-weight: 400; height: 50px; border-radius: 1px; background: rgb(189, 151, 0); }
        .site-footer { background: rgb(51, 51, 51); color: #fff; padding: 50px 80px 32px; text-align: left; }
        .foot-grid { display: grid; grid-template-columns: 1.35fr 1.05fr 0.9fr; column-gap: 24px; }
        .site-footer p, .site-footer a, .site-footer li, .site-footer small { color: #fff; }
        .site-footer .foot-title { margin: 0 0 16px; font-size: 16px; font-weight: 700; line-height: 24px; }
        .site-footer p { margin: 0 0 16px; font-size: 16px; font-weight: 400; line-height: 24px; }
        .site-footer ul { display: flex; gap: 0; list-style: none; margin: 16px 0; padding: 0; }
        .foot-nav a { display: block; padding: 8px 16px 8px 0; font-weight: 400; }
        .foot-nav a:first-child { font-weight: 700; }
        .foot-social { gap: 12px; }
        .foot-social a { display: inline-flex; color: #fff; padding: 0; }
        .foot-social svg { width: 24px; height: 24px; display: block; fill: currentColor; }
        .site-footer small { display: block; margin-top: 16px; font-size: 16px; text-align: left; }
        @media (max-width: 800px) {
            .site-header, .site-header .wrap { height: 138px; }
            .site-header .wrap { align-items: flex-start; padding: 35px 16px 0 38px; }
            .wordmark { font-size: 39px; font-weight: 400; white-space: nowrap; }
            a.book { display: none; }
            .hero { height: 744px; }
            .firm .wrap { padding-left: 12px; padding-right: 12px; }
            .firm h1, .firm h1 b, .firm p { width: auto; max-width: none; }
            .firm h1, .firm h1 b { font-size: 23.14px; line-height: 1.45; }
            .services h2 { font-size: 27.85px; line-height: 1.5; }
            .appointment h2 { font-size: 24.71px; line-height: 1.5; }
            .facts { grid-template-columns: 1fr; }
            .facts h3 { font-size: 21.57px; line-height: 1.5; }
            form .pair { grid-template-columns: 1fr; }
            .site-footer { padding: 50px 20px 24px; text-align: center; }
            .foot-grid { grid-template-columns: 1fr; }
            .site-footer ul { flex-wrap: wrap; justify-content: center; }
            .site-footer small { text-align: center; }
        }
        #to-top {
            position: fixed;
            right: 30px;
            bottom: 70px;
            z-index: 99;
            display: none;
            width: 48px;
            height: 48px;
            box-sizing: border-box;
            padding: 12px 15px;
            margin: 0;
            border: none;
            border-radius: 0;
            background: rgb(189, 151, 0);
            color: rgb(255, 255, 255);
            opacity: 0.4;
            cursor: pointer;
            line-height: 24px;
            font-size: 16px;
            text-align: center;
        }
        #to-top .mdi,
        #to-top .mdi:before {
            font-family: "Material Design Icons";
            font-style: normal;
            font-weight: normal;
            font-size: 18px;
            line-height: 1;
            color: rgb(255, 255, 255);
        }
        @media (max-width: 700px) {
            #to-top { display: none !important; }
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
                <h1><b>Our Notary Public firm has been providing trusted Public Notary services for private and commercial clients in Sofia, Bulgaria part of the European Union with more than 10 years of experience.</b></h1>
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
                <iframe class="map" title="Map" src="https://maps.google.com/maps?q=One+Infinite+Loop%2C+Cupertino%2C+CA+95014%2C+United+States&amp;z=14&amp;t=roadmap&amp;output=embed"></iframe>
                <div class="facts">
                    <article>
                        <span class="ico" aria-hidden="true"><i class="mw-micon-Map2"></i></span>
                        <div>
                            <h3>Our Address</h3>
                            <p>A108 Adam Street, New York, NY 535022</p>
                        </div>
                    </article>
                    <article>
                        <span class="ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5L4 8V6l8 5 8-5z"></path></svg></span>
                        <div>
                            <h3>Email Us</h3>
                            <p>{{ 'contact@example.com' }}</p>
                        </div>
                    </article>
                    <article>
                        <span class="ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .57 3.6 1 1 0 0 1-.25 1z"></path></svg></span>
                        <div>
                            <h3>Call Us</h3>
                            <p>+1 5589 55488 55</p>
                        </div>
                    </article>
                    <article>
                        <span class="ico" aria-hidden="true"><i class="mw-micon-Network"></i></span>
                        <div>
                            <h3>Opening Hours</h3>
                            <p>Mon-Sat: 11AM - 23PM;<br>Sunday: Closed</p>
                        </div>
                    </article>
                </div>
                <form action="#" method="post" onsubmit="return false">
                    <label class="wide">Full Name
                        <input type="text" name="name" placeholder="Full Name">
                    </label>
                    <label class="wide">Email
                        <input type="email" name="email" placeholder="Email">
                    </label>
                    <div class="pair wide">
                        <label>Date *
                            <input type="text" name="date" placeholder="Date">
                        </label>
                        <label>Time *
                            <input type="text" name="time" placeholder="Time">
                        </label>
                    </div>
                    <label class="wide">Comment
                        <textarea name="comment" rows="4" placeholder="Comment"></textarea>
                    </label>
                    <button type="submit">Send</button>
                </form>
            </div>
        </section>
    </main>
    <footer class="site-footer">
        <div class="foot-grid">
            <div>
                <p class="foot-title">Website Builder and CMS</p>
                <p>Microweber is a website builder and content management system of new generation.</p>
                <ul class="foot-nav">
                    <li><a href="#top">Home</a></li>
                    <li><a href="#services">Blog</a></li>
                    <li><a href="#services">Shop</a></li>
                    <li><a href="#appointment">Contact us</a></li>
                </ul>
            </div>
            <div>
                <p>Phone</p>
                <p>123-456-7890</p>
                <p>Email</p>
                <p><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                <p>Social</p>
                <ul class="foot-social">
                    <li><a href="https://facebook.com" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"></path></svg></a></li>
                    <li><a href="https://twitter.com" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5a3.3 3.3 0 0 0 1.4-1.8 6.5 6.5 0 0 1-2.1.8 3.3 3.3 0 0 0-5.6 3 9.3 9.3 0 0 1-6.8-3.4 3.3 3.3 0 0 0 1 4.4 3.3 3.3 0 0 1-1.5-.4v.1a3.3 3.3 0 0 0 2.6 3.2 3.3 3.3 0 0 1-1.5.1 3.3 3.3 0 0 0 3.1 2.3A6.6 6.6 0 0 1 4 17.5a9.3 9.3 0 0 0 5 1.5c6 0 9.3-5 9.3-9.3v-.4A6.6 6.6 0 0 0 20 7.4z"></path></svg></a></li>
                    <li><a href="https://linkedin.com" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9H4V20h2.5zM5.2 4A1.6 1.6 0 1 0 5.2 7.2 1.6 1.6 0 0 0 5.2 4zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6a2.1 2.1 0 0 0-2 1.4 2.6 2.6 0 0 0-.1 1v5.8H11V9h2.4v1.5a3.4 3.4 0 0 1 3.1-1.7c2.2 0 3.5 1.4 3.5 4.5z"></path></svg></a></li>
                </ul>
            </div>
            <div>
                <p>California</p>
                <p>21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                <p>New York</p>
                <p>74 Howell Islands Suite 834 Rochester, NY</p>
            </div>
        </div>
        <small>© All Rights Reserved.</small>
    </footer>
    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Up"><i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i></button>
    <script>
        (function () {
            var btn = document.getElementById('to-top');
            if (!btn) return;
            var paint = function () {
                if (window.innerWidth <= 700) return;
                btn.style.display = window.scrollY > 0 ? 'block' : 'none';
            };
            document.addEventListener('scroll', paint, { passive: true });
            btn.addEventListener('click', function () {
                document.documentElement.style.scrollBehavior = 'auto';
                window.scrollTo(0, 0);
            });
        })();
    </script>
</body>
</html>
