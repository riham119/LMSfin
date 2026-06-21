<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduLearn Auth UI</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: "Poppins", sans-serif;
}

body{
    min-height:100vh;
    background: radial-gradient(circle at top, #3a1c5c, #120a1f);
    display:flex;
    justify-content:center;
    align-items:center;
    color:#fff;
}

/* container */
.container{

width:750px;
    max-width:90%;
    border-radius:25px;
    
    
    background: rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:20px;
    backdrop-filter: blur(20px);
    display:flex;
    overflow:hidden;

}

/* left side */
.left{
    flex:1;
    padding:30px;
    background: rgba(255,255,255,0.03);
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:bold;
    font-size:18px;
}

.logo span{
    background:#8b5cf6;
    padding:8px;
    border-radius:10px;
}

.illustration{
    margin-top:30px;
    background:#1b1230;
    border-radius:15px;
    height:250px;
    display:flex;
    justify-content:center;
    align-items:center;
    color:#aaa;
}

.testimonial{
    margin-top:20px;
    background: rgba(255,255,255,0.05);
    padding:15px;
    border-radius:15px;
    font-size:13px;
    color:#ccc;
}

/* right side */
.right{
    flex:1;
    padding:30px;
}

.title{
    font-size:24px;
    font-weight:bold;
    margin-bottom:5px;
}

.subtitle{
    font-size:13px;
    color:#bbb;
    margin-bottom:20px;
}

/* inputs */
.input-group{
    margin-bottom:15px;
}

label{
    font-size:12px;
    color:#ccc;
}

input{
    width:100%;
    padding:12px;
    margin-top:5px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.05);
    color:#fff;
    outline:none;
}

input::placeholder{
    color:#aaa;
}

/* button */
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background: linear-gradient(90deg,#8b5cf6,#a855f7);
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
}

.btn:hover{
    opacity:0.9;
}

/* social */
.social{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.social button{
    flex:1;
    padding:10px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.05);
    color:#fff;
    cursor:pointer;
}

/* switch */
.switch{
    margin-top:15px;
    font-size:13px;
    color:#aaa;
}

.switch a{
    color:#a855f7;
    text-decoration:none;
}

/* hide pages */
.hidden{
    display:none;
}

/* nav */
.nav{
    position:absolute;
    top:20px;
    right:40px;
}

.nav button{
    background:transparent;
    border:none;
    color:#ddd;
    margin-left:15px;
    cursor:pointer;
}

.nav .active{
    background:#a855f7;
    padding:8px 15px;
    border-radius:20px;
    color:white;
}
.illustration img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:15px;
}
</style>
</head>

<body>

<div class="nav">
    <button class="active">Sign In</button>

    

    
    <a href="{{ route('cours') }}">
    <button>Get Started</button>
</a>
</div>

<form class="container" method="POST" action="/loginUser">
    @csrf

    <div class="left">
        <div class="logo"> CodeMaster </div>

        <div class="illustration">
            <img src="https://media.istockphoto.com/id/2180206266/photo/online-education-concept-e-learning-or-e-library.jpg" alt="Education">
        </div>

        <div class="testimonial">
            “Welcome back to EduLearn”
        </div>
    </div>

    <div class="right">

        <div class="title">Welcome Back</div>
        <div class="subtitle">Login to continue</div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="name@example.com">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Password">
        </div>

        <button type="button" class="btn"
        onclick="location.href='{{ route('cours') }}'">
    Sign In
</button>

        <div class="social">
            <button type="button">Google</button>
            <button type="button">Apple</button>
        </div>

        <div class="switch">
            Don't have an account?
            <a href="/signup">Sign Up</a>
        </div>

    </div>
</form>

</body>
</html>