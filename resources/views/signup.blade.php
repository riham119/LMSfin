<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduLearn Sign Up</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Poppins",sans-serif;
}

body{
    min-height:100vh;
    background:radial-gradient(circle at top,#3a1c5c,#120a1f);
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
}

/* CONTAINER */

.container{
    width:750px;
    max-width:90%;
    border-radius:20px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(20px);
    display:flex;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

/* LEFT SIDE */

.left{
    flex:1;
    padding:30px;
    background:rgba(255,255,255,0.03);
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
    height:250px;
    border-radius:15px;
    overflow:hidden;
}

.illustration img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.testimonial{
    margin-top:20px;
    background:rgba(255,255,255,0.05);
    padding:15px;
    border-radius:15px;
    font-size:13px;
    color:#ccc;
    line-height:1.6;
}

/* RIGHT SIDE */

.right{
    flex:1;
    padding:30px;
}

.title{
    font-size:26px;
    font-weight:bold;
    margin-bottom:5px;
}

.subtitle{
    font-size:13px;
    color:#bbb;
    margin-bottom:25px;
}

/* INPUTS */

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
    background:rgba(255,255,255,0.05);
    color:white;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#a855f7;
}

input::placeholder{
    color:#999;
}

/* BUTTON */

.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:linear-gradient(90deg,#8b5cf6,#a855f7);
    color:white;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    opacity:0.9;
}

/* SOCIAL */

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
    background:rgba(255,255,255,0.05);
    color:white;
    cursor:pointer;
    transition:0.3s;
}

.social button:hover{
    background:rgba(255,255,255,0.1);
}

/* SWITCH */

.switch{
    margin-top:15px;
    font-size:13px;
    color:#aaa;
}

.switch a{
    color:#a855f7;
    text-decoration:none;
}

/* RESPONSIVE */

@media(max-width:768px){

    .container{
        flex-direction:column;
    }

    .left{
        display:none;
    }

    .right{
        width:100%;
    }
}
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
</style>
</head>

<body>
    <div class="nav">
    <a href="/login"><button>Sign In</button></a>
    <button class="active">Get Started</button>
</div>

<form class="container" method="POST" action="/register">
    @csrf

    <!-- LEFT -->

    <div class="left">

        <div class="logo">
            <span>🎓</span>
            EduLearn
        </div>

        <div class="illustration">
            <img src="https://media.istockphoto.com/id/2180206266/photo/online-education-concept-e-learning-or-e-library.jpg?s=170667a&w=0&k=20&c=kwJDsZLwBJLn1LQLc9NYekKEIrZHRIczLZq6WBIqMzc=" alt="Education">
        </div>

        <div class="testimonial">
            “Learning has never been easier!”
            <br><br>
            — Emily Stone
        </div>

    </div>

    <!-- RIGHT -->

    <div class="right">

    <div class="title">Sign Up</div>
    <div class="subtitle">Join EduLearn today</div>

    

    <div class="input-group">
        <label>First Name</label>
        <input type="text" name="firstName" placeholder="Your first name">
    </div>

    <div class="input-group">
        <label>Last Name</label>
        <input type="text" name="lastName" placeholder="Your last name">
    </div>

    <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="name@example.com">
    </div>

    <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Create password">
    </div>

    <button type="submit" class="btn">
        Sign Up
    </button>


    <div class="social">
        <button type="button">Google</button>
        <button type="button">Apple</button>
    </div>

    <div class="switch">
        Already have an account?
        <a href="/login">Sign In</a>
    </div>

</div>
</form>

</body>
</html>