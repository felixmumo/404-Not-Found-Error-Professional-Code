<?php include 'header.php'; ?>

<style>

.not-found-section{
    flex:1;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:80px 20px;
}

.not-found-container{
    max-width:1000px;
    width:100%;
    text-align:center;
}

.error-code{
    font-size:180px;
    font-weight:700;
    color:#0d6efd;
    line-height:1;
    text-shadow:5px 5px 20px rgba(0,0,0,.1);
}

.error-title{
    font-size:40px;
    margin:20px 0;
    color:#1e293b;
}

.error-description{
    max-width:700px;
    margin:auto;
    color:#64748b;
    line-height:1.8;
    font-size:18px;
}

.error-actions{
    margin-top:40px;
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.btn-home{
    background:#0d6efd;
    color:white;
    padding:15px 30px;
    border-radius:8px;
    font-weight:600;
}

.btn-home:hover{
    background:#084298;
}

.btn-contact{
    background:white;
    border:2px solid #0d6efd;
    color:#0d6efd;
    padding:15px 30px;
    border-radius:8px;
    font-weight:600;
}

.btn-contact:hover{
    background:#0d6efd;
    color:white;
}

.help-links{
    margin-top:60px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.help-card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.help-card i{
    font-size:40px;
    color:#0d6efd;
    margin-bottom:15px;
}

.help-card h3{
    margin-bottom:10px;
}

.help-card p{
    color:#64748b;
}

.search-box{
    margin-top:40px;
}

.search-box form{
    display:flex;
    justify-content:center;
    max-width:600px;
    margin:auto;
}

.search-box input{
    flex:1;
    padding:15px;
    border:1px solid #ccc;
    border-radius:8px 0 0 8px;
    outline:none;
}

.search-box button{
    padding:15px 25px;
    border:none;
    background:#0d6efd;
    color:white;
    border-radius:0 8px 8px 0;
    cursor:pointer;
}

@media(max-width:768px){

    .error-code{
        font-size:100px;
    }

    .error-title{
        font-size:28px;
    }

}
</style>

<section class="not-found-section">

    <div class="not-found-container">

        <div class="error-code">
            404
        </div>

        <h1 class="error-title">
            Oops! Page Not Found
        </h1>

        <p class="error-description">
            The page you are looking for may have been removed,
            renamed, moved to another location, or is temporarily
            unavailable. Please check the URL and try again.
        </p>

        <div class="search-box">
            <form action="/search.php" method="GET">
                <input
                    type="text"
                    name="q"
                    placeholder="Search the website...">
                <button type="submit">
                    Search
                </button>
            </form>
        </div>

        <div class="error-actions">

            <a href="/" class="btn-home">
                <i class="fa-solid fa-house"></i>
                Back to Home
            </a>

            <a href="/contact.php" class="btn-contact">
                <i class="fa-solid fa-envelope"></i>
                Contact Support
            </a>

        </div>

        <div class="help-links">

            <div class="help-card">
                <i class="fa-solid fa-house"></i>
                <h3>Homepage</h3>
                <p>
                    Visit the homepage and navigate
                    to the section you need.
                </p>
            </div>

            <div class="help-card">
                <i class="fa-solid fa-folder-open"></i>
                <h3>Services</h3>
                <p>
                    Explore all services and solutions
                    offered by our company.
                </p>
            </div>

            <div class="help-card">
                <i class="fa-solid fa-blog"></i>
                <h3>Blog</h3>
                <p>
                    Browse our latest articles,
                    tutorials and updates.
                </p>
            </div>

            <div class="help-card">
                <i class="fa-solid fa-phone"></i>
                <h3>Support</h3>
                <p>
                    Contact our team for assistance
                    and technical support.
                </p>
            </div>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>