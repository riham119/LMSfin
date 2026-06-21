
<!-- resources/views/video.blade.php -->

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SkillForge Video Player</title>

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css" rel="stylesheet">

<style>

:root{
    --bg:#0b0714;
    --card:#151020;
    --purple:#8b5cf6;
    --purple2:#a855f7;
    --text:#ffffff;
    --gray:#9ca3af;
    --border:rgba(139,92,246,.15);
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:var(--bg);
    color:white;
}

.page{
    width:100%;
    min-height:100vh;
    padding:30px;
}

/* BACK */

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:#c4b5fd;
    text-decoration:none;
    margin-bottom:20px;
}

/* LAYOUT */

.layout{
    display:grid;
    grid-template-columns:1.7fr .9fr;
    gap:24px;
}

/* VIDEO */

.video-box{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:18px;
    overflow:hidden;
}

.video-wrapper{
    position:relative;
    width:100%;
    padding-top:56.25%;
}

.video-wrapper iframe{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    border:none;
}

/* VIDEO INFO */

.video-info{
    padding:24px;
}

.lesson-tag{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:rgba(139,92,246,.12);
    color:#c4b5fd;
    padding:8px 14px;
    border-radius:999px;
    margin-bottom:18px;
    font-size:13px;
}

.video-title{
    font-size:30px;
    font-weight:700;
    margin-bottom:14px;
}

.video-desc{
    color:var(--gray);
    line-height:1.7;
    margin-bottom:24px;
}

/* STATS */

.stats{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
    margin-bottom:24px;
}

.stat{
    display:flex;
    align-items:center;
    gap:8px;
    background:#1c132a;
    padding:8px 14px;
    border-radius:999px;
    color:#ddd;
    font-size:14px;
}

/* BUTTONS */

.video-actions{
    display:flex;
    gap:12px;
}

.btn{
    border:none;
    padding:12px 20px;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    transition:.3s;
}

.btn-primary{
    background:linear-gradient(135deg,var(--purple),var(--purple2));
    color:white;
}

.btn-secondary{
    background:#1d1630;
    color:white;
}

.btn:hover{
    transform:translateY(-2px);
}

/* SIDEBAR */

.sidebar{
    
    position:sticky;
    top:20px;
    align-self:start;
}

/* TOP */

.sidebar-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.sidebar-top h3{
    font-size:22px;
}

.qsm-btn{
    display:flex;
    align-items:center;
    gap:10px;
    border:none;
    background:#1b1329;
    color:#9ca3af;
    padding:14px 22px;
    border-radius:14px;
    cursor:pointer;
    font-size:16px;
    font-weight:700;
    transition:.3s;
}

.qsm-btn:hover{
    background:#2a1d40;
    color:white;
}

/* PROGRESS */

.progress-bar{
    width:100%;
    height:8px;
    background:#241a35;
    border-radius:999px;
    overflow:hidden;
    margin-bottom:18px;
}

.progress-fill{
    width:25%;
    height:100%;
    background:linear-gradient(90deg,var(--purple),var(--purple2));
    transition:.4s;
}

/* LESSONS */

.lessons{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.lesson{
    display:flex;
    gap:14px;
    padding:16px;
    border-radius:16px;
    background:#151020;
    border:1px solid transparent;
    cursor:pointer;
    transition:.3s;
}

.lesson:hover{
    background:#1c132a;
}

.lesson.active{
    background:#261a3f;
    border:1px solid rgba(139,92,246,.2);
}

.lesson-icon{
    min-width:42px;
    height:42px;
    border-radius:50%;
    background:rgba(139,92,246,.18);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#c4b5fd;
}

.lesson-content h4{
    font-size:14px;
    margin-bottom:4px;
}

.lesson-content p{
    color:var(--gray);
    font-size:12px;
}

/* COMMENTS */

.comments-section{
    margin-top:28px;
}

.comment-form{
    background:var(--card);
    border-radius:18px;
    padding:20px;
    border:1px solid var(--border);
}

.comment-input{
    width:100%;
    min-height:120px;
    background:#100b18;
    border:none;
    outline:none;
    border-radius:14px;
    padding:18px;
    color:white;
    resize:none;
}

.comment-bottom{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:14px;
}

.char-count{
    color:var(--gray);
}

/* RESPONSIVE */

@media(max-width:1000px){

    .layout{
       display:grid;
    grid-template-columns:minmax(0,1.7fr) 0.9fr;
    gap:24px;
    align-items:start;
    }

    .sidebar{
        position:relative;
    }
 }

.comment small{
    display:block;
    color:#aaa;
    font-size:12px;
    margin-bottom:5px;
}


.comment{
    background:#1a1226;
    padding:15px;
    margin-top:10px;
    border-radius:12px;
    color:white;
}

.comment button{
    background:none;
    border:none;
    color:#ff4d6d;
    cursor:pointer;
}

.stat i,
.btn i{
    margin-right:8px;
    font-size:18px;
    vertical-align:middle;
    transition: 0.3s;
    cursor: pointer;
}

.btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
}

