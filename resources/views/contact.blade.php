<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Page</title>

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#140224;
    color:white;
    overflow-x:hidden;
    min-height:100vh;
}

/* BACKGROUND EFFECT */
body::before{
    content:"";
    position:fixed;
    inset:0;
    background:linear-gradient(180deg,#140224,#140224);
    z-index:-1;
}

.container{
    width:100%;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:40px 20px 0;
}

/* HEADER */
.header{
    text-align:center;
    margin-bottom:50px;
}

.header h1{
    font-size:42px;
    font-weight:bold;
    margin-bottom:15px;
}

.header p{
    font-size:14px;
    color:#c9b8df;
    max-width:700px;
    line-height:1.7;
}

/* MAIN CONTACT */
.contact-wrapper{
    width:100%;
    max-width:950px;
    display:grid;
    grid-template-columns:280px 1fr;
    gap:30px;
}

/* LEFT BOXES */
.contact-info{
    display:flex;
    flex-direction:column;
    gap:20px;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes floating{
    0%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(-6px);
    }
    100%{
        transform:translateY(0px);
    }
}

.info-box{
    background:#24103d;
    border:1px solid rgba(255,255,255,0.08);
    border-radius:16px;
    padding:14px;
    transition:0.4s;
    animation:fadeUp 0.8s ease;
    animation-fill-mode:both;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.info-box:hover{
    transform:translateY(-6px) scale(1.02);
    border-color:#a855f7;
}

.info-box i{
    animation:floating 3s ease-in-out infinite;
}

.info-box i{
    width:45px;
    height:45px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#9333ea,#ec4899);
    border-radius:15px;
    font-size:24px;
    margin-bottom:20px;
}

.info-box h3{
    margin-bottom:8px;
    font-size:15px;
}

.info-box p{
    font-size:13px;
    color:#cdbce4;
    line-height:1.7;
}

.social-icons{
    display:flex;
    gap:12px;
    margin-top:15px;
}

.social-icons a{
    width:42px;
    height:42px;
    background:#35185a;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-decoration:none;
    transition:0.4s;
    animation:fadeUp 0.8s ease;
    animation-fill-mode:both;
}

.social-icons a:hover{
    background:linear-gradient(135deg,#9333ea,#ec4899);
    transform:translateY(-3px);
}

/* CONTACT FORM */
.contact-form{
    animation:fadeUp 1s ease;
    background:#24103d;
    border-radius:22px;
    padding:28px;
    border:1px solid rgba(255,255,255,0.08);
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.input-box{
    display:flex;
    flex-direction:column;
}

.input-box label{
    margin-bottom:10px;
    color:#d8c7f1;
    font-size:14px;
}

.input-box input,
.input-box textarea{
    background:#321551;
    border:none;
    outline:none;
    padding:13px;
    border-radius:14px;
    color:white;
    font-size:14px;
    transition:0.3s;
}

.input-box input:focus,
.input-box textarea:focus{
    border:1px solid #c026d3;
    box-shadow:0 0 15px rgba(192,38,211,0.4);
}

.full{
    grid-column:1 / 3;
}

textarea{
    resize:none;
    height:140px;
}

.send-btn{
    margin-top:25px;
    width:100%;
    border:none;
    padding:18px;
    border-radius:14px;
    background:linear-gradient(90deg,#ec4899,#9333ea);
    color:white;
    font-size:17px;
    cursor:pointer;
    transition:0.4s;
    animation:fadeUp 0.8s ease;
    animation-fill-mode:both;
    font-weight:bold;
}

.send-btn:hover{
    transform:scale(1.02);
    opacity:0.9;
}

/* FAQ SECTION */
.faq-section{
    width:100%;
    max-width:750px;
    margin-top:100px;
    margin-bottom:70px;
}

.faq-title{
    text-align:center;
    margin-bottom:40px;
}

.faq-title h2{
    font-size:30px;
    margin-bottom:15px;
}

.faq-title p{
    color:#cdbce4;
}

.faq-box{
    animation:fadeUp 1s ease;
    background:#24103d;
    margin-bottom:18px;
    border-radius:15px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,0.08);
}

.faq-question{
    padding:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    cursor:pointer;
    transition:0.3s;
}

.faq-question:hover{
    background:#31154f;
}

.faq-question h3{
    font-size:14px;
}

.faq-question i{
    font-size:22px;
    transition:0.4s;
    animation:fadeUp 0.8s ease;
    animation-fill-mode:both;
}

.faq-answer{
    max-height:0;
    overflow:hidden;
    transition:0.5s;
    color:#d7c8ee;
    font-size:13px;
    padding:0 16px;
}

.faq-box.active .faq-answer{
    max-height:200px;
    padding:0 16px 16px;
}

.faq-box.active .faq-question i{
    transform:rotate(180deg);
}

/* FOOTER */
footer{
    width:100%;
    background:#1b082f;
    padding:45px 8%;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:40px;
}

.footer-logo h2{
    margin-bottom:15px;
}

.footer-logo p,
.footer-links a{
    color:#cbb9e5;
}

.footer-links h3{
    margin-bottom:20px;
}

.footer-links a{
    display:block;
    text-decoration:none;
    margin-bottom:12px;
    transition:0.3s;
}

.footer-links a:hover{
    color:#ec4899;
    transform:translateX(5px);
}

/* RESPONSIVE */
@media(max-width:950px){

.contact-wrapper{
    grid-template-columns:1fr;
}

.form-grid{
    grid-template-columns:1fr;
}

.full{
    grid-column:1;
}

.header h1{
    font-size:40px;
}

.faq-title h2{
    font-size:32px;
}

}
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Get in Touch</h1>
        <p>
            Have questions, feedback, or partnership inquiries?
            We would love to hear from you.
        </p>
    </div>

    <div class="contact-wrapper">

        <!-- LEFT SIDE -->
        <div class="contact-info">

            <div class="info-box">
                <i class="ri-mail-fill"></i>
                <h3>Email</h3>
                <p>skillforge@gmail.com</p>
            </div>

            <div class="info-box">
                <i class="ri-map-pin-fill"></i>
                <h3>Address</h3>
                <p>123 Learning Street, Casablanca, Morocco</p>
            </div>

            <div class="info-box">
                <i class="ri-phone-fill"></i>
                <h3>Phone</h3>
                <p>+212 600 123 457</p>
            </div>

            <div class="info-box">
                <h3>Follow Us</h3>

                <div class="social-icons">
                    <a href="#"><i class="ri-facebook-fill"></i></a>
                    <a href="#"><i class="ri-instagram-line"></i></a>
                    <a href="#"><i class="ri-twitter-x-line"></i></a>
                    <a href="#"><i class="ri-linkedin-fill"></i></a>
                </div>
            </div>

        </div>

        <!-- FORM -->
        <div class="contact-form">

            <div class="form-grid">

                <div class="input-box">
                    <label>Your Name</label>
                    <input type="text" placeholder="Enter your name">
                </div>

                <div class="input-box">
                    <label>Your Email</label>
                    <input type="email" placeholder="Enter your email">
                </div>

                <div class="input-box full">
                    <label>Subject</label>
                    <input type="text" placeholder="Write your subject">
                </div>

                <div class="input-box full">
                    <label>Message</label>
                    <textarea placeholder="Write your message..."></textarea>
                </div>

            </div>

            <button class="send-btn">Send Message</button>

        </div>

    </div>

    <!-- FAQ -->
    <div class="faq-section">

        <div class="faq-title">
            <h2>Frequently Asked Questions</h2>
            <p>Quick answers to common questions. Can't find what you need? Contact us above.</p>
        </div>

        <div class="faq-box">
            <div class="faq-question">
                <h3>Are all courses really free?</h3>
                <i class="ri-add-line"></i>
            </div>

            <div class="faq-answer">
                <p>
                    Many courses are completely free while premium courses offer advanced learning features.
                </p>
            </div>
        </div>

        <div class="faq-box">
            <div class="faq-question">
                <h3>Do I receive a certificate?</h3>
                <i class="ri-add-line"></i>
            </div>

            <div class="faq-answer">
                <p>
                    Yes, after completing a course you can receive a certificate.
                </p>
            </div>
        </div>

        <div class="faq-box">
            <div class="faq-question">
                <h3>Can I download videos for offline learning?</h3>
                <i class="ri-add-line"></i>
            </div>

            <div class="faq-answer">
                <p>
                    Some premium courses allow offline downloads inside the platform.
                </p>
            </div>
        </div>

        <div class="faq-box">
            <div class="faq-question">
                <h3>How often are new courses added?</h3>
                <i class="ri-add-line"></i>
            </div>

            <div class="faq-answer">
                <p>
                    New courses are added weekly to keep the platform updated.
                </p>
            </div>
        </div>

    </div>

</div>

<!-- FOOTER -->
<footer>

    <div class="footer-logo">
        <h2>SkillForge</h2>
        <p>
            Empowering learners worldwide with modern education and interactive platforms.
        </p>
    </div>

    <div class="footer-links">
        <h3>Platform</h3>
        <a href="#">Browse Courses</a>
        <a href="#">Video Library</a>
        <a href="#">Instructors</a>
    </div>

    <div class="footer-links">
        <h3>Company</h3>
        <a href="#">About Us</a>
        <a href="#">Contact</a>
        <a href="#">Careers</a>
    </div>

    <div class="footer-links">
        <h3>Resources</h3>
        <a href="#">Blog</a>
        <a href="#">Help Center</a>
        <a href="#">Community</a>
    </div>

</footer>

<script>

// FAQ
const faqBoxes = document.querySelectorAll('.faq-box');

faqBoxes.forEach(box => {

    const question = box.querySelector('.faq-question');
    const icon = box.querySelector('i');

    question.addEventListener('click', () => {

        faqBoxes.forEach(item => {

            if(item !== box){
                item.classList.remove('active');
                item.querySelector('i').className = 'ri-add-line';
            }

        });

        box.classList.toggle('active');

        if(box.classList.contains('active')){
            icon.className = 'ri-subtract-line';
        }
        else{
            icon.className = 'ri-add-line';
        }

    });

});


// BUTTON EFFECT
const button = document.querySelector('.send-btn');

button.addEventListener('mousemove', e => {

    const x = e.offsetX;
    const y = e.offsetY;

    button.style.background =
    `radial-gradient(circle at ${x}px ${y}px,#ff4fd8,#7c3aed)`;

});

button.addEventListener('mouseleave', () => {

    button.style.background =
    'linear-gradient(90deg,#ec4899,#9333ea)';

});


// SCROLL ANIMATION
const animatedElements =
document.querySelectorAll('.info-box,.contact-form,.faq-box');

animatedElements.forEach(el => {

   el.style.opacity = '0';
    el.style.transition = '0.8s';

});

window.addEventListener('scroll', () => {

    animatedElements.forEach(el => {

        const position = el.getBoundingClientRect().top;
        const screenPosition = window.innerHeight / 1.2;

        if(position < screenPosition){

            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';

        }

    });

});

</script>

</body>
</html>

