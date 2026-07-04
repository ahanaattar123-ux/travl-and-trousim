*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f5f7fa;
}

nav{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 50px;
background:#0f172a;
}

.logo{
color:white;
font-size:28px;
font-weight:bold;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:20px;
}

nav ul li a{
color:white;
text-decoration:none;
}

.hero{
height:90vh;
background:linear-gradient(
rgba(0,0,0,.5),
rgba(0,0,0,.5)
),
url('../images/goa.jpg');

background-size:cover;
background-position:center;

display:flex;
justify-content:center;
align-items:center;
text-align:center;
color:white;
}

.hero h1{
font-size:60px;
}

.btn{
display:inline-block;
padding:12px 30px;
background:#06b6d4;
color:white;
text-decoration:none;
border-radius:30px;
margin-top:20px;
}

.container{
width:90%;
margin:auto;
padding:50px 0;
}

.cards{
display:flex;
gap:20px;
flex-wrap:wrap;
}

.card{
width:300px;
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 5px 15px rgba(0,0,0,.2);
transition:.4s;
}

.card:hover{
transform:translateY(-10px);
}

.card img{
width:100%;
height:200px;
object-fit:cover;
}

.card-content{
padding:15px;
}

.form-box{
width:400px;
margin:50px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.form-box input{
width:100%;
padding:12px;
margin:10px 0;
}

.form-box button{
width:100%;
padding:12px;
background:#06b6d4;
border:none;
color:white;
cursor:pointer;
}