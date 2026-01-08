<style> 
    html,body{
        margin:0;
        padding:0
    }
    html.lenis{
        height:auto
    }
    .lenis.lenis-smooth{
        scroll-behavior:auto
    }
    .lenis.lenis-smooth[data-lenis-prevent]{
        overscroll-behavior:contain
    }
    .lenis.lenis-stopped{
        overflow:hidden
    }
    .lenis.lenis-scrolling iframe{
        pointer-events:none
    }
    .no-select{
        user-select:none
    }
    html{
        scrollbar-width:none;
        -ms-overflow-style:none
    }
    html::-webkit-scrollbar{
        width:0;
        height:0
    }
    .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
        margin: 0px;
    }
    p{
        margin-bottom: 0px;
    }
    .btn-login,.nav-item,.navbar,.navbar-div,.search-div{
        display:flex
    }
    .navbar{
        z-index: 999999;
        padding: 15.2px 20px;
        height: 69px;
        margin: 8px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        border-radius: 18px;
        background: var(--black,#131313);
        --bs-navbar-brand-padding-y: 0!important;
        gap: 32px;
        box-shadow:rgb(0 0 0/.24)0 3px 8px
    }
    .nav-search,.nav-search:focus{
        background-color:#e7e7e7
    }
    @font-face{
        font-family:"Schibsted Grotesk";
   src:url({{asset("assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2")}})format("woff2");
        font-weight:400 900;
        font-style:normal,italic;
        font-display:swap;
    }
    .navbar-brand{
        margin-right:auto;
        flex-shrink:0;
        max-width:200px
    }
    .nav-menu{
        width:100%
    }
    .search-div{
        border-radius: 32px;
        background: #e7e7e7;
        padding: 6px 16px;
        align-items: center;
        height: 42px;
        position: relative;
        box-shadow:0 12px 24px 0 rgb(19 19 19/.1)
    }
    .nav-search{
        box-shadow:none!important;
        border:none!important;
        color:#414141;
        font-size:15px!important;
        font-weight:600!important
    }
    .nav-h11,.nav-signUp{
        text-decoration:none;
        font-size:15px
    }
    .nav-signUp:hover{
        background:#fff;
        border:2px solid #fff;
        color:#e7aa2d;
        transition:0.3s ease-in-out
    }
    .navbar-link{
        gap:32px;
        height:37.2px
    }
    .dropdown-menu-navs{
        margin-top:35px!important
    }
    .navbar-div{
        align-items:center;
        gap:32px
    }
    .nav-h11{
        margin:auto;
        color:#e6e7e7;
        font-weight:400
    }
    .nav-h11:hover{
        color:#fff
    }
    .nav-signUp{
        color:#e7aa2d;
        font-weight:700;
        padding:8px 18px;
        border-radius:999px;
        border:2px solid #e7aa2d
    }
    .border-line{
        width:2px;
        height:24px;
        flex-shrink:0;
        border:1px solid var(--light-grey,#9e9e9e)
    }
    .btn-login{
        padding:8px 18px;
        justify-content:center;
        align-items:center;
        flex-shrink:0;
        border-radius:32px;
        background:#1368a6;
        color:#fff;
        font-size:14px;
        font-weight:700;
        transition:0.5s ease-in-out
    }
    .cookies,.nav-humburger-btn,.nav-search-btn,.search-div-2,.small-screen{
        display:none
    }
    .User-dropdown-name,.user-dropdown-item{
        color:#131313;
        font-size:14px;
        text-decoration:none
    }
    .btn-login:hover{
        transition:0.5s ease-in-out;
        background:#fff;
        color:#1681c2
    }
    .offcanvas-header{
        max-height:72px
    }
    .offcanvas-header.btn-close{
        width:42px;
        height:42px;
        padding:0!important;
        margin-top:0!important;
        margin-right:0!important;
        margin-bottom:0!important;
        background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e")
    }
    .offcanvas{
        background-color:#131313!important
    }
    .dropdown-toggle::after{
        display:none!important
    }
    .user-link{
        border-radius:8px;
        padding: 6px 12px;
    }
    .preview-4,.user-dropdown-img{
        border-radius:50%;
        aspect-ratio:1/1
    }
    .user-link:focus{
        background-color:#f4f4f4!important
    }
    .user-dropdown-img{
        margin:auto;
        width:100px;
        background:#f4f4f4
    }
    .preview-4{
        width:36px;
        background:#fff
    }
    #UserProfile{
        cursor:pointer!important
    }
    .user-dropdown-menu{
        border-radius:14px;
        width:200px!important;
        left: -145px !important;
        margin-top:25px!important;
        background-color:#fff;
        border:none!important;
        padding: 20px 12px !important;
        box-shadow:rgb(14 30 37/.12)0 2px 4px 0,rgb(14 30 37/.32)0 2px 16px 0
    }
    .dropdown-item-divider{
        width:100%;
        border-bottom:1px solid #131313;
        margin:10px 0
    }
    .User-dropdown-name{
        margin-top:10px;
        text-align:center;
        font-weight:600
    }
    .dropdown-item{
        cursor:pointer;
        font-size:14px;
        font-weight:400
    }
    .user-dropdown-item{
        margin-left:12px;
        font-weight:400
    }
    .search-div-2{
        width:100%;
        border-radius:32px;
        background:#e7e7e7;
        padding:6px 16px;
        align-items:center;
        height:42px;
        max-width:600px;
        position:relative;
        box-shadow:0 12px 24px 0 rgb(19 19 19/.1)
    }
    .cookies-btn-txt{
        color:var(--white,#fff);
        font-size:14px;
        font-weight:400
    }
    .cookies-btn{
        border-radius:12px;
        background:#1368a6;
        padding:5px 20px;
        cursor:pointer
    }
    .cookies-description{
        color:#131313;
        font-size:12px;
        font-weight:400
    }
    .cookies-title{
        color:#131313;
        font-size:16px;
        font-weight:700
    }
    .cookies{
        position:fixed;
        bottom:5%;
        right:32px;
        padding:4px;
        background:#131313;
        border-radius:12px;
        background:linear-gradient(90deg,#1681c2 0,#e7aa2d 100%);
        box-shadow:rgb(0 0 0/.24)0 3px 8px
    }
    .cookies-container{
        padding:10px;
        width:100%;
        height:100%;
        background:#fff;
        border-radius:8px;
        box-shadow:0 4px 24px 8px rgb(0 0 0/.25)
    }
    .dropdown-suggestions{
        position:absolute;
        border:1px solid #ccc;
        width:100%;
        max-height:200px;
        overflow-y:auto;
        z-index:-1;
        left:0;
        top:50%;
        display:none;
        padding-top:32px;
        border-radius:0 0 22px 22px;
        background:#e6e7e7;
        box-shadow:0 12px 24px 0 rgb(19 19 19/.1)
    }
    .dropdown-suggestions div{
        padding:12px 16px;
        cursor:pointer
    }
    .dropdown-suggestions div:hover{
        background-color:#f1f1f1;
        background:var(--white,#fff)
    }
    .user-dropdown-items{
        text-decoration:none
    }
    .preloader-content-text{
        color:#fff;
        font-size:160px;
        font-weight:700;
        line-height:180px
    }
    .i,.i:before{
        font-weight:700!important
    }
    .preloader-content-text span{
        color:#1681c2;
        font-size:160px;
        font-weight:400;
        line-height:180px
    }
    .i{
        color:#e7aa2d!important;
        position:relative
    }
    .i:before{
        content:"ı";
        position:absolute;
        color:#fff
    }
    .navbar-toggler{
        border:none;
        cursor:pointer;
        height:20px;
        margin:auto;
        padding:0
    }
    .toggler-icon{
        width:30px;
        height:3px;
        background-color:rgb(255 255 255/.7);
        display:block;
        transition:0.2s
    }
    .middle-bar{
        margin:5px auto
    }
    .navbar-toggler.top-bar{
        transform:rotate(45deg);
        transform-origin:10%10%
    }
    .navbar-toggler.middle-bar,.offcanvas-backdrop.show{
        opacity:0
    }
    .navbar-toggler.bottom-bar{
        transform:rotate(-45deg);
        transform-origin:10%90%
    }
    .navbar-toggler.collapsed.bottom-bar,.navbar-toggler.collapsed.top-bar{
        transform:rotate(0)
    }
    .navbar-toggler.collapsed.middle-bar{
        opacity:1
    }
    .navbar-toggler.collapsed.toggler-icon{
        background-color:#e6e7e7
    }
    .lg-nav-link{
        display:none
    }
    .navbar-dropdown{
        cursor:default;
        pointer-events:none
    }
    .collapse.card-body,.collapsing.card-body{
        border:none;
        background:#131313!important;
        padding-top:0!important;
        padding-bottom:0!important
    }
    @media(max-width:767px){
        .scroll-indicator{
            display:none
        }
    }
    @media(max-width:1500px){
        .xl-nav-link{
            display:none
        }
        .lg-nav-link{
            display:flex
        }
    }
    @media(max-width:1200px){
        .navbar{
            margin:0px!important;
            border-radius:0px!important;
            padding:12px!important;
            gap:12px
        }
        .navbar-div{
            gap:12px
        }
    }
    @media(max-width:1024px){
        .nav-menu{
            width:auto
        }
        .navbar-div{
            display:none!important
        }
        .navbar-toggler{
            display:block!important
        }
        .navbar{
            margin:0!important;
            padding:12px 20px!important;
            border-radius:0!important;
            justify-content:space-between
        }
        .navbar-brand{
            width:190.435px;
            height:40px
        }
        .navbar-brand svg{
            width:100%
        }
        .nav-search-btn{
            margin-right:16px
        }
        .nav-humburger-btn{
            width:42px;
            height:42px;
            padding-top:6px;
            display:block
        }
        .nav-search-btn img{
            width:42px;
            height:42px;
            flex-shrink:0
        }
        .search-div{
            width:auto!important;
            margin-right:20px
        }
        .nav-menu{
            display:flex
        }
    }
    @media(max-width:768px){
        .cookies-container{
            flex-direction:column
        }
    }
    @media(max-width:650px){
        .search-div{
            display:none
        }
        .search-div-2{
            display:flex
        }
        .navbar{
            height:64px
        }
        .nav-search-btn{
            opacity:0;
            margin-right:16px;
            display:block;
            width:24px;
            height:24px;
            flex-shrink:0
        }
    }
    .footer-credits{
        font-size:12px;
        padding-top:24px
    }
    .footer-details{
        font-size:12px;
        padding:12px 0px
    }
    .footer-socials-logo{
        margin-right:12px
    }
    .footer-nav{
        padding-bottom:10px
    }
    .footer-nav-link{
        margin-bottom:8px;
        font-size:15px;
        text-decoration-line:none;
        display:block
    }
    .footer-nav-title{
        color:rgb(13 18 22/.7);
        margin-bottom:24px;
        font-size:18px;
        font-weight:700
    }
    .disclaimer-text{
        text-align:justify;
        color:rgb(13 18 22/.7);
        font-size:12px;
        font-weight:400
    }
    .footer-section{
        max-width:1800px;
        margin:auto;
        padding:24px 0px
    }
    .footer-details,.footer-credits,.footer-nav-link{
        font-weight:400;
        color:rgb(13 18 22/.7)
    }
    @media(max-width:1199px){
        .footer-socials{
            display:none!important
        }
        .small-screen{
            display:flex
        }
    }
    @media(max-width:750px){
        .cookies{
            display:none!important
        }
    }
</style>