.stats{
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.stat{
    display: flex;
    align-items: center;
    gap: 8px;
}
.stat i:hover{
    color:  rgba(139,92,246,.2);
}

/* أيقونات الأزرار */
.btn:hover i{
    color: #ffffff;
}

</style>
</head>

<body>

<div class="page">


<a href="{{ route('cours')}}" class="back-btn">
    <i class="ri-arrow-left-line"></i> Back to Home
</a>

<div class="layout">

    <!-- LEFT -->

    <div>

        <div class="video-box">

            <div class="video-wrapper">

                <iframe
    id="mainVideo"
    src="{{ optional($videos->first())->youtube_url }}"
    allowfullscreen>
</iframe>

            </div>

            <div class="video-info">

                <div class="lesson-tag">
                    <i class="ri-play-circle-fill"></i>
                    Lesson 1 of {{ count($videos) }}
                </div>

                <h1>
   {{ optional($videos->first())->title }}
</h1>

                <p>
    {{ optional($videos->first())->description }}
</p>

                <!-- STATS -->

               <div class="stats">

    <div class="stat">
        <i class="ri-eye-line"></i>
        1200 Views
    </div>

    <div class="stat">
        <i class="ri-thumb-up-line"></i>
        <span id="likes">320</span>
    </div>

    <div class="stat">
        <i class="ri-time-line"></i>
        {{ $videos->first()->duration ?? 'N/A' }}
    </div>

</div>
                <!-- BUTTONS -->

                <div class="video-actions">

                    
                    <button class="btn btn-primary" onclick="likeVideo()">
    <i class="ri-thumb-up-fill"></i>
    Like
</button>

<button class="btn btn-secondary" onclick="saveVideo()">
    <i class="ri-bookmark-fill"></i>
    Save
</button>

<button class="btn btn-secondary" onclick="shareVideo()">
    <i class="ri-share-forward-fill"></i>
    Share
</button>
                </div>

            </div>

        </div>

<!-- COMMENTS -->

<div class="comments-section">

    <div class="comment-form">

        <textarea
        class="comment-input"
        id="commentInput"
        placeholder="Write a comment..."></textarea>

        <div class="comment-bottom">

            <div class="char-count">
                <span id="count">0</span>/500
            </div>

            <button class="btn btn-primary" id="postBtn">
                Post Comment
            </button>

        </div>

    </div>

    <!-- هنا التعليقات غادي يتعرضو -->
    <div id="commentsList"></div>

</div>

</div>

    <!-- RIGHT -->

    <div class="sidebar">

        <div class="sidebar-top">

            <h3>Course Content</h3>

            
                
        

        </div>

        <!-- PROGRESS -->

        <div class="progress-bar">
            <div class="progress-fill"
            id="progressFill"></div>
        </div>

        <!-- LESSONS -->

        <div class="lessons">

       @foreach($videos as $index => $video)

            <div class="lesson"
     data-url="{{ $video->youtube_url }}"
     data-title="{{ $video->title }}"
     data-desc="{{ $video->description }}"
     data-duration="{{ $video->duration ?? 'N/A' }}"
     data-index="{{ $index }}">

                <div class="lesson-icon">
                    <i class="ri-play-fill"></i>
                </div>

                <div class="lesson-content">

                    <h4>
                        {{ $video->title }}
                    </h4>

                    <p>
                        Lesson {{ $index + 1 }}
                        •
                        {{ $video->duration ?? 'N/A' }}
                    </p>

                </div>

            </div>

        @endforeach
        </div>

    </div>

</div>

</div>
<script>

/* =========================
   STATE
========================= */

let likes = 320;

/* =========================
   ELEMENTS
========================= */

const mainVideo = document.getElementById("mainVideo");
const commentInput = document.getElementById("commentInput");
const count = document.getElementById("count");
const commentsList = document.getElementById("commentsList");
const progressFill = document.getElementById("progressFill");

/* =========================
   CHANGE VIDEO (SIDEBAR CLICK)
========================= */

document.querySelectorAll(".lesson").forEach((item) => {

    item.addEventListener("click", function () {

        const url = this.dataset.url;
        const title = this.dataset.title;
        const desc = this.dataset.desc;
        const duration = this.dataset.duration;
        const index = parseInt(this.dataset.index);

        // UPDATE VIDEO
        if (mainVideo) {
            mainVideo.src = url;
        }

        // UPDATE TITLE / DESC ONLY IF EXISTS
        const titleEl = document.getElementById("videoTitle");
        const descEl = document.getElementById("videoDesc");

        if (titleEl) titleEl.innerText = title;
        if (descEl) descEl.innerText = desc;

        // UPDATE LESSON TAG
        const lessonTag = document.querySelector(".lesson-tag");
        if (lessonTag) {
            lessonTag.innerHTML = `
                <i class="ri-play-circle-fill"></i>
                Lesson ${index + 1}
            `;
        }

        // UPDATE DURATION (SAFE)
        const statEls = document.querySelectorAll(".stat");
        if (statEls.length > 2) {
            statEls[2].innerHTML = `⏱️ ${duration}`;
        }

        // ACTIVE CLASS
        document.querySelectorAll(".lesson").forEach(el => {
            el.classList.remove("active");
        });

        this.classList.add("active");

        // PROGRESS BAR
        const lessons = document.querySelectorAll(".lesson");
        const progress = ((index + 1) / lessons.length) * 100;

        if (progressFill) {
            progressFill.style.width = progress + "%";
        }
    });

});

/* =========================
   COMMENTS INPUT COUNTER
========================= */

if (commentInput && count) {
    commentInput.addEventListener("input", () => {
        count.textContent = commentInput.value.length;
    });
}

/* =========================
   LIKE VIDEO
========================= */

function likeVideo() {
    likes++;
    document.getElementById("likes").innerText = likes;
}

/* =========================
   SAVE VIDEO
========================= */

function saveVideo() {
    alert("Video saved ⭐");
}

/* =========================
   SHARE VIDEO
========================= */

function shareVideo() {
    navigator.clipboard.writeText(window.location.href);
    alert("Link copied 🔗");
}

/* =========================
   LOAD COMMENTS
========================= */

function loadComments() {

    fetch('/comments')
        .then(res => res.json())
        .then(data => {

            let html = "";

            data.forEach(c => {
                html += `
                    <div class="comment">
                        <b>${c.name}</b>
                        <small>${new Date(c.created_at).toLocaleString()}</small>
                        <p>${c.comment}</p>

                        <button onclick="likeComment(${c.id})">
                            ❤️ ${c.likes}
                        </button>
                    </div>
                `;
            });

            if (commentsList) {
                commentsList.innerHTML = html;
            }
        });
}

/* =========================
   POST COMMENT
========================= */

const postBtn = document.getElementById("postBtn");

if (postBtn) {
    postBtn.addEventListener("click", () => {

        const text = commentInput.value.trim();

        if (!text) return;

        fetch('/comments', {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                name: "Hajar",
                comment: text
            })
        })
        .then(() => {
            commentInput.value = "";
            loadComments();
        });

    });
}

/* =========================
   LIKE COMMENT
========================= */

function likeComment(id) {
    fetch('/comments/like/' + id, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        }
    })
    .then(() => loadComments());
}

/* =========================
   INIT
========================= */

loadComments();

</script>

</body>
</html>