<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notary Services</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/notary.css') }}">
</head>
<body class="NotaryServices">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">Notary Services</a>
            <a class="book" href="#appointment">Book an appointment</a>
        </div>
    </header>

    <main id="top">
        <img class="room" src="{{ template_asset('img/content/otary-header3jpg.jpg') }}" alt="Meeting room">

        <section class="firm">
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
</body>
</html>
