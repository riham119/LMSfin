<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Videos</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    background:#0b0615;
    color:white;
}

/* MAIN LAYOUT */
.container{
    display:flex;
    gap:35px; /* ⬅️ زدت المسافة بين الفيديو واليمين */
    padding:20px;
}

/* LEFT VIDEO */
.video-section{
    flex:2;
}

.video-box{
    width:100%;
    height:450px;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 0 30px rgba(168,85,247,0.25);
}

.video-box iframe{
    width:100%;
    height:100%;
    border:none;
}

/* TITLE */
.title{
    margin-top:12px;
    font-size:22px;
    font-weight:bold;
}

/* ===== VIDEO ACTION BAR (YouTube style) ===== */
.actions{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:12px;
    padding:10px 0;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

/* stats */
.stats{
    display:flex;
    gap:15px;
    font-size:14px;
    color:#ddd;
}

.stat{
    background:#1a0f2e;
    padding:6px 12px;
    border-radius:20px;
}

/* buttons */
.buttons{
    display:flex;
    gap:10px;
}

.btn{
    background:#1a0f2e;
    border:none;
    color:white;
    padding:6px 12px;
    border-radius:20px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#24123f;
}

/* RIGHT SIDEBAR */
.sidebar{
    flex:1;
    display:flex;
    flex-direction:column;
    gap:10px;
}

/* VIDEO CARD */
.card{
    display:flex;
    gap:10px;
    background:#1a0f2e;
    padding:10px;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s;
    align-items:center;
}

.card:hover{
    background:#24123f;
    transform:scale(1.03);
}

.card img{
    width:100px;
    height:70px;
    object-fit:cover;
    border-radius:8px;
}

.card-title{
    font-size:14px;
}
</style>
</head>

<body>

<div class="container">

<!-- LEFT -->
<div class="video-section">

    <div class="video-box">
        <iframe id="mainVideo"
        src="{{ $videos[0]->youtube_url }}"
        allowfullscreen></iframe>
    </div>

    <div class="title" id="videoTitle">
        {{ $videos[0]->title }}
    </div>

    <!-- 🔥 ACTION BAR -->
    <div class="actions">

        <!-- stats -->
        <div class="stats">
            <div class="stat">👁️ <span id="views">1200</span> views</div>
            <div class="stat">👍 <span id="likes">320</span></div>
        </div>

        <!-- buttons -->
        <div class="buttons">

            <button class="btn" onclick="likeVideo()">👍 Like</button>

            <button class="btn" onclick="saveVideo()">💾 Save</button>

            <button class="btn" onclick="shareVideo()">🔗 Share</button>

        </div>

    </div>

</div>

<!-- RIGHT -->
<div class="sidebar">

    @foreach($videos as $video)

    <div class="card"
    onclick="changeVideo('{{ $video->youtube_url }}','{{ $video->title }}')">

        <img src="{{ $video->thumbnail }}">

        <div class="card-title">
            {{ $video->title }}
        </div>

    </div>

    @endforeach

</div>

</div>

<script>

/* change video */
function changeVideo(url, title){
    document.getElementById("mainVideo").src = url;
    document.getElementById("videoTitle").innerText = title;
}

/* ===== JS DATA ===== */
let likes = 320;
let views = 1512;

/* increase views once */
views++;
document.getElementById("views").innerText = views;

/* LIKE */
function likeVideo(){
    likes++;
    document.getElementById("likes").innerText = likes;
}

/* SAVE (demo only) */
function saveVideo(){
    alert("Video saved ⭐");
}

/* SHARE */
function shareVideo(){
    navigator.clipboard.writeText(window.location.href);
    alert("Link copied 🔗");
}

</script>

</body>
</html